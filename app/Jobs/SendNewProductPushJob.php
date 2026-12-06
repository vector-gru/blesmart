<?php

namespace App\Jobs;

use App\Models\PushSubscription;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

/**
 * Dispatcher job: reads all push subscription IDs, splits them into
 * 200-row batches, and queues one ProcessPushBatchJob per batch.
 *
 * Keeping the fan-out in a separate dispatcher means each individual
 * delivery job is small (<60 s) and independently retryable — compatible
 * with cPanel's cron-based queue worker (queue:work --max-time=55).
 */
class SendNewProductPushJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries   = 1;
    public int $timeout = 30; // Dispatcher only reads IDs + dispatches — always fast

    public function __construct(
        private readonly string  $title,
        private readonly string  $body,
        private readonly string  $url,
        private readonly ?string $imageUrl = null,
        private readonly ?string $icon     = null,
    ) {}

    public function handle(): void
    {
        if (empty(config('services.webpush.vapid_public_key')) ||
            empty(config('services.webpush.vapid_private_key'))) {
            Log::info('WebPush dispatcher: VAPID keys not configured — skipping.');
            return;
        }

        // Load only IDs — integers, negligible memory even for large subscriber counts
        $ids = PushSubscription::pluck('id');

        if ($ids->isEmpty()) {
            return;
        }

        $batchCount = 0;

        $ids->chunk(200)->each(function ($batchIds) use (&$batchCount): void {
            ProcessPushBatchJob::dispatch(
                subscriptionIds: $batchIds->values()->toArray(),
                title:           $this->title,
                body:            $this->body,
                url:             $this->url,
                imageUrl:        $this->imageUrl,
                icon:            $this->icon,
            );
            $batchCount++;
        });

        Log::info(
            "WebPush dispatcher: queued {$batchCount} batch job(s) " .
            "for {$ids->count()} subscriber(s) — \"{$this->title}\""
        );
    }
}
