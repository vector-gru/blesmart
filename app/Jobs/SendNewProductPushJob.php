<?php

namespace App\Jobs;

use App\Models\PushSubscription;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\VAPID;
use Minishlink\WebPush\WebPush;

/**
 * Fan-out Web Push notifications to all subscribers (registered + anonymous)
 * when a new product is published.
 *
 * Uses chunked processing + flush() per chunk to stay within PHP memory limits
 * regardless of subscriber count. Expired subscriptions are cleaned up after
 * each batch.
 */
class SendNewProductPushJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /** Don't retry — partial delivery for one failed batch is acceptable. */
    public int $tries = 1;

    /** Allow up to 5 minutes for large subscriber bases. */
    public int $timeout = 300;

    public function __construct(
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
            Log::info('WebPush: VAPID keys not configured — skipping push notifications.');
            return;
        }

        $subscriberCount = PushSubscription::count();
        if ($subscriberCount === 0) {
            return;
        }

        $webPush = new WebPush([
            'VAPID' => [
                'subject'    => $subject,
                'publicKey'  => $publicKey,
                'privateKey' => $privateKey,
            ],
        ]);

        // Reuse VAPID headers across the batch for performance
        $webPush->setReuseVAPIDHeaders(true);

        $payload = json_encode([
            'title' => $this->title,
            'body'  => $this->body,
            'icon'  => $this->icon  ?? asset('assets/blLogo3.png'),
            'image' => $this->imageUrl,
            'url'   => $this->url,
        ]);

        $expiredEndpointHashes = [];

        // Process 200 subscriptions at a time, flush after each chunk so memory
        // stays bounded regardless of how many subscribers exist.
        PushSubscription::chunk(200, function ($subscriptions) use ($webPush, $payload, &$expiredEndpointHashes): void {
            foreach ($subscriptions as $sub) {
                try {
                    $webPush->queueNotification($sub->toWebPushSubscription(), $payload);
                } catch (\Throwable $e) {
                    Log::warning("WebPush: could not queue notification for subscription {$sub->id}: {$e->getMessage()}");
                }
            }

            /** @var \Minishlink\WebPush\MessageSentReport $report */
            foreach ($webPush->flush() as $report) {
                if ($report->isSubscriptionExpired()) {
                    $expiredEndpointHashes[] = PushSubscription::hashEndpoint($report->getEndpoint());
                } elseif (! $report->isSuccess()) {
                    Log::debug('WebPush delivery failed: ' . $report->getReason());
                }
            }
        });

        // Clean up expired subscriptions in a single query
        if (! empty($expiredEndpointHashes)) {
            PushSubscription::whereIn('endpoint_hash', $expiredEndpointHashes)->delete();
            Log::info('WebPush: removed ' . count($expiredEndpointHashes) . ' expired subscription(s).');
        }

        Log::info("WebPush: push sent to {$subscriberCount} subscriber(s) — \"{$this->title}\"");
    }
}
