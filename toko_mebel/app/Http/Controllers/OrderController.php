<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderPaymentService;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(private OrderPaymentService $payments)
    {
    }

    public function index(): View
    {
        $this->payments->expireOverdue();

        return view('orders.index', [
            'orders' => Auth::user()->orders()->withCount('items')->latest()->paginate(10),
        ]);
    }

    public function show(Order $order): View
    {
        abort_unless($order->user_id === Auth::id(), 403);

        $order = $this->payments->cancelIfOverdue($order);

        return view('orders.show', [
            'order' => $order->load('items'),
        ]);
    }
}
