@extends('layouts.app')

@section('title', 'Ringkasan Toko')

@section('content')
    <div class="mx-auto grid min-h-[70vh] max-w-7xl md:grid-cols-[240px_1fr]">
        <aside class="border-b border-[#26342d]/10 bg-[#e9ece4] px-5 py-7 md:border-b-0 md:border-r md:px-6">
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#68746c]">Ruang Kayu</p>
            <p class="mt-2 font-serif text-2xl">Kelola Toko</p>
            <nav class="mt-8 flex gap-2 md:flex-col" aria-label="Navigasi pengelolaan toko">
                <a href="{{ route('admin.dashboard') }}" aria-current="page" class="rounded-sm bg-[#26342d] px-4 py-3 text-sm font-semibold text-white">Ringkasan</a>
                <a href="{{ route('admin.products.index') }}" class="rounded-sm px-4 py-3 text-sm font-medium text-[#53635a] transition hover:bg-white/70">Kelola produk</a>
                <a href="{{ route('admin.orders.index') }}" class="rounded-sm px-4 py-3 text-sm font-medium text-[#53635a] transition hover:bg-white/70">Kelola pesanan</a>
                <a href="{{ route('home') }}" class="rounded-sm px-4 py-3 text-sm font-medium text-[#53635a] transition hover:bg-white/70">Lihat website</a>
            </nav>
            <div class="mt-8 hidden border-t border-[#26342d]/10 pt-5 text-sm text-[#68746c] md:block"><div class="flex items-center gap-3"><x-avatar :user="$user" size="size-10" /><span>Masuk sebagai <span class="block font-semibold text-[#26342d]">{{ $user->name }}</span></span></div></div>
        </aside>
        <section class="px-5 py-9 sm:px-8 sm:py-12">
            <p class="text-sm font-medium text-[#68746c]">Ruang pengelolaan</p>
            <h1 class="mt-2 font-serif text-4xl">Selamat datang, {{ $user->name }}.</h1>
            <p class="mt-3 text-[#68746c]">Berikut ringkasan aktivitas toko hari ini.</p>
            <div class="mt-9 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <div class="border border-[#26342d]/10 bg-white p-5"><p class="text-sm text-[#68746c]">Omzet hari ini</p><p class="mt-3 font-serif text-3xl">Rp{{ number_format((float) $todayRevenue, 0, ',', '.') }}</p><p class="mt-1 text-xs text-[#68746c]">Pesanan lunas · {{ $todayOrders }} pesanan masuk hari ini</p></div>
                <div class="border border-[#26342d]/10 bg-white p-5"><p class="text-sm text-[#68746c]">Menunggu pembayaran</p><p class="mt-3 font-serif text-3xl">{{ $awaitingPayment }}</p><a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="mt-2 inline-block text-xs font-semibold text-[#a74d31] underline underline-offset-4">Lihat pesanan</a></div>
                <div class="border border-[#26342d]/10 bg-white p-5"><p class="text-sm text-[#68746c]">Perlu diproses</p><p class="mt-3 font-serif text-3xl">{{ $toProcess }}</p><a href="{{ route('admin.orders.index', ['status' => 'diproses']) }}" class="mt-2 inline-block text-xs font-semibold text-[#a74d31] underline underline-offset-4">Lihat pesanan</a></div>
                <div class="border border-[#26342d]/10 bg-white p-5"><p class="text-sm text-[#68746c]">Akun pembeli</p><p class="mt-3 font-serif text-3xl">{{ $usersCount }}</p><p class="mt-1 break-all text-xs text-[#68746c]">{{ $user->email }}</p></div>
            </div>
            <div class="mt-8 grid gap-6 lg:grid-cols-[1.4fr_1fr]">
                <div class="border border-[#26342d]/10 bg-white p-5 sm:p-7">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <h2 class="font-serif text-xl">Pesanan terbaru</h2>
                        <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold text-[#a74d31] underline underline-offset-4">Semua pesanan</a>
                    </div>
                    <div class="mt-5 divide-y divide-[#26342d]/10 text-sm">
                        @forelse ($recentOrders as $order)
                            <p class="flex flex-wrap items-center justify-between gap-3 py-3"><span class="flex items-center gap-3"><x-avatar :user="$order->user" size="size-7" />#{{ $order->id }} · {{ $order->nama_pembeli }}</span><span class="text-[#68746c]">Rp{{ number_format((float) $order->total_harga, 0, ',', '.') }} · {{ $order->payment_status_label }}</span></p>
                        @empty
                            <p class="py-3 text-[#68746c]">Belum ada pesanan masuk.</p>
                        @endforelse
                    </div>
                </div>
                <div class="border border-[#26342d]/10 bg-white p-5 sm:p-7">
                    <h2 class="font-serif text-xl">Stok menipis</h2>
                    <p class="mt-1 text-xs text-[#68746c]">Produk dengan stok {{ $lowStockThreshold }} atau kurang.</p>
                    <div class="mt-5 divide-y divide-[#26342d]/10 text-sm">
                        @forelse ($lowStock as $product)
                            <p class="flex justify-between gap-3 py-3"><span>{{ $product->nama }}</span><span class="font-semibold {{ $product->stok === 0 ? 'text-[#9b432c]' : '' }}">{{ $product->stok === 0 ? 'Habis' : $product->stok.' unit' }}</span></p>
                        @empty
                            <p class="py-3 text-[#68746c]">Semua stok aman.</p>
                        @endforelse
                    </div>
                    <a href="{{ route('admin.products.index') }}" class="mt-4 inline-block text-xs font-semibold text-[#a74d31] underline underline-offset-4">Kelola produk</a>
                </div>
            </div>
        </section>
    </div>
@endsection