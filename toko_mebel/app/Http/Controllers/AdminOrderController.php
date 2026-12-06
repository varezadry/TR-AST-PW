<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateOrderStatusRequest;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminOrderController extends Controller
{
    public function index(): View
    {
        return view('admin.orders.index', [
            'orders' => Order::query()->with('user')->latest()->paginate(20),
            'statuses' => Order::FULFILLMENT_STATUSES,
        ]);
    }

    public function updateStatus(UpdateOrderStatusRequest $request, Order $order): RedirectResponse
    {
        $status = $request->validated('status');

        if ($status !== 'pending' && $order->payment_status !== 'paid') {
            return back()->withErrors([
                'status' => 'Pesanan harus dibayar sebelum dapat diproses atau dikirim.',
            ]);
        }

        $order->update(['status' => $status]);

        return back()->with('status', "Status pesanan #{$order->id} diperbarui.");
    }
}
