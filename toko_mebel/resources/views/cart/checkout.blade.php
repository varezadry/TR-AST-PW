@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
    <section class="mx-auto grid max-w-6xl gap-9 px-5 py-12 sm:px-8 sm:py-16 lg:grid-cols-[1fr_0.8fr]">
        <form action="{{ route('cart.checkout.submit') }}" method="POST" class="border border-[#26342d]/10 bg-white p-6 sm:p-9">
            @csrf
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#bd5d3d]">Satu langkah lagi</p>
            <h1 class="mt-3 font-serif text-4xl">Informasi pengiriman</h1>
            @if ($errors->any())
                <p class="mt-5 rounded-sm border border-[#bd5d3d]/30 bg-[#fcf0ec] px-4 py-3 text-sm text-[#9b432c]" role="alert">{{ $errors->first() }}</p>
            @endif
            <label for="nama_pembeli" class="mt-7 block text-sm font-semibold">Nama penerima</label>
            <input id="nama_pembeli" name="nama_pembeli" value="{{ old('nama_pembeli', auth()->user()->name) }}" required class="mt-2 w-full rounded-sm border border-[#26342d]/20 bg-[#fbfbf8] px-4 py-3 outline-none focus:border-[#bd5d3d]">
            <label for="alamat" class="mt-5 block text-sm font-semibold">Alamat lengkap</label>
            <textarea id="alamat" name="alamat" rows="4" required class="mt-2 w-full rounded-sm border border-[#26342d]/20 bg-[#fbfbf8] px-4 py-3 outline-none focus:border-[#bd5d3d]">{{ old('alamat') }}</textarea>
            <fieldset class="mt-8">
                <legend class="text-sm font-semibold">Metode pembayaran</legend>
                @foreach ($channelGroups as $method => $channels)
                    <p class="mt-4 text-xs font-bold uppercase tracking-wider text-[#68746c]">{{ $methodLabels[$method] }}</p>
                    <div class="mt-2 grid gap-2 sm:grid-cols-2">
                        @foreach ($channels as $key => $label)
                            <label class="flex cursor-pointer items-center gap-3 rounded-sm border border-[#26342d]/15 bg-[#fbfbf8] px-4 py-3 text-sm transition hover:border-[#bd5d3d] has-[:checked]:border-[#bd5d3d] has-[:checked]:bg-[#fcf0ec]">
                                <input type="radio" name="payment_channel" value="{{ $key }}" @checked(old('payment_channel') === $key) required class="accent-[#bd5d3d]">
                                <span>{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                @endforeach
                <p class="mt-4 text-xs leading-5 text-[#68746c]">Mode demo: pembayaran disimulasikan, tidak ada uang sungguhan yang dipindahkan.</p>
            </fieldset>
            <button type="submit" class="mt-7 w-full rounded-full bg-[#bd5d3d] px-5 py-3 font-semibold text-white transition hover:bg-[#a74d31]">Buat pesanan &amp; lanjut bayar</button>
        </form>
        <aside class="h-fit border-t border-[#26342d]/10 py-6 lg:border-l lg:border-t-0 lg:pl-8">
            <h2 class="font-serif text-2xl">Ringkasan pesanan</h2>
            <div class="mt-5 space-y-4">
                @foreach ($items as $item)
                    <div class="flex justify-between gap-4 text-sm">
                        <span>{{ $item['product']->nama }} × {{ $item['quantity'] }}</span>
                        <span class="shrink-0">Rp{{ number_format((float) $item['subtotal'], 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>
            <div class="mt-6 space-y-3 border-t border-[#26342d]/10 pt-5 text-sm">
                <div class="flex justify-between"><span>Subtotal</span><span>Rp{{ number_format((float) $subtotal, 0, ',', '.') }}</span></div>
                <div class="flex justify-between"><span>Ongkos kirim</span><span>Rp{{ number_format((float) $ongkir, 0, ',', '.') }}</span></div>
                <div class="flex justify-between border-t border-[#26342d]/10 pt-4 text-base font-semibold"><span>Total bayar</span><span>Rp{{ number_format((float) $total, 0, ',', '.') }}</span></div>
            </div>
        </aside>
    </section>
@endsection