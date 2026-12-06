@extends('layouts.app')

@section('title', $product->exists ? 'Edit Produk' : 'Tambah Produk')

@section('content')
    <section class="mx-auto max-w-3xl px-5 py-10 sm:px-8 sm:py-14">
        <a href="{{ route('admin.products.index') }}" class="text-sm font-semibold text-[#68746c] underline underline-offset-4">← Kembali ke daftar produk</a>
        <h1 class="mt-5 font-serif text-4xl">{{ $product->exists ? 'Edit produk' : 'Tambah produk' }}</h1>
        @if ($errors->any())
            <p class="mt-5 rounded-sm border border-[#bd5d3d]/30 bg-[#fcf0ec] px-4 py-3 text-sm text-[#9b432c]" role="alert">{{ $errors->first() }}</p>
        @endif
        <form action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="mt-7 space-y-5 border border-[#26342d]/10 bg-white p-6 sm:p-8">
            @csrf
            @if ($product->exists)
                @method('PUT')
            @endif
            <div>
                <label for="nama" class="block text-sm font-semibold">Nama produk</label>
                <input id="nama" name="nama" value="{{ old('nama', $product->nama) }}" required class="mt-2 w-full rounded-sm border border-[#26342d]/20 bg-[#fbfbf8] px-4 py-3 outline-none focus:border-[#bd5d3d]">
            </div>
            <div>
                <label for="kategori_id" class="block text-sm font-semibold">Kategori</label>
                <select id="kategori_id" name="kategori_id" required class="mt-2 w-full rounded-sm border border-[#26342d]/20 bg-[#fbfbf8] px-4 py-3 outline-none focus:border-[#bd5d3d]">
                    <option value="">Pilih kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) old('kategori_id', $product->kategori_id) === (string) $category->id)>{{ $category->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid gap-5 sm:grid-cols-2">
                <div><label for="harga" class="block text-sm font-semibold">Harga (Rp)</label><input id="harga" name="harga" type="number" min="0.01" step="0.01" value="{{ old('harga', $product->harga) }}" required class="mt-2 w-full rounded-sm border border-[#26342d]/20 bg-[#fbfbf8] px-4 py-3 outline-none focus:border-[#bd5d3d]"></div>
                <div><label for="stok" class="block text-sm font-semibold">Stok</label><input id="stok" name="stok" type="number" min="0" step="1" value="{{ old('stok', $product->stok ?? 0) }}" required class="mt-2 w-full rounded-sm border border-[#26342d]/20 bg-[#fbfbf8] px-4 py-3 outline-none focus:border-[#bd5d3d]"></div>
            </div>
            <div><label for="deskripsi" class="block text-sm font-semibold">Deskripsi</label><textarea id="deskripsi" name="deskripsi" rows="4" class="mt-2 w-full rounded-sm border border-[#26342d]/20 bg-[#fbfbf8] px-4 py-3 outline-none focus:border-[#bd5d3d]">{{ old('deskripsi', $product->deskripsi) }}</textarea></div>
            <div class="grid gap-5 sm:grid-cols-3">
                <div><label for="jenis_kayu" class="block text-sm font-semibold">Jenis kayu</label><input id="jenis_kayu" name="jenis_kayu" value="{{ old('jenis_kayu', $product->jenis_kayu) }}" placeholder="Jati, mahoni..." class="mt-2 w-full rounded-sm border border-[#26342d]/20 bg-[#fbfbf8] px-4 py-3 outline-none focus:border-[#bd5d3d]"></div>
                <div><label for="dimensi" class="block text-sm font-semibold">Dimensi</label><input id="dimensi" name="dimensi" value="{{ old('dimensi', $product->dimensi) }}" placeholder="P × L × T cm" class="mt-2 w-full rounded-sm border border-[#26342d]/20 bg-[#fbfbf8] px-4 py-3 outline-none focus:border-[#bd5d3d]"></div>
                <div><label for="berat" class="block text-sm font-semibold">Berat (kg)</label><input id="berat" name="berat" type="number" min="0" step="0.01" value="{{ old('berat', $product->berat) }}" class="mt-2 w-full rounded-sm border border-[#26342d]/20 bg-[#fbfbf8] px-4 py-3 outline-none focus:border-[#bd5d3d]"></div>
            </div>
            <div>
                <label for="gambar" class="block text-sm font-semibold">Gambar utama (otomatis dioptimasi ke WebP, maks. 5 MB)</label>
                <input id="gambar" name="gambar" type="file" accept="image/jpeg,image/png,image/webp" class="mt-2 block w-full text-sm text-[#68746c] file:mr-4 file:rounded-full file:border-0 file:bg-[#e9ece4] file:px-4 file:py-2 file:font-semibold file:text-[#26342d]">
                @if ($product->gambar_url)
                    <img src="{{ $product->gambar_url }}" alt="Gambar {{ $product->nama }}" class="mt-4 aspect-video max-h-56 object-cover">
                @endif
            </div>
            <div>
                <label for="galeri" class="block text-sm font-semibold">Foto galeri (maks. 8 foto, masing-masing maks. 5 MB)</label>
                <input id="galeri" name="galeri[]" type="file" accept="image/jpeg,image/png,image/webp" multiple class="mt-2 block w-full text-sm text-[#68746c] file:mr-4 file:rounded-full file:border-0 file:bg-[#e9ece4] file:px-4 file:py-2 file:font-semibold file:text-[#26342d]">
                @if ($product->galeri_urls)
                    <div class="mt-4 flex flex-wrap gap-3">
                        @foreach ($product->galeri_urls as $imageUrl)
                            <img src="{{ $imageUrl }}" alt="Foto galeri {{ $product->nama }}" class="size-20 object-cover">
                        @endforeach
                    </div>
                @endif
            </div>
            <button type="submit" class="w-full rounded-full bg-[#bd5d3d] px-5 py-3 font-semibold text-white transition hover:bg-[#a74d31]">{{ $product->exists ? 'Simpan perubahan' : 'Simpan produk' }}</button>
        </form>
    </section>
@endsection