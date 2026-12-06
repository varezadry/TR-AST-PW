<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderPaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function __construct(private OrderPaymentService $payments)
    {
    }

    public function show(Order $order): View|RedirectResponse
    {
        $this->authorizeOwner($order);
        $order = $this->payments->cancelIfOverdue($order);

        if (! $order->isAwaitingPayment()) {
            return redirect()->route('user.orders.show', $order);
        }

        return view('orders.pay', [
            'order' => $order->load('items'),
            'demo' => (bool) config('services.payment.demo'),
        ]);
    }

    /** Mode demo: menandai pesanan sebagai lunas seolah gateway mengonfirmasi. */
    public function simulate(Order $order): RedirectResponse
    {
        $this->authorizeOwner($order);
        abort_unless(config('services.payment.demo'), 404);

        $order = $this->payments->cancelIfOverdue($order);

        if ($order->isCancelled()) {
            return redirect()->route('user.orders.show', $order)
                ->withErrors(['payment' => 'Batas waktu pembayaran sudah lewat. Pesanan dibatalkan dan stok dikembalikan.']);
        }

        $order = $this->payments->markPaid($order);

        if ($order->payment_status !== 'paid') {
            return redirect()->route('user.orders.show', $order)
                ->withErrors(['payment' => 'Pesanan ini tidak dapat dibayar.']);
        }

        return redirect()->route('user.orders.show', $order)
            ->with('status', "Pembayaran pesanan #{$order->id} berhasil. Pesananmu sedang diproses.");
    }

    public function cancel(Order $order): RedirectResponse
    {
        $this->authorizeOwner($order);

        if (! $order->isAwaitingPayment()) {
            return back()->withErrors(['payment' => 'Pesanan ini sudah tidak bisa dibatalkan.']);
        }

        $this->payments->cancel($order);

        return redirect()->route('user.orders.show', $order)
            ->with('status', "Pesanan #{$order->id} dibatalkan dan stok produk dikembalikan.");
    }

    private function authorizeOwner(Order $order): void
    {
        abort_unless($order->user_id === Auth::id(), 403);
    }
}
