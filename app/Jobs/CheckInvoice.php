<?php

namespace App\Jobs;

use App\Models\User\Order;
use App\Services\Payment\OrderService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class CheckInvoice implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 20;

    public function __construct(public int $orderId) {}

    public function handle(OrderService $orders): void
    {
        $order = Order::find($this->orderId);

        if (!$order || $order->paid_at || $order->status === 'CONFIRMED' || $order->method !== 'invoice') return;

        $orders->checkInvoice($order);

        $order->refresh();

        if (
            $order->paid_at ||
            $order->status === 'CONFIRMED' ||
            in_array($order->status, ['INVALID_PAYER', 'CANCELLED', 'EXPIRED', 'INIT_ERROR',], true)
        ) return;

        $delay = match (true) {
            $this->attempts() <= 3 => 3600,
            $this->attempts() <= 10 => 10800,
            default => 86400,
        };

        $this->release($delay);
    }
}
