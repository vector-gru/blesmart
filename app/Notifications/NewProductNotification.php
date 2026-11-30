<?php

namespace App\Notifications;

use App\Models\Product;
use Illuminate\Notifications\Notification;

class NewProductNotification extends Notification
{
    public function __construct(private readonly Product $product) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'type'         => 'new_product',
            'title'        => 'New arrival: ' . $this->product->item_name,
            'body'         => 'Check out the latest addition to our shop.',
            'url'          => route('product.show', $this->product->item_id),
            'product_id'   => $this->product->item_id,
            'product_name' => $this->product->item_name,
        ];
    }
}
