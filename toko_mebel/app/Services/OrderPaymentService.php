<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

/**
 * Satu-satunya tempat yang mengubah status pembayaran + stok.
 * Mode demo: "pembayaran" disimulasikan lewat markPaid().
 * Untuk gateway sungguhan, panggil markPaid() dari webhook yang sudah diverifikasi.
 */
class OrderPaymentService
{
    public function markPaid(Order $order): Order
    {
        return DB::transaction(function () use ($order): Order {
            $order = Order::query()->lockForUpdate()->findOrFail($order->id);

            if ($order->payment_status === 'paid') {
                return $order;
            }

            if (! $order->isAwaitingPayment()) {
                return $order;
            }

            $order->update([
                'payment_status' => 'paid',
                'paid_at' => now(),
                'status' => 'diproses',
            ]);

            return $order;
        });
    }

    /**
     * Batalkan pesanan yang belum dibayar dan kembalikan stok (hanya sekali).
     */
    public function cancel(Order $order, string $paymentStatus = 'cancelled'): Order
    {
        return DB::transaction(function () use ($order, $paymentStatus): Order {
            $order = Order::query()->lockForUpdate()->with('items')->findOrFail($order->id);

            if (! $order->isAwaitingPayment()) {
                return $order;
            }

            foreach ($order->items as $item) {
                Product::query()->whereKey($item->product_id)->increment('stok', $item->jumlah);
            }

            $order->update([
                'status' => Order::STATUS_CANCELLED,
                'payment_status' => $paymentStatus,
                'cancelled_at' => now(),
            ]);

            return $order;
        });
    }

    /** Kedaluwarsakan satu pesanan jika sudah lewat batas bayar. */
    public function cancelIfOverdue(Order $order): Order
    {
        if ($order->isAwaitingPayment()
            && $order->payment_expires_at !== null
            && $order->payment_expires_at->isPast()) {
            return $this->cancel($order, 'expired');
        }

        return $order;
    }

    /** Kedaluwarsakan semua pesanan yang lewat batas bayar. Mengembalikan jumlahnya. */
    public function expireOverdue(): int
    {
        $count = 0;

        Order::query()
            ->where('status', 'pending')
            ->whereIn('payment_status', ['unpaid', 'pending'])
            ->whereNotNull('payment_expires_at')
            ->where('payment_expires_at', '<', now())
            ->pluck('id')
            ->each(function (int $id) use (&$count): void {
                $order = $this->cancel(Order::query()->findOrFail($id), 'expired');

                if ($order->payment_status === 'expired') {
                    $count++;
                }
            });

        return $count;
    }
}
