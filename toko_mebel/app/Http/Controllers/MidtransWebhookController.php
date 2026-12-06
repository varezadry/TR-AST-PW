<?php

namespace App\Http\Controllers;

use App\Services\MidtransService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use InvalidArgumentException;

class MidtransWebhookController extends Controller
{
    public function __invoke(Request $request, MidtransService $midtrans): JsonResponse
    {
        if (! $midtrans->isConfigured()) {
            return response()->json(['message' => 'Midtrans belum dikonfigurasi.'], 503);
        }

        try {
            $order = $midtrans->processNotification($request->all());
        } catch (InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 403);
        } catch (ModelNotFoundException) {
            return response()->json(['message' => 'Order tidak ditemukan.'], 404);
        }

        return response()->json(['message' => 'Notification accepted.', 'order_id' => $order->id]);
    }
}
