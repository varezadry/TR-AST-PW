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
                <p class="mt-1 font-serif text-2xl">{{ ucfirst($order->status) }}</p>
                <p class="mt-4 text-sm text-[#68746c]">Status pembayaran</p>
                <p class="mt-1 font-semibold">{{ ucfirst($order->payment_status) }}</p>
                <p class="mt-4 text-sm text-[#68746c]">Penerima</p>
                <p class="mt-1">{{ $order->nama_pembeli }}</p>
                <p class="mt-1 break-words text-sm text-[#68746c]">{{ $order->alamat }}</p>

                @if ($order->status === 'pending' && $order->payment_status !== 'paid')
                    @if (config('services.midtrans.server_key') && config('services.midtrans.client_key'))
                        <form id="midtrans-payment-form" action="{{ route('user.orders.payment-token', $order) }}" method="POST" class="mt-6">
                            @csrf
                            <button type="submit" class="w-full rounded-full bg-[#bd5d3d] px-5 py-3 font-semibold text-white transition hover:bg-[#a74d31]">Bayar dengan Midtrans</button>
                            <p id="payment-error" class="mt-3 hidden text-sm text-[#9b432c]" role="alert"></p>
                        </form>
                    @else
                        <p class="mt-6 border border-[#e5c27b] bg-[#fff9e8] p-3 text-sm text-[#715821]">Midtrans belum dikonfigurasi. Admin perlu mengisi Sandbox Server Key dan Client Key di `.env`.</p>
                    @endif
                @endif
            </aside>
        </div>
    </section>
@endsection

@if (config('services.midtrans.server_key') && config('services.midtrans.client_key') && $order->status === 'pending' && $order->payment_status !== 'paid')
    @section('scripts')
        <script src="{{ config('services.midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
        <script>
            document.getElementById('midtrans-payment-form')?.addEventListener('submit', async (event) => {
                event.preventDefault();
                const form = event.currentTarget;
                const button = form.querySelector('button');
                const error = document.getElementById('payment-error');
                button.disabled = true;
                button.textContent = 'Menyiapkan pembayaran...';
                error.classList.add('hidden');

                try {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': form.querySelector('[name="_token"]').value,
                        },
                    });
                    const payload = await response.json();

                    if (!response.ok) {
                        throw new Error(payload.message || 'Token pembayaran gagal dibuat.');
                    }

                    window.snap.pay(payload.snap_token, {
                        onSuccess: () => window.location.reload(),
                        onPending: () => window.location.reload(),
                        onError: () => window.location.reload(),
                        onClose: () => {
                            button.disabled = false;
                            button.textContent = 'Bayar dengan Midtrans';
                        },
                    });
                } catch (exception) {
                    error.textContent = exception.message;
                    error.classList.remove('hidden');
                    button.disabled = false;
                    button.textContent = 'Bayar dengan Midtrans';
                }
            });
        </script>
    @endsection
@endif