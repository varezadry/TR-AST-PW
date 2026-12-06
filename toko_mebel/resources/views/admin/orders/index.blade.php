@extends('layouts.app')

@section('title', 'Kelola Pesanan')

@section('content')
    <section class="mx-auto max-w-7xl px-5 py-10 sm:px-8 sm:py-14">
        <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#bd5d3d]">Administrasi</p>
        <h1 class="mt-3 font-serif text-4xl">Kelola pesanan</h1>
        @if (session('status'))<p class="mt-5 text-sm text-[#314c38]" role="status">{{ session('status') }}</p>@endif
        @if ($errors->any())<p class="mt-5 text-sm text-[#9b432c]" role="alert">{{ $errors->first() }}</p>@endif
        <div class="mt-7 overflow-x-auto border border-[#26342d]/10 bg-white">
            <table class="w-full min-w-[880px] text-left text-sm">
                <thead class="bg-[#e9ece4] text-xs uppercase tracking-wider text-[#53635a]"><tr><th class="px-4 py-3">Order</th><th class="px-4 py-3">Pembeli</th><th class="px-4 py-3">Total</th><th class="px-4 py-3">Pembayaran</th><th class="px-4 py-3">Status proses</th><th class="px-4 py-3">Ubah status</th></tr></thead>
                <tbody class="divide-y divide-[#26342d]/10">
                    @forelse ($orders as $order)
                        <tr>
                            <td class="px-4 py-4">#{{ $order->id }}<p class="mt-1 text-xs text-[#68746c]">{{ $order->created_at->format('d/m/Y H:i') }}</p></td>
                            <td class="px-4 py-4">{{ $order->nama_pembeli }}<p class="mt-1 text-xs text-[#68746c]">{{ $order->user->email }}</p></td>
                            <td class="px-4 py-4">Rp{{ number_format((float) $order->total_harga, 0, ',', '.') }}</td>
                            <td class="px-4 py-4">{{ ucfirst($order->payment_status) }}</td>
                            <td class="px-4 py-4">{{ ucfirst($order->status) }}</td>
                            <td class="px-4 py-4">
                                <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="rounded-sm border border-[#26342d]/20 bg-white px-2 py-2 text-sm">
                                        @foreach ($statuses as $status)
                                            <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="rounded-full bg-[#26342d] px-3 py-2 text-xs font-semibold text-white">Simpan</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-10 text-center text-[#68746c]">Belum ada pesanan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-5">{{ $orders->links() }}</div>
    </section>
@endsection