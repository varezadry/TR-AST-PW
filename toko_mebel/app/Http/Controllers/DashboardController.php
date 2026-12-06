<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function admin(): View
    {
        return view('dashboards.admin', [
            'user' => Auth::user(),
            'usersCount' => User::query()->count(),
            'todayRevenue' => Order::query()
                ->where('payment_status', 'paid')
                ->whereDate('paid_at', today())
                ->sum('total_harga'),
            'pendingOrders' => Order::query()->where('status', 'pending')->count(),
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
