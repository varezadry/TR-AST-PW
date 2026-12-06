<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\OrderPaymentService;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public const LOW_STOCK_THRESHOLD = 3;

    public function admin(OrderPaymentService $payments): View
    {
        $payments->expireOverdue();

        return view('dashboards.admin', [
            'user' => Auth::user(),
            'usersCount' => User::query()->where('role', 'user')->count(),
            'todayRevenue' => Order::query()
                ->where('payment_status', 'paid')
                ->whereDate('paid_at', today())
                ->sum('total_harga'),
            'todayOrders' => Order::query()->whereDate('created_at', today())->count(),
            'awaitingPayment' => Order::query()->where('status', 'pending')->count(),
            'toProcess' => Order::query()->where('status', 'diproses')->count(),
            'recentOrders' => Order::query()->with('user')->latest()->limit(6)->get(),
            'lowStock' => Product::query()
                ->where('stok', '<=', self::LOW_STOCK_THRESHOLD)
                ->orderBy('stok')
                ->limit(6)
                ->get(),
            'lowStockThreshold' => self::LOW_STOCK_THRESHOLD,
        ]);
    }

    public function user(): View
    {
        return view('dashboards.user', [
            'user' => Auth::user(),
            'recentOrders' => Auth::user()->orders()->latest()->limit(5)->get(),
        ]);
    }
}
