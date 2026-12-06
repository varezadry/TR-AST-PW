<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Throwable;

class PaymentController extends Controller
{
    public function createSnapToken(Order $order, MidtransService $midtrans): JsonResponse
    {
        abort_unless($order->user_id === Auth::id(), 403);

        if ($order->status !== 'pending' || $order->payment_status === 'paid') {
            return response()->json(['message' => 'Pesanan ini tidak menunggu pembayaran.'], 422);
        }

        if (! $midtrans->isConfigured()) {
            return response()->json(['message' => 'Pembayaran online belum dikonfigurasi. Tambahkan Midtrans Sandbox Server Key dan Client Key ke .env.'], 503);
        }

        try {
            if (! $order->midtrans_order_id) {
                $order->midtrans_order_id = 'RUANGKAYU-'.$order->id;
                $order->save();
            }

            if (! $order->snap_token) {
                $order->snap_token = $midtrans->createSnapToken($order);
                $order->save();
            }
        } catch (Throwable $exception) {
            report($exception);

            return response()->json(['message' => 'Token pembayaran belum dapat dibuat. Coba lagi beberapa saat.'], 502);
        }

        return response()->json([
            'snap_token' => $order->snap_token,
            'client_key' => config('services.midtrans.client_key'),
            'is_production' => (bool) config('services.midtrans.is_production'),
        ]);
    }
}
