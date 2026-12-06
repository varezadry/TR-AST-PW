<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubmitPaymentProofRequest;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ManualPaymentController extends Controller
{
    public function submitProof(SubmitPaymentProofRequest $request, Order $order): RedirectResponse
    {
        abort_unless($order->user_id === Auth::id(), 403);

        if ($order->payment_status === 'paid' || $order->status !== 'pending') {
            return back()->withErrors(['payment_proof' => 'Pesanan ini sudah tidak menunggu pembayaran.']);
        }

        $previousProof = $order->payment_proof;
        $path = $request->file('payment_proof')->store('payment-proofs', 'local');

        $order->update([
            'payment_method' => 'bank_transfer',
            'payment_proof' => $path,
            'payment_status' => 'pending',
        ]);

        if ($previousProof) {
            Storage::disk('local')->delete($previousProof);
        }

        return redirect()->route('user.orders.show', $order)
            ->with('status', 'Bukti transfer dikirim. Pesanan menunggu verifikasi pengelola.');
    }
}