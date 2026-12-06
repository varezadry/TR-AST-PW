@extends('layouts.app')

@section('title', $product->nama)

@section('content')
    <section class="mx-auto grid max-w-7xl gap-9 px-5 py-12 sm:px-8 sm:py-16 lg:grid-cols-2 lg:gap-16">
        <div>
            <div class="relative aspect-[4/3] overflow-hidden bg-[#e9ece4]">
                @if ($product->galeri_urls)
                    <img id="product-gallery-image" src="{{ $product->galeri_urls[0] }}" alt="{{ $product->nama }}" class="size-full object-cover">
                    @if (count($product->galeri_urls) > 1)
                        <button id="gallery-previous" type="button" aria-label="Foto sebelumnya" class="absolute left-3 top-1/2 grid size-10 -translate-y-1/2 place-items-center rounded-full bg-white/90 text-xl shadow">‹</button>
                        <button id="gallery-next" type="button" aria-label="Foto berikutnya" class="absolute right-3 top-1/2 grid size-10 -translate-y-1/2 place-items-center rounded-full bg-white/90 text-xl shadow">›</button>
                    @endif
                @else
                    <div class="grid size-full place-items-center text-sm text-[#68746c]">Gambar belum tersedia</div>
                @endif
            </div>
            @if (count($product->galeri_urls) > 1)
                <div class="mt-3 flex gap-3 overflow-x-auto" aria-label="Galeri foto produk">
                    @foreach ($product->galeri_urls as $index => $imageUrl)
                        <button type="button" data-gallery-index="{{ $index }}" aria-label="Tampilkan foto {{ $index + 1 }}" class="size-16 shrink-0 overflow-hidden border-2 border-transparent focus:border-[#bd5d3d]">
                            <img src="{{ $imageUrl }}" alt="" class="size-full object-cover">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>
        <div class="self-center">
            <a href="{{ route('products.index') }}" class="text-sm font-semibold text-[#68746c] underline underline-offset-4">← Kembali ke katalog</a>
            <p class="mt-8 text-xs font-bold uppercase tracking-[0.18em] text-[#bd5d3d]">{{ $product->category->nama }}</p>
            <h1 class="mt-3 font-serif text-4xl sm:text-5xl">{{ $product->nama }}</h1>
            <p class="mt-5 text-2xl font-semibold">Rp{{ number_format((float) $product->harga, 0, ',', '.') }}</p>
            <a href="#reviews" class="mt-2 inline-flex items-center gap-2 text-sm text-[#68746c] underline underline-offset-4">
                <span class="text-[#bd5d3d]">{{ $product->reviews_count ? str_repeat('★', (int) round($product->reviews_avg_rating)).str_repeat('☆', 5 - (int) round($product->reviews_avg_rating)) : '☆☆☆☆☆' }}</span>
                {{ $product->reviews_count ? number_format((float) $product->reviews_avg_rating, 1).' ('.$product->reviews_count.' ulasan)' : 'Belum ada ulasan' }}
            </a>
            <p class="mt-5 leading-7 text-[#68746c]">{{ $product->deskripsi ?: 'Deskripsi produk belum tersedia.' }}</p>
            <p class="mt-5 text-sm text-[#68746c]">{{ $product->stok > 0 ? "Tersedia {$product->stok} unit" : 'Stok sedang habis' }}</p>
            @if ($errors->has('cart'))
                <p class="mt-4 text-sm text-[#9b432c]" role="alert">{{ $errors->first('cart') }}</p>
            @endif
            @auth
                @if (auth()->user()->role === 'user' && $product->stok > 0)
                    <form action="{{ route('cart.add') }}" method="POST" class="mt-7 flex flex-wrap items-center gap-3">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <label for="quantity" class="sr-only">Jumlah</label>
                        <input id="quantity" type="number" name="quantity" min="1" max="{{ min(99, $product->stok) }}" value="1" class="w-24 rounded-sm border border-[#26342d]/20 bg-white px-3 py-3 outline-none focus:border-[#bd5d3d]">
                        <button type="submit" class="rounded-full bg-[#bd5d3d] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#a74d31]">Tambah ke keranjang</button>
                    </form>
                @endif
            @else
                <a href="{{ route('login') }}" class="mt-7 inline-block rounded-full bg-[#bd5d3d] px-6 py-3 text-sm font-semibold text-white">Masuk untuk membeli</a>
            @endauth
        </div>
    </section>

    <section class="mx-auto grid max-w-7xl gap-12 border-t border-[#26342d]/10 px-5 py-12 sm:px-8 sm:py-16 lg:grid-cols-[0.8fr_1.2fr]">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#bd5d3d]">Detail produk</p>
            <h2 class="mt-3 font-serif text-3xl">Spesifikasi</h2>
            <dl class="mt-6 divide-y divide-[#26342d]/10 border-y border-[#26342d]/10 text-sm">
                <div class="flex justify-between gap-5 py-3"><dt class="text-[#68746c]">Jenis kayu</dt><dd class="text-right">{{ $product->jenis_kayu ?: 'Belum dicantumkan' }}</dd></div>
                <div class="flex justify-between gap-5 py-3"><dt class="text-[#68746c]">Dimensi</dt><dd class="text-right">{{ $product->dimensi ?: 'Belum dicantumkan' }}</dd></div>
                <div class="flex justify-between gap-5 py-3"><dt class="text-[#68746c]">Berat</dt><dd class="text-right">{{ $product->berat ? number_format((float) $product->berat, 2, ',', '.').' kg' : 'Belum dicantumkan' }}</dd></div>
                <div class="flex justify-between gap-5 py-3"><dt class="text-[#68746c]">Kategori</dt><dd class="text-right">{{ $product->category->nama }}</dd></div>
            </dl>
        </div>

        <div id="reviews">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div><p class="text-xs font-bold uppercase tracking-[0.18em] text-[#bd5d3d]">Pengalaman pembeli</p><h2 class="mt-3 font-serif text-3xl">Ulasan</h2></div>
                <p class="font-serif text-2xl text-[#bd5d3d]">{{ $product->reviews_count ? number_format((float) $product->reviews_avg_rating, 1).' / 5' : '— / 5' }}</p>
            </div>
            <div class="mt-6 divide-y divide-[#26342d]/10 border-y border-[#26342d]/10">
                @forelse ($product->reviews as $review)
                    <article class="py-5">
                        <div class="flex flex-wrap items-center justify-between gap-3"><h3 class="flex items-center gap-3 font-semibold"><x-avatar :user="$review->user" size="size-8" />{{ $review->user->name }}</h3><span class="text-sm text-[#bd5d3d]">{{ str_repeat('★', $review->rating).str_repeat('☆', 5 - $review->rating) }}</span></div>
                        <p class="mt-2 text-sm leading-6 text-[#68746c]">{{ $review->ulasan }}</p>
                    </article>
                @empty
                    <p class="py-6 text-sm text-[#68746c]">Belum ada ulasan untuk produk ini.</p>
                @endforelse
            </div>

            @if ($canReview)
                <form action="{{ route('products.reviews.store', $product) }}" method="POST" class="mt-7 border border-[#26342d]/10 bg-white p-5 sm:p-6">
                    @csrf
                    <h3 class="font-serif text-xl">{{ $userReview ? 'Perbarui ulasanmu' : 'Tulis ulasan' }}</h3>
                    @if ($errors->any())<p class="mt-4 text-sm text-[#9b432c]" role="alert">{{ $errors->first() }}</p>@endif
                    <label for="rating" class="mt-5 block text-sm font-semibold">Rating</label>
                    <select id="rating" name="rating" required class="mt-2 w-full rounded-sm border border-[#26342d]/20 bg-white px-3 py-3">
                        @foreach (range(5, 1) as $rating)
                            <option value="{{ $rating }}" @selected((int) old('rating', $userReview?->rating ?? 5) === $rating)>{{ $rating }} dari 5</option>
                        @endforeach
                    </select>
                    <label for="ulasan" class="mt-5 block text-sm font-semibold">Ulasan</label>
                    <textarea id="ulasan" name="ulasan" rows="4" minlength="5" maxlength="2000" required class="mt-2 w-full rounded-sm border border-[#26342d]/20 bg-white px-3 py-3">{{ old('ulasan', $userReview?->ulasan) }}</textarea>
                    <button type="submit" class="mt-4 rounded-full bg-[#26342d] px-5 py-3 text-sm font-semibold text-white">Kirim ulasan</button>
                </form>
            @elseif (auth()->check() && auth()->user()->role === 'user')
                <p class="mt-6 text-sm text-[#68746c]">Ulasan tersedia setelah pembayaran produk ini terkonfirmasi.</p>
            @elseif (! auth()->check())
                <a href="{{ route('login') }}" class="mt-6 inline-block text-sm font-semibold text-[#a74d31] underline underline-offset-4">Masuk untuk menulis ulasan</a>
            @else
                <p class="mt-6 text-sm text-[#68746c]">Ulasan hanya dapat diberikan oleh user yang telah membeli produk ini.</p>
            @endif
        </div>
    </section>
@endsection

@if (count($product->galeri_urls) > 1)
    @section('scripts')
        <script>
            (() => {
                const images = {{ Illuminate\Support\Js::from($product->galeri_urls) }};
                const mainImage = document.getElementById('product-gallery-image');
                const thumbnails = [...document.querySelectorAll('[data-gallery-index]')];
                let activeIndex = 0;

                const showImage = (index) => {
                    activeIndex = (index + images.length) % images.length;
                    mainImage.src = images[activeIndex];
                    thumbnails.forEach((thumbnail, thumbnailIndex) => {
                        thumbnail.classList.toggle('border-[#bd5d3d]', thumbnailIndex === activeIndex);
                    });
                };

                thumbnails.forEach((thumbnail) => thumbnail.addEventListener('click', () => showImage(Number(thumbnail.dataset.galleryIndex))));
                document.getElementById('gallery-previous').addEventListener('click', () => showImage(activeIndex - 1));
                document.getElementById('gallery-next').addEventListener('click', () => showImage(activeIndex + 1));
            })();
        </script>
    @endsection
@endif