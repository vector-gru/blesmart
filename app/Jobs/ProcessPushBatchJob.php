<?php

namespace App\Jobs;

use App\Models\PushSubscription;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Minishlink\WebPush\WebPush;

/**
 * Delivers a Web Push notification to one fixed batch of subscriptions.
 *
 * Dispatched by SendNewProductPushJob (the dispatcher) rather than
 * directly. Each batch processes at most 200 subscriptions and completes
 * in a few seconds — compatible with cPanel's cron-based queue worker
 * (queue:work --max-time=55).
 *
 * On retry (up to 2 attempts) subscribers in this batch may receive a
 * duplicate notification. This is an intentional trade-off: duplicates
 * are rare and far less harmful than silent non-delivery.
 */
class ProcessPushBatchJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /** Retry up to 2 times on transient network/server errors. */
    public int $tries = 2;

    /** Each batch should complete in well under 60 seconds. */
    public int $timeout = 60;

    public function __construct(
        private readonly array   $subscriptionIds,
        private readonly string  $title,
        private readonly string  $body,
        private readonly string  $url,
        private readonly ?string $imageUrl = null,
        private readonly ?string $icon     = null,
    ) {}

    public function handle(): void
    {
        $publicKey  = config('services.webpush.vapid_public_key');
        $privateKey = config('services.webpush.vapid_private_key');
        $subject    = config('services.webpush.subject', config('app.url'));

        if (empty($publicKey) || empty($privateKey)) {
            return; // VAPID not configured — dispatcher should have caught this
        }

        $subscriptions = PushSubscription::whereIn('id', $this->subscriptionIds)->get();
        if ($subscriptions->isEmpty()) {
            return;
        }

        $webPush = new WebPush([
            'VAPID' => [
                'subject'    => $subject,
                'publicKey'  => $publicKey,
                'privateKey' => $privateKey,
            ],
        ]);
        $webPush->setReuseVAPIDHeaders(true);

        $payload = json_encode([
            'title' => $this->title,
            'body'  => $this->body,
            'icon'  => $this->icon ?? asset('assets/blLogo3.png'),
            'image' => $this->imageUrl,
            'url'   => $this->url,
        ]);

        foreach ($subscriptions as $sub) {
            try {
                $webPush->queueNotification($sub->toWebPushSubscription(), $payload);
            } catch (\Throwable $e) {
                Log::warning("WebPush batch: could not queue subscription {$sub->id}: {$e->getMessage()}");
            }
        }

        $expiredHashes = [];

        foreach ($webPush->flush() as $report) {
            if ($report->isSubscriptionExpired()) {
                $expiredHashes[] = PushSubscription::hashEndpoint($report->getEndpoint());
            } elseif (! $report->isSuccess()) {
                Log::debug('WebPush batch delivery failed: ' . $report->getReason());
            }
        }

        if (! empty($expiredHashes)) {
            PushSubscription::whereIn('endpoint_hash', $expiredHashes)->delete();
        }
    }
}
