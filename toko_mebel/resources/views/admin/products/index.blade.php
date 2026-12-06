@extends('layouts.app')

@section('title', 'Kelola Produk')

@section('content')
    <section class="mx-auto max-w-7xl px-5 py-10 sm:px-8 sm:py-14">
        <div class="flex flex-wrap items-end justify-between gap-5 border-b border-[#26342d]/10 pb-6">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#bd5d3d]">Administrasi</p>
                <h1 class="mt-3 font-serif text-4xl">Kelola produk</h1>
            </div>
            <a href="{{ route('admin.products.create') }}" class="rounded-full bg-[#bd5d3d] px-5 py-3 text-sm font-semibold text-white">Tambah produk</a>
        </div>
        @if (session('status'))
            <p class="mt-5 text-sm text-[#314c38]" role="status">{{ session('status') }}</p>
        @endif
        @if ($errors->any())
            <p class="mt-5 text-sm text-[#9b432c]" role="alert">{{ $errors->first() }}</p>
        @endif

        <div class="mt-7 overflow-x-auto border border-[#26342d]/10 bg-white">
            <table class="w-full min-w-[700px] text-left text-sm">
                <thead class="bg-[#e9ece4] text-xs uppercase tracking-wider text-[#53635a]"><tr><th class="px-4 py-3">Produk</th><th class="px-4 py-3">Kategori</th><th class="px-4 py-3">Harga</th><th class="px-4 py-3">Stok</th><th class="px-4 py-3 text-right">Aksi</th></tr></thead>
                <tbody class="divide-y divide-[#26342d]/10">
                    @forelse ($products as $product)
                        <tr>
                            <td class="px-4 py-4 font-medium">{{ $product->nama }}</td>
                            <td class="px-4 py-4 text-[#68746c]">{{ $product->category->nama }}</td>
                            <td class="px-4 py-4">Rp{{ number_format((float) $product->harga, 0, ',', '.') }}</td>
                            <td class="px-4 py-4 {{ $product->stok <= 3 ? 'font-semibold text-[#9b432c]' : '' }}">{{ $product->stok === 0 ? 'Habis' : $product->stok }}</td>
                            <td class="px-4 py-4"><div class="flex justify-end gap-4"><a href="{{ route('admin.products.edit', $product) }}" class="font-semibold text-[#a74d31] underline underline-offset-4">Edit</a><form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">@csrf @method('DELETE')<button class="font-semibold text-[#9b432c] underline underline-offset-4">Hapus</button></form></div></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-10 text-center text-[#68746c]">Belum ada produk. Tambahkan produk pertama.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-5">{{ $products->links() }}</div>
    </section>
@endsection