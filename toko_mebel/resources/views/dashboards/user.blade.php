@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <section class="mx-auto max-w-7xl px-5 py-12 sm:px-8 sm:py-16">
        <div class="border-b border-[#26342d]/10 pb-8">
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#bd5d3d]">Ruang pribadimu</p>
            <h1 class="mt-4 font-serif text-4xl sm:text-5xl">Selamat datang, {{ $user->name }}.</h1>
            <p class="mt-4 max-w-2xl leading-7 text-[#68746c]">Selamat datang di Ruang Kayu. Jelajahi inspirasi dan temukan furnitur yang cocok untuk ruangmu.</p>
        </div>
        <div class="grid gap-6 py-8 md:grid-cols-[1.2fr_0.8fr]">
            <div class="flex min-h-64 flex-col justify-between bg-[#d7e1d3] p-6 sm:p-8">
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#53635a]">Pilihan minggu ini</p>
                <div>
                    <h2 class="font-serif text-3xl">Ruang nyaman, dimulai dari satu pilihan.</h2>
                    <a href="{{ route('products.index') }}" class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-[#26342d] underline underline-offset-4">Jelajahi katalog</a>
                </div>
            </div>
            <div class="border border-[#26342d]/10 bg-white p-6 sm:p-8">
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#bd5d3d]">Profil akun</p>
                <div class="mt-4 flex items-center gap-4">
                    <x-avatar :user="$user" size="size-16" />
                    <a href="{{ route('profile.show') }}" class="text-sm font-semibold text-[#a74d31] underline underline-offset-4">Ubah foto &amp; nama</a>
                </div>
                <h2 class="mt-5 font-serif text-2xl">Mulai jelajahi</h2>
                <p class="mt-3 break-all leading-6 text-[#68746c]">{{ $user->email }}</p>
                <p class="mt-2 text-sm text-[#68746c]">Akun pengguna tersimpan di database.</p>
                <a href="{{ route('home') }}" class="mt-6 inline-block rounded-full bg-[#26342d] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#3b4b42]">Kembali ke beranda</a>
            </div>
        </div>
        <section class="border-t border-[#26342d]/10 py-8">
            <div class="flex items-center justify-between gap-4">
                <h2 class="font-serif text-2xl">Pesanan terbaru</h2>
                <a href="{{ route('user.orders.index') }}" class="text-sm font-semibold text-[#a74d31] underline underline-offset-4">Semua pesanan</a>
            </div>
            @forelse ($recentOrders as $order)
                <a href="{{ route('user.orders.show', $order) }}" class="mt-4 flex flex-wrap justify-between gap-3 border-b border-[#26342d]/10 py-4 text-sm">
                    <span>Pesanan #{{ $order->id }}</span>
                    <span class="text-[#68746c]">{{ $order->status_label }} · {{ $order->payment_status_label }}</span>
                </a>
            @empty
                <p class="mt-4 text-sm text-[#68746c]">Pesananmu akan muncul di sini.</p>
            @endforelse
        </section>
    </section>
@endsection