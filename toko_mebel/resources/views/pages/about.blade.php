@extends('layouts.app')

@section('title', 'Tentang')

@section('content')
    <section class="mx-auto max-w-5xl px-5 py-16 sm:px-8 sm:py-24">
        <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#bd5d3d]">Tentang Ruang Kayu</p>
        <h1 class="mt-5 max-w-3xl font-serif text-4xl leading-tight sm:text-6xl">Kami percaya furnitur terbaik tumbuh bersama ceritamu.</h1>
        <div class="mt-10 grid gap-8 border-t border-[#26342d]/15 pt-8 md:grid-cols-[1fr_1.2fr]">
            <p class="font-serif text-2xl leading-snug text-[#53635a]">Ruang yang nyaman bukan soal banyaknya barang, melainkan tentang memilih yang benar-benar berarti.</p>
            <div class="space-y-5 leading-7 text-[#68746c]">
                <p>Ruang Kayu adalah toko mebel yang menghadirkan furnitur dengan bentuk sederhana, bahan pilihan, dan perhatian pada kenyamanan sehari-hari.</p>
                <p>Halaman ini merupakan contoh antarmuka untuk proyek toko mebel. Alur masuk dan pendaftaran masih berupa demo berbasis session dan belum menyimpan data akun.</p>
            </div>
        </div>
    </section>
@endsection