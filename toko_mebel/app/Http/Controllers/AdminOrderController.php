<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateOrderStatusRequest;
use App\Http\Requests\UpdatePaymentStatusRequest;
use App\Models\Order;
use App\Services\OrderPaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminOrderController extends Controller
{
    public function __construct(private OrderPaymentService $payments)
    {
    }

    public function index(Request $request): View
    {
        $this->payments->expireOverdue();

        $filter = $request->query('status');
        $query = Order::query()->with(['user', 'items']);

        if (in_array($filter, [...Order::FULFILLMENT_STATUSES, Order::STATUS_CANCELLED], true)) {
            $query->where('status', $filter);
        }

        return view('admin.orders.index', [
            'orders' => $query->latest()->paginate(20)->withQueryString(),
            'statuses' => Order::FULFILLMENT_STATUSES,
            'filter' => $filter,
            'counts' => Order::query()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
        ]);
    }

    public function updateStatus(UpdateOrderStatusRequest $request, Order $order): RedirectResponse
    {
        $status = $request->validated('status');

        if ($order->isCancelled()) {
            return back()->withErrors(['status' => 'Pesanan yang dibatalkan tidak dapat diubah statusnya.']);
        }

        if ($status !== 'pending' && $order->payment_status !== 'paid') {
            return back()->withErrors([
                'status' => 'Pesanan harus dibayar sebelum dapat diproses atau dikirim.',
            ]);
        }

        $order->update(['status' => $status]);

        return back()->with('status', "Status pesanan #{$order->id} diperbarui.");
    }

    public function updatePaymentStatus(UpdatePaymentStatusRequest $request, Order $order): RedirectResponse
    {
        if (! $order->isAwaitingPayment()) {
            return back()->withErrors(['payment_status' => "Pesanan #{$order->id} tidak sedang menunggu pembayaran."]);
        }

        if ($request->validated('payment_status') === 'paid') {
            $this->payments->markPaid($order);

            return back()->with('status', "Pembayaran pesanan #{$order->id} dikonfirmasi.");
        }

        $this->payments->cancel($order);

        return back()->with('status', "Pesanan #{$order->id} dibatalkan dan stok dikembalikan.");
    }
}
