<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/tentang', [PageController::class, 'about'])->name('about');

Route::redirect('/login', '/user/login')->name('login');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::prefix('admin')->name('admin.')->group(function () {
	Route::get('/login', [AuthController::class, 'showLogin'])->defaults('role', 'admin')->name('login');
	Route::post('/login', [AuthController::class, 'login'])->defaults('role', 'admin')->name('login.submit');

	Route::middleware(['auth', 'role:admin'])->group(function () {
		Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
	});
});

Route::prefix('user')->name('user.')->group(function () {
	Route::get('/login', [AuthController::class, 'showLogin'])->defaults('role', 'user')->name('login');
	Route::post('/login', [AuthController::class, 'login'])->defaults('role', 'user')->name('login.submit');

	Route::middleware(['auth', 'role:user'])->group(function () {
		Route::get('/dashboard', [DashboardController::class, 'user'])->name('dashboard');
	});
});
