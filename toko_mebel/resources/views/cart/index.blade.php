@extends('layouts.app')

@section('title', 'Keranjang')

@section('content')
    <section class="mx-auto max-w-5xl px-5 py-12 sm:px-8 sm:py-16">
        <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#bd5d3d]">Pilihanmu</p>
        <h1 class="mt-3 font-serif text-4xl sm:text-5xl">Keranjang belanja</h1>
        @if ($errors->has('cart'))
            <p class="mt-6 border border-[#bd5d3d]/30 bg-[#fcf0ec] px-4 py-3 text-sm text-[#9b432c]" role="alert">{{ $errors->first('cart') }}</p>
        @endif

        @if ($items->isEmpty())
            <div class="mt-8 border-t border-[#26342d]/10 py-10 text-center">
                <p class="text-[#68746c]">Keranjangmu masih kosong.</p>
                <a href="{{ route('products.index') }}" class="mt-5 inline-block rounded-full bg-[#26342d] px-5 py-3 text-sm font-semibold text-white">Jelajahi katalog</a>
            </div>
        @else
            <div class="mt-8 divide-y divide-[#26342d]/10 border-y border-[#26342d]/10">
                @foreach ($items as $item)
                    <article class="grid grid-cols-[88px_1fr_auto] items-center gap-4 py-5 sm:grid-cols-[112px_1fr_auto_auto] sm:gap-6">
                        <a href="{{ route('products.show', $item['product']) }}" class="aspect-square overflow-hidden bg-[#e9ece4]">
                            @if ($item['product']->gambar_url)
                                <img src="{{ $item['product']->gambar_url }}" alt="{{ $item['product']->nama }}" class="size-full object-cover">
                            @endif
                        </a>
                        <div class="min-w-0">
                            <p class="text-xs uppercase tracking-wider text-[#68746c]">{{ $item['product']->category->nama }}</p>
                            <h2 class="mt-1 truncate font-serif text-xl">{{ $item['product']->nama }}</h2>
                            <p class="mt-1 text-sm text-[#68746c]">{{ $item['quantity'] }} × Rp{{ number_format((float) $item['product']->harga, 0, ',', '.') }}</p>
                        </div>
                        <p class="col-start-2 text-sm font-semibold sm:col-start-auto">Rp{{ number_format((float) $item['subtotal'], 0, ',', '.') }}</p>
                        <form action="{{ route('cart.remove', $item['product']) }}" method="POST" class="col-start-3 row-start-1 sm:col-start-auto sm:row-start-auto">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-[#9b432c] underline underline-offset-4">Hapus</button>
                        </form>
                    </article>
                @endforeach
            </div>
            <div class="ml-auto mt-7 max-w-sm">
                <div class="space-y-2 border-t border-[#26342d]/10 pt-4 text-sm">
                    <div class="flex justify-between"><span>Subtotal</span><span>Rp{{ number_format((float) $subtotal, 0, ',', '.') }}</span></div>
                    <div class="flex justify-between"><span>Estimasi ongkir</span><span>Rp{{ number_format((float) $ongkir, 0, ',', '.') }}</span></div>
                    <div class="flex justify-between pt-2 font-semibold"><span>Total</span><span>Rp{{ number_format((float) $total, 0, ',', '.') }}</span></div>
                </div>
                <a href="{{ route('cart.checkout') }}" class="mt-5 block rounded-full bg-[#bd5d3d] px-5 py-3 text-center text-sm font-semibold text-white transition hover:bg-[#a74d31]">Lanjut ke checkout</a>
            </div>
        @endif
    </section>
@endsection