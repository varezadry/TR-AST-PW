@extends('layouts.app')

@section('title', 'Pesanan #'.$order->id)

@section('content')
    <section class="mx-auto max-w-5xl px-5 py-12 sm:px-8 sm:py-16">
        <a href="{{ route('user.orders.index') }}" class="text-sm font-semibold text-[#68746c] underline underline-offset-4">← Semua pesanan</a>
        @if (session('status'))
            <p class="mt-5 border border-[#9bad94] bg-[#e8eee4] px-4 py-3 text-sm text-[#314c38]" role="status">{{ session('status') }}</p>
        @endif
        <div class="mt-6 flex flex-wrap items-end justify-between gap-4 border-b border-[#26342d]/10 pb-6">
            <div><p class="text-xs font-bold uppercase tracking-[0.18em] text-[#bd5d3d]">Pesanan #{{ $order->id }}</p><h1 class="mt-2 font-serif text-4xl">Status pesanan</h1></div>
            <p class="text-sm text-[#68746c]">{{ $order->created_at->format('d M Y, H:i') }}</p>
        </div>
        <div class="mt-6 grid gap-6 md:grid-cols-[1fr_0.7fr]">
            <div class="divide-y divide-[#26342d]/10 border-y border-[#26342d]/10">
                @foreach ($order->items as $item)
                    <div class="flex justify-between gap-4 py-4 text-sm"><span>{{ $item->nama_produk }} × {{ $item->jumlah }}</span><span class="shrink-0">Rp{{ number_format((float) $item->subtotal, 0, ',', '.') }}</span></div>
                @endforeach
                <div class="space-y-2 py-4 text-sm">
                    <div class="flex justify-between"><span>Ongkos kirim</span><span>Rp{{ number_format((float) $order->ongkir, 0, ',', '.') }}</span></div>
                    <div class="flex justify-between border-t border-[#26342d]/10 pt-3 font-semibold"><span>Total</span><span>Rp{{ number_format((float) $order->total_harga, 0, ',', '.') }}</span></div>
                </div>
            </div>
            <aside class="h-fit border border-[#26342d]/10 bg-white p-5 sm:p-6">
                <p class="text-sm text-[#68746c]">Status pesanan</p>
                <p class="mt-1 font-serif text-2xl">{{ $order->status_label }}</p>
                <p class="mt-4 text-sm text-[#68746c]">Status pembayaran</p>
                <p class="mt-1 font-semibold">{{ $order->payment_status_label }}</p>
                @if ($order->payment_channel)
                    <p class="mt-4 text-sm text-[#68746c]">Metode pembayaran</p>
                    <p class="mt-1">{{ $order->payment_channel_label }}</p>
                @endif
                @if ($order->paid_at)
                    <p class="mt-4 text-sm text-[#68746c]">Dibayar pada</p>
                    <p class="mt-1">{{ $order->paid_at->format('d M Y, H:i') }}</p>
                @endif
                <p class="mt-4 text-sm text-[#68746c]">Penerima</p>
                <p class="mt-1">{{ $order->nama_pembeli }}</p>
                <p class="mt-1 break-words text-sm text-[#68746c]">{{ $order->alamat }}</p>
                @if ($errors->any())<p class="mt-4 text-sm text-[#9b432c]" role="alert">{{ $errors->first() }}</p>@endif

                @if ($order->payment_status === 'paid')
                    <p class="mt-6 border border-[#9bad94] bg-[#e8eee4] p-3 text-sm text-[#314c38]">Pembayaran telah dikonfirmasi. Pesanan akan diproses dan dikirim oleh pengelola toko.</p>
                @elseif ($order->isAwaitingPayment())
                    <a href="{{ route('user.orders.pay', $order) }}" class="mt-6 block rounded-full bg-[#bd5d3d] px-5 py-3 text-center font-semibold text-white transition hover:bg-[#a74d31]">Lanjutkan pembayaran</a>
                @elseif ($order->isCancelled())
                    <p class="mt-6 border border-[#bd5d3d]/30 bg-[#fcf0ec] p-3 text-sm text-[#9b432c]">{{ $order->payment_status === 'expired' ? 'Batas waktu pembayaran terlewati.' : 'Pesanan dibatalkan.' }} Stok produk sudah dikembalikan.</p>
                @endif
            </aside>
        </div>
    </section>
@endsection
