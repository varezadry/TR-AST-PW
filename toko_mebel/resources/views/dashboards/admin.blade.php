@extends('layouts.app')

@section('title', 'Panel Admin')

@section('content')
    <div class="mx-auto grid min-h-[70vh] max-w-7xl md:grid-cols-[240px_1fr]">
        <aside class="border-b border-[#26342d]/10 bg-[#e9ece4] px-5 py-7 md:border-b-0 md:border-r md:px-6">
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#68746c]">Ruang Kayu</p>
            <p class="mt-2 font-serif text-2xl">Panel Admin</p>
            <nav class="mt-8 flex gap-2 md:flex-col" aria-label="Navigasi admin">
                <a href="{{ route('admin.dashboard') }}" aria-current="page" class="rounded-sm bg-[#26342d] px-4 py-3 text-sm font-semibold text-white">Ringkasan</a>
                <a href="{{ route('admin.products.index') }}" class="rounded-sm px-4 py-3 text-sm font-medium text-[#53635a] transition hover:bg-white/70">Kelola produk</a>
                <a href="{{ route('admin.orders.index') }}" class="rounded-sm px-4 py-3 text-sm font-medium text-[#53635a] transition hover:bg-white/70">Kelola pesanan</a>
                <a href="{{ route('home') }}" class="rounded-sm px-4 py-3 text-sm font-medium text-[#53635a] transition hover:bg-white/70">Lihat website</a>
            </nav>
            <div class="mt-8 hidden border-t border-[#26342d]/10 pt-5 text-sm text-[#68746c] md:block">Masuk sebagai <span class="font-semibold text-[#26342d]">{{ $user->name }}</span></div>
        </aside>
        <section class="px-5 py-9 sm:px-8 sm:py-12">
            <p class="text-sm font-medium text-[#68746c]">Ringkasan toko</p>
            <h1 class="mt-2 font-serif text-4xl">Panel Admin</h1>
            <p class="mt-3 text-[#68746c]">Selamat datang, {{ $user->name }}. Berikut ringkasan akun pengguna.</p>
            <div class="mt-9 grid gap-4 sm:grid-cols-3">
                <div class="border border-[#26342d]/10 bg-white p-5"><p class="text-sm text-[#68746c]">Omzet hari ini</p><p class="mt-3 font-serif text-3xl">Rp{{ number_format((float) $todayRevenue, 0, ',', '.') }}</p><p class="mt-1 text-xs text-[#68746c]">Pesanan dibayar</p></div>
                <div class="border border-[#26342d]/10 bg-white p-5"><p class="text-sm text-[#68746c]">Menunggu pembayaran</p><p class="mt-3 font-serif text-3xl">{{ $pendingOrders }}</p><a href="{{ route('admin.orders.index') }}" class="mt-2 inline-block text-xs font-semibold text-[#a74d31] underline underline-offset-4">Lihat pesanan</a></div>
                <div class="border border-[#26342d]/10 bg-white p-5"><p class="text-sm text-[#68746c]">Akun terdaftar</p><p class="mt-3 font-serif text-3xl">{{ $usersCount }}</p><p class="mt-1 break-all text-xs text-[#68746c]">{{ $user->email }}</p></div>
            </div>
            <div class="mt-8 border border-[#26342d]/10 bg-white p-5 sm:p-7">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h2 class="font-serif text-xl">Aktivitas terbaru</h2>
                    <span class="text-xs font-semibold uppercase tracking-wider text-[#68746c]">Database SQLite</span>
                </div>
                <div class="mt-5 divide-y divide-[#26342d]/10 text-sm">
                    <p class="flex justify-between gap-4 py-3"><span>Autentikasi akun melalui database</span><span class="text-[#68746c]">Aktif</span></p>
                    <p class="flex justify-between gap-4 py-3"><span>Role admin tersimpan di tabel users</span><span class="text-[#68746c]">Aktif</span></p>
                    <p class="flex justify-between gap-4 py-3"><span>Password disimpan dalam bentuk hash</span><span class="text-[#68746c]">Aktif</span></p>
                </div>
            </div>
        </section>
    </div>
@endsection