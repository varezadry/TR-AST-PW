@extends('layouts.app')

@section('title', 'Kelola Pesanan')

@section('content')
    @php
        $tabs = ['' => 'Semua', 'pending' => 'Menunggu bayar', 'diproses' => 'Diproses', 'dikirim' => 'Dikirim', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'];
        $badge = fn ($o) => match (true) {
            $o->payment_status === 'paid' => 'bg-[#e8eee4] text-[#314c38]',
            $o->isCancelled() => 'bg-[#fcf0ec] text-[#9b432c]',
            default => 'bg-[#fff9e8] text-[#715821]',
        };
    @endphp
    <section class="mx-auto max-w-7xl px-5 py-10 sm:px-8 sm:py-14">
        <a href="{{ route('admin.dashboard') }}" class="text-sm font-semibold text-[#68746c] underline underline-offset-4">← Ringkasan</a>
        <p class="mt-5 text-xs font-bold uppercase tracking-[0.2em] text-[#bd5d3d]">Administrasi</p>
        <h1 class="mt-3 font-serif text-4xl">Kelola pesanan</h1>
        @if (session('status'))<p class="mt-5 text-sm text-[#314c38]" role="status">{{ session('status') }}</p>@endif
        @if ($errors->any())<p class="mt-5 text-sm text-[#9b432c]" role="alert">{{ $errors->first() }}</p>@endif

        <nav class="mt-6 flex flex-wrap gap-2 text-sm" aria-label="Filter status pesanan">
            @foreach ($tabs as $value => $label)
                @php $active = ($filter ?? '') === (string) $value; @endphp
                <a href="{{ route('admin.orders.index', $value === '' ? [] : ['status' => $value]) }}" @if ($active) aria-current="page" @endif class="rounded-full border px-4 py-2 transition {{ $active ? 'border-[#26342d] bg-[#26342d] text-white' : 'border-[#26342d]/15 hover:border-[#26342d]' }}">
                    {{ $label }}@if ($value !== '') <span class="opacity-70">({{ $counts[$value] ?? 0 }})</span>@endif
                </a>
            @endforeach
        </nav>

        <div class="mt-6 overflow-x-auto border border-[#26342d]/10 bg-white">
            <table class="w-full min-w-[980px] text-left text-sm">
                <thead class="bg-[#e9ece4] text-xs uppercase tracking-wider text-[#53635a]"><tr><th class="px-4 py-3">Order</th><th class="px-4 py-3">Pembeli</th><th class="px-4 py-3">Barang</th><th class="px-4 py-3">Total</th><th class="px-4 py-3">Pembayaran</th><th class="px-4 py-3">Aksi</th></tr></thead>
                <tbody class="divide-y divide-[#26342d]/10">
                    @forelse ($orders as $order)
                        <tr>
                            <td class="px-4 py-4 align-top">#{{ $order->id }}<p class="mt-1 text-xs text-[#68746c]">{{ $order->created_at->format('d/m/Y H:i') }}</p></td>
                            <td class="px-4 py-4 align-top"><div class="flex items-start gap-3"><x-avatar :user="$order->user" size="size-9" /><div>{{ $order->nama_pembeli }}<p class="mt-1 text-xs text-[#68746c]">{{ $order->user->email }}</p><p class="mt-1 max-w-[220px] break-words text-xs text-[#68746c]">{{ $order->alamat }}</p></div></div></td>
                            <td class="px-4 py-4 align-top">
                                @foreach ($order->items as $item)<p>{{ $item->nama_produk }} × {{ $item->jumlah }}</p>@endforeach
                            </td>
                            <td class="px-4 py-4 align-top">Rp{{ number_format((float) $order->total_harga, 0, ',', '.') }}</td>
                            <td class="px-4 py-4 align-top">
                                <span class="inline-block rounded-full px-3 py-1 text-xs font-semibold {{ $badge($order) }}">{{ $order->payment_status_label }}</span>
                                <p class="mt-2 text-xs text-[#68746c]">{{ $order->payment_channel_label }}</p>
                                @if ($order->payment_reference)<p class="font-mono text-xs text-[#68746c]">{{ $order->payment_reference }}</p>@endif
                                @if ($order->paid_at)<p class="mt-1 text-xs text-[#68746c]">Dibayar {{ $order->paid_at->format('d/m H:i') }}</p>@endif
                            </td>
                            <td class="px-4 py-4 align-top">
                                @if ($order->isCancelled())
                                    <span class="text-xs text-[#9b432c]">Dibatalkan · stok dikembalikan</span>
                                @else
                                    <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <label class="sr-only" for="status-{{ $order->id }}">Status pesanan #{{ $order->id }}</label>
                                        <select id="status-{{ $order->id }}" name="status" class="rounded-sm border border-[#26342d]/20 bg-white px-2 py-2 text-sm">
                                            @foreach ($statuses as $status)
                                                <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status === 'pending' ? 'menunggu bayar' : $status) }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="rounded-full bg-[#26342d] px-3 py-2 text-xs font-semibold text-white">Simpan</button>
                                    </form>
                                    @if ($order->isAwaitingPayment())
                                        <div class="mt-3 flex gap-4">
                                            @foreach (['paid' => 'Tandai lunas', 'cancelled' => 'Batalkan'] as $paymentStatus => $label)
                                                <form action="{{ route('admin.orders.update-payment-status', $order) }}" method="POST" @if ($paymentStatus === 'cancelled') onsubmit="return confirm('Batalkan pesanan #{{ $order->id }}? Stok akan dikembalikan.')" @endif>
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="payment_status" value="{{ $paymentStatus }}">
                                                    <button class="text-xs font-semibold {{ $paymentStatus === 'paid' ? 'text-[#314c38]' : 'text-[#9b432c]' }} underline underline-offset-4">{{ $label }}</button>
                                                </form>
                                            @endforeach
                                        </div>
                                    @endif
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-10 text-center text-[#68746c]">Belum ada pesanan{{ $filter ? ' dengan status ini' : '' }}.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-5">{{ $orders->links() }}</div>
    </section>
@endsection
