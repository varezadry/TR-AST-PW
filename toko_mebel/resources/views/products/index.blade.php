@extends('layouts.app')

@section('title', 'Katalog')

@section('content')
    <section class="mx-auto max-w-7xl px-5 py-12 sm:px-8 sm:py-16">
        <div class="flex flex-wrap items-end justify-between gap-5 border-b border-[#26342d]/10 pb-7">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#bd5d3d]">Koleksi Ruang Kayu</p>
                <h1 class="mt-3 font-serif text-4xl sm:text-5xl">Furnitur untuk ruangmu.</h1>
            </div>
            <p class="text-sm text-[#68746c]">{{ $products->total() }} produk</p>
        </div>

        <form action="{{ route('products.index') }}" method="GET" class="mt-6 grid gap-3 border-b border-[#26342d]/10 pb-6 sm:grid-cols-2 lg:grid-cols-[1.4fr_1fr_1fr_1fr_1fr_auto]">
            <label class="sr-only" for="search">Cari produk</label>
            <input id="search" name="q" type="search" value="{{ $filters['q'] ?? '' }}" placeholder="Cari meja, kursi, sofa..." class="rounded-sm border border-[#26342d]/20 bg-white px-4 py-3 outline-none focus:border-[#bd5d3d]">
            <label class="sr-only" for="category_id">Kategori</label>
            <select id="category_id" name="category_id" class="rounded-sm border border-[#26342d]/20 bg-white px-4 py-3 outline-none focus:border-[#bd5d3d]">
                <option value="">Semua kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) ($filters['category_id'] ?? '') === (string) $category->id)>{{ $category->nama }}</option>
                @endforeach
            </select>
            <label class="sr-only" for="min_price">Harga minimum</label>
            <input id="min_price" name="min_price" type="number" min="0" value="{{ $filters['min_price'] ?? '' }}" placeholder="Harga minimum" class="rounded-sm border border-[#26342d]/20 bg-white px-4 py-3 outline-none focus:border-[#bd5d3d]">
            <label class="sr-only" for="max_price">Harga maksimum</label>
            <input id="max_price" name="max_price" type="number" min="0" value="{{ $filters['max_price'] ?? '' }}" placeholder="Harga maksimum" class="rounded-sm border border-[#26342d]/20 bg-white px-4 py-3 outline-none focus:border-[#bd5d3d]">
            <label class="sr-only" for="jenis_kayu">Material kayu</label>
            <select id="jenis_kayu" name="jenis_kayu" class="rounded-sm border border-[#26342d]/20 bg-white px-4 py-3 outline-none focus:border-[#bd5d3d]">
                <option value="">Semua material</option>
                @foreach ($materials as $material)
                    <option value="{{ $material }}" @selected(($filters['jenis_kayu'] ?? '') === $material)>{{ $material }}</option>
                @endforeach
            </select>
            <button type="submit" class="rounded-full bg-[#26342d] px-5 py-3 text-sm font-semibold text-white">Terapkan</button>
        </form>

        @if ($products->isEmpty())
            <p class="py-16 text-center text-[#68746c]">Belum ada produk di katalog.</p>
        @else
            <div class="grid gap-x-5 gap-y-9 py-9 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach ($products as $product)
                    <article class="group min-w-0">
                        <a href="{{ route('products.show', $product) }}" class="block">
                            <div class="aspect-[4/3] overflow-hidden bg-[#e9ece4]">
                                @if ($product->gambar_url)
                                    <img src="{{ $product->gambar_url }}" alt="{{ $product->nama }}" class="size-full object-cover transition duration-500 group-hover:scale-[1.03]">
                                @else
                                    <div class="grid size-full place-items-center text-sm text-[#68746c]">Gambar belum tersedia</div>
                                @endif
                            </div>
                            <p class="mt-4 text-xs font-semibold uppercase tracking-[0.14em] text-[#bd5d3d]">{{ $product->category->nama }}</p>
                            <h2 class="mt-1 font-serif text-2xl">{{ $product->nama }}</h2>
                        </a>
                        <div class="mt-2 flex items-center justify-between gap-3">
                            <p class="font-semibold">Rp{{ number_format((float) $product->harga, 0, ',', '.') }}</p>
                            <p class="text-xs text-[#68746c]">{{ $product->stok > 0 ? "Stok {$product->stok}" : 'Habis' }}</p>
                        </div>
                        @auth
                            @if (auth()->user()->role === 'user' && $product->stok > 0)
                                <form action="{{ route('cart.add') }}" method="POST" class="mt-3">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="w-full rounded-full border border-[#26342d]/20 px-4 py-2.5 text-sm font-semibold transition hover:border-[#26342d]">Tambah ke keranjang</button>
                                </form>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="mt-3 inline-block text-sm font-semibold text-[#a74d31] underline underline-offset-4">Masuk untuk membeli</a>
                        @endauth
                    </article>
                @endforeach
            </div>
            {{ $products->links() }}
        @endif
    </section>
@endsection