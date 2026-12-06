@extends('layouts.app')

@section('title', 'Bayar pesanan #'.$order->id)

@section('content')
    @php
        $method = $order->payment_method;
        $rupiah = 'Rp'.number_format((float) $order->total_harga, 0, ',', '.');
        $steps = match ($method) {
            'virtual_account' => [
                'Buka aplikasi mobile banking atau ATM '.$order->payment_channel_label.'.',
                'Pilih menu Transfer → Virtual Account, lalu masukkan nomor di atas.',
                'Pastikan nominal sesuai dan selesaikan pembayaran.',
            ],
            'qris' => [
                'Buka aplikasi bank atau e-wallet apa pun yang mendukung QRIS.',
                'Pindai kode QR di atas.',
                'Periksa nominal, lalu konfirmasi pembayaran.',
            ],
            default => [
                'Buka aplikasi '.$order->payment_channel_label.' di ponselmu.',
                'Cari tagihan dengan kode referensi di atas.',
                'Konfirmasi pembayaran dengan PIN atau biometrik.',
            ],
        };
        // Pola mirip QR yang deterministik per pesanan (hanya visual demo, tidak dapat dipindai).
        $size = 25;
        $cells = [];
        if ($method === 'qris') {
            $seed = crc32($order->payment_reference);
            for ($y = 0; $y < $size; $y++) {
                for ($x = 0; $x < $size; $x++) {
                    $inFinder = ($x < 8 && $y < 8) || ($x >= $size - 8 && $y < 8) || ($x < 8 && $y >= $size - 8);
                    if ($inFinder) { continue; }
                    $seed = ($seed * 1103515245 + 12345) & 0x7fffffff;
                    if (($seed >> 16) % 2 === 0) { $cells[] = [$x, $y]; }
                }
            }
        }
        $finders = [[0, 0], [$size - 7, 0], [0, $size - 7]];
    @endphp
    <section class="mx-auto max-w-4xl px-5 py-12 sm:px-8 sm:py-16">
        <a href="{{ route('user.orders.show', $order) }}" class="text-sm font-semibold text-[#68746c] underline underline-offset-4">← Detail pesanan</a>
        @if ($errors->any())
            <p class="mt-5 rounded-sm border border-[#bd5d3d]/30 bg-[#fcf0ec] px-4 py-3 text-sm text-[#9b432c]" role="alert">{{ $errors->first() }}</p>
        @endif
        <p class="mt-6 text-xs font-bold uppercase tracking-[0.2em] text-[#bd5d3d]">Pesanan #{{ $order->id }}</p>
        <h1 class="mt-2 font-serif text-4xl">Selesaikan pembayaran</h1>

        <div class="mt-8 grid gap-6 md:grid-cols-[1.1fr_0.9fr]">
            <div class="border border-[#26342d]/10 bg-white p-6 sm:p-8">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#26342d]/10 pb-5">
                    <div>
                        <p class="text-sm text-[#68746c]">{{ $order->payment_method_label }}</p>
                        <p class="font-semibold">{{ $order->payment_channel_label }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-[#68746c]">Bayar sebelum</p>
                        <p class="font-semibold" data-expires="{{ $order->payment_expires_at?->toIso8601String() }}" id="countdown">{{ $order->payment_expires_at?->translatedFormat('d M Y, H:i') }}</p>
                    </div>
                </div>

                @if ($method === 'qris')
                    <div class="mx-auto mt-6 w-56 border border-[#26342d]/15 bg-white p-3">
                        <svg viewBox="-1 -1 {{ $size + 2 }} {{ $size + 2 }}" class="w-full" role="img" aria-label="Kode QR demo untuk pesanan {{ $order->id }}" shape-rendering="crispEdges">
                            <rect x="-1" y="-1" width="{{ $size + 2 }}" height="{{ $size + 2 }}" fill="#fff"/>
                            @foreach ($cells as [$x, $y])<rect x="{{ $x }}" y="{{ $y }}" width="1" height="1" fill="#26342d"/>@endforeach
                            @foreach ($finders as [$fx, $fy])
                                <rect x="{{ $fx }}" y="{{ $fy }}" width="7" height="7" fill="#26342d"/>
                                <rect x="{{ $fx + 1 }}" y="{{ $fy + 1 }}" width="5" height="5" fill="#fff"/>
                                <rect x="{{ $fx + 2 }}" y="{{ $fy + 2 }}" width="3" height="3" fill="#26342d"/>
                            @endforeach
                        </svg>
                    </div>
                    <p class="mt-3 text-center font-mono text-xs text-[#68746c]">{{ $order->payment_reference }}</p>
                @else
                    <p class="mt-6 text-sm text-[#68746c]">{{ $method === 'virtual_account' ? 'Nomor Virtual Account' : 'Kode referensi tagihan' }}</p>
                    <div class="mt-1 flex flex-wrap items-center gap-3">
                        <p class="font-mono text-2xl font-semibold tracking-wide" id="payref">{{ $order->payment_reference }}</p>
                        <button type="button" id="copyref" class="rounded-full border border-[#26342d]/20 px-3 py-1 text-xs font-semibold transition hover:border-[#26342d]">Salin</button>
                    </div>
                @endif

                <p class="mt-6 text-sm text-[#68746c]">Total tagihan</p>
                <p class="mt-1 font-serif text-3xl">{{ $rupiah }}</p>

                <ol class="mt-7 list-decimal space-y-2 pl-5 text-sm leading-6 text-[#53635a]">
                    @foreach ($steps as $step)<li>{{ $step }}</li>@endforeach
                </ol>
            </div>

            <aside class="h-fit space-y-5">
                @if ($demo)
                    <div class="border border-[#e5c27b] bg-[#fff9e8] p-5">
                        <p class="text-xs font-bold uppercase tracking-wider text-[#715821]">Mode demo</p>
                        <p class="mt-2 text-sm leading-6 text-[#715821]">Tidak ada uang sungguhan. Tekan tombol di bawah untuk mensimulasikan pembayaran berhasil: pesanan akan lunas dan langsung muncul di panel admin.</p>
                        <form action="{{ route('user.orders.pay.simulate', $order) }}" method="POST" class="mt-4" id="payform">
                            @csrf
                            <button type="submit" id="paybtn" class="w-full rounded-full bg-[#26342d] px-5 py-3 font-semibold text-white transition hover:bg-[#3b4b42] disabled:opacity-60">Simulasikan pembayaran berhasil</button>
                        </form>
                    </div>
                @endif
                <div class="border border-[#26342d]/10 bg-white p-5 text-sm">
                    <p class="font-semibold">Ringkasan</p>
                    <div class="mt-3 space-y-2">
                        @foreach ($order->items as $item)
                            <div class="flex justify-between gap-3"><span>{{ $item->nama_produk }} × {{ $item->jumlah }}</span><span class="shrink-0">Rp{{ number_format((float) $item->subtotal, 0, ',', '.') }}</span></div>
                        @endforeach
                        <div class="flex justify-between text-[#68746c]"><span>Ongkos kirim</span><span>Rp{{ number_format((float) $order->ongkir, 0, ',', '.') }}</span></div>
                    </div>
                </div>
                <form action="{{ route('user.orders.cancel', $order) }}" method="POST" onsubmit="return confirm('Batalkan pesanan ini? Stok akan dikembalikan.')">
                    @csrf
                    <button type="submit" class="text-sm font-semibold text-[#9b432c] underline underline-offset-4">Batalkan pesanan</button>
                </form>
            </aside>
        </div>
    </section>
@endsection

@section('scripts')
<script>
    (function () {
        const el = document.getElementById('countdown');
        if (el && el.dataset.expires) {
            const end = new Date(el.dataset.expires).getTime();
            const tick = () => {
                const left = Math.max(0, Math.floor((end - Date.now()) / 1000));
                const h = String(Math.floor(left / 3600)).padStart(2, '0');
                const m = String(Math.floor((left % 3600) / 60)).padStart(2, '0');
                const s = String(left % 60).padStart(2, '0');
                el.textContent = left > 0 ? h + ':' + m + ':' + s + ' lagi' : 'Waktu habis, muat ulang halaman';
                if (left > 0) setTimeout(tick, 1000);
            };
            tick();
        }
        const copy = document.getElementById('copyref');
        if (copy) {
            copy.addEventListener('click', () => {
                const text = document.getElementById('payref').textContent.trim();
                (navigator.clipboard ? navigator.clipboard.writeText(text) : Promise.reject()).then(
                    () => { copy.textContent = 'Tersalin'; },
                    () => { copy.textContent = 'Salin manual'; }
                );
            });
        }
        const form = document.getElementById('payform');
        if (form) {
            form.addEventListener('submit', () => {
                const btn = document.getElementById('paybtn');
                btn.disabled = true;
                btn.textContent = 'Memverifikasi pembayaran...';
            });
        }
    })();
</script>
@endsection
