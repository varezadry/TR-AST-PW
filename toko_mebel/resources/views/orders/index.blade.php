@extends('layouts.app')

@section('title', 'Pesanan Saya')

@section('content')
    <section class="mx-auto max-w-5xl px-5 py-12 sm:px-8 sm:py-16">
        <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#bd5d3d]">Akunmu</p>
        <h1 class="mt-3 font-serif text-4xl sm:text-5xl">Pesanan saya</h1>
        <div class="mt-8 divide-y divide-[#26342d]/10 border-y border-[#26342d]/10">
            @forelse ($orders as $order)
                <a href="{{ route('user.orders.show', $order) }}" class="flex flex-wrap items-center justify-between gap-4 py-5">
                    <div><p class="font-semibold">Pesanan #{{ $order->id }}</p><p class="mt-1 text-sm text-[#68746c]">{{ $order->created_at->format('d M Y, H:i') }}</p></div>
                    <div class="text-right"><p class="font-semibold">Rp{{ number_format((float) $order->total_harga, 0, ',', '.') }}</p><p class="mt-1 text-sm text-[#68746c]">{{ ucfirst($order->status) }} · {{ ucfirst($order->payment_status) }}</p></div>
                </a>
            @empty
                <p class="py-10 text-center text-[#68746c]">Kamu belum memiliki pesanan.</p>
            @endforelse
        </div>
        <div class="mt-5">{{ $orders->links() }}</div>
    </section>
@endsection