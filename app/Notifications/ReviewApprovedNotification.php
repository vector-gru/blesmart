<?php

namespace App\Notifications;

use App\Models\ProductReview;
use Illuminate\Notifications\Notification;

class ReviewApprovedNotification extends Notification
{
    public function __construct(private readonly ProductReview $review) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $product = $this->review->product;

        return [
            'type'         => 'review_approved',
            'title'        => 'Your review is now live!',
            'body'         => 'Your review on "' . ($product?->item_name ?? 'a product') . '" is now visible to everyone.',
            'url'          => route('product.show', $this->review->item_id) . '#reviews',
            'product_id'   => $this->review->item_id,
            'product_name' => $product?->item_name,
        ];
    }
}
