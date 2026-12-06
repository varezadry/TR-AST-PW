<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use Midtrans\Config;
use Midtrans\Snap;

class MidtransService
{
    public function isConfigured(): bool
    {
        return filled(config('services.midtrans.server_key'))
            && filled(config('services.midtrans.client_key'));
    }

    public function createSnapToken(Order $order): string
    {
        $this->configure();
        $order->loadMissing('user');

        return Snap::getSnapToken([
            'transaction_details' => [
                'order_id' => $order->midtrans_order_id,
                'gross_amount' => (int) round((float) $order->total_harga),
            ],
            'item_details' => [[
                'id' => 'order-'.$order->id,
                'price' => (int) round((float) $order->total_harga),
                'quantity' => 1,
                'name' => 'Pesanan Ruang Kayu #'.$order->id,
            ]],
            'customer_details' => [
                'first_name' => $order->nama_pembeli,
                'email' => $order->user->email,
                'shipping_address' => [
                    'first_name' => $order->nama_pembeli,
                    'address' => $order->alamat,
                ],
            ],
            'callbacks' => [
                'finish' => route('user.orders.show', $order),
            ],
        ]);
    }

    public function processNotification(array $notification): Order
    {
        if (! $this->isConfigured()) {
            throw new InvalidArgumentException('Midtrans belum dikonfigurasi.');
        }

        foreach (['order_id', 'status_code', 'gross_amount', 'signature_key', 'transaction_status'] as $key) {
            if (! isset($notification[$key])) {
                throw new InvalidArgumentException('Notifikasi Midtrans tidak lengkap.');
            }
        }

        $signature = hash('sha512', implode('', [
            (string) $notification['order_id'],
            (string) $notification['status_code'],
            (string) $notification['gross_amount'],
            (string) config('services.midtrans.server_key'),
        ]));

        if (! hash_equals($signature, (string) $notification['signature_key'])) {
            throw new InvalidArgumentException('Signature notifikasi Midtrans tidak valid.');
        }

        return DB::transaction(function () use ($notification): Order {
            $order = Order::query()
                ->where('midtrans_order_id', $notification['order_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ((int) round((float) $notification['gross_amount']) !== (int) round((float) $order->total_harga)) {
                throw new InvalidArgumentException('Nominal notifikasi Midtrans tidak sesuai order.');
            }

            $transactionStatus = $notification['transaction_status'];
            $fraudStatus = $notification['fraud_status'] ?? null;

            if ($order->payment_status === 'paid' && ! in_array($transactionStatus, ['settlement', 'refund', 'partial_refund'], true)) {
                return $order;
            }

            if ($transactionStatus === 'settlement' || ($transactionStatus === 'capture' && $fraudStatus === 'accept')) {
                $order->payment_status = 'paid';
                $order->paid_at ??= now();

                if ($order->status === 'pending') {
                    $order->status = 'diproses';
                }
            } elseif ($transactionStatus === 'pending' || ($transactionStatus === 'capture' && $fraudStatus === 'challenge')) {
                $order->payment_status = 'pending';
            } elseif (in_array($transactionStatus, ['deny', 'cancel', 'expire'], true) || ($transactionStatus === 'capture' && $fraudStatus === 'deny')) {
                $order->payment_status = 'failed';
            } elseif (in_array($transactionStatus, ['refund', 'partial_refund'], true)) {
                $order->payment_status = 'refunded';
            } else {
                return $order;
            }

            $order->save();

            return $order;
        });
    }

    private function configure(): void
    {
        if (! $this->isConfigured()) {
            throw new InvalidArgumentException('Midtrans belum dikonfigurasi. Isi MIDTRANS_SERVER_KEY dan MIDTRANS_CLIENT_KEY.');
        }

        Config::$serverKey = config('services.midtrans.server_key');
        Config::$clientKey = config('services.midtrans.client_key');
        Config::$isProduction = (bool) config('services.midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;
        Config::$overrideNotifUrl = config('services.midtrans.notification_url') ?: null;
    }
}
