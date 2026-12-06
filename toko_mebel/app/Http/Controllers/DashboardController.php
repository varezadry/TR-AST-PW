<?php

namespace App\Http\Controllers;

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
        ]);
    }

    public function user(): View
    {
        return view('dashboards.user', [
            'user' => Auth::user(),
        ]);
    }
}