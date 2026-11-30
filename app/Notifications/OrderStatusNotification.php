<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Notifications\Notification;

class OrderStatusNotification extends Notification
{
    public function __construct(
        private readonly Order  $order,
        private readonly string $newStatus,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $labels = [
            'processing' => 'is being processed',
            'completed'  => 'has been completed',
            'cancelled'  => 'has been cancelled',
        ];

        $label = $labels[$this->newStatus] ?? 'has been updated';

        return [
            'type'         => 'order_status',
            'title'        => 'Order ' . $this->order->order_number . ' ' . $label,
            'body'         => $this->statusBody(),
            'url'          => route('orders.my'),
            'order_id'     => $this->order->id,
            'order_number' => $this->order->order_number,
            'status'       => $this->newStatus,
        ];
    }

    private function statusBody(): string
    {
        return match ($this->newStatus) {
            'processing' => 'We\'re getting your order ready. You\'ll hear from us soon.',
            'completed'  => 'Your order has been fulfilled. Thank you for shopping with us!',
            'cancelled'  => 'Your order has been cancelled. Contact us if you have any questions.',
            default      => 'Your order status has been updated.',
        };
    }
}
