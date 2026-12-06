@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <section class="mx-auto grid max-w-7xl items-center gap-10 px-5 py-12 sm:px-8 sm:py-16 lg:grid-cols-[0.92fr_1.08fr] lg:gap-16 lg:py-20">
        <div class="max-w-xl">
            <p class="mb-5 text-xs font-bold uppercase tracking-[0.2em] text-[#bd5d3d]">Koleksi rumah yang terasa seperti rumah</p>
            <h1 class="font-serif text-5xl leading-[1.08] text-[#26342d] sm:text-6xl">Ruang yang baik, dimulai dari pilihan yang tepat.</h1>
            <p class="mt-6 max-w-lg text-base leading-7 text-[#68746c]">Temukan furnitur kayu yang dibuat dengan perhatian pada detail, kenyamanan, dan cerita di balik setiap ruang.</p>
            <div class="mt-9 flex flex-wrap items-center gap-3">
                <a href="{{ route('products.index') }}" class="rounded-full bg-[#bd5d3d] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#a74d31]">Lihat koleksi <span aria-hidden="true">↗</span></a>
                <a href="{{ route('about') }}" class="rounded-full border border-[#26342d]/20 px-6 py-3 text-sm font-semibold text-[#26342d] transition hover:border-[#26342d]">Kenali kami</a>
            </div>
            <div class="mt-12 flex items-center gap-4 border-t border-[#26342d]/10 pt-5 text-sm text-[#68746c]">
                <span class="font-serif text-3xl text-[#bd5d3d]">01</span>
                <span>Desain sederhana, material yang bertahan lama.</span>
            </div>
        </div>
        <div class="relative min-h-[360px] overflow-hidden rounded-sm bg-[#d9d4c8] sm:min-h-[480px]">
            <img src="https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=1600&q=85" alt="Ruang keluarga hangat dengan furnitur kayu dan cahaya alami" class="absolute inset-0 size-full object-cover">
            <div class="absolute bottom-5 left-5 max-w-xs bg-[#f6f5ef]/95 p-4 sm:bottom-7 sm:left-7">
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#bd5d3d]">Ruang untuk pulang</p>
                <p class="mt-1 font-serif text-xl">Temukan nyamanmu.</p>
            </div>
        </div>
    </section>

    <section class="border-y border-[#26342d]/10 bg-[#e9ece4]">
        <div class="mx-auto grid max-w-7xl gap-6 px-5 py-8 sm:grid-cols-3 sm:px-8">
            <div><p class="font-serif text-xl">Material pilihan</p><p class="mt-1 text-sm text-[#68746c]">Kayu dengan karakter dan kualitas.</p></div>
            <div><p class="font-serif text-xl">Bentuk fungsional</p><p class="mt-1 text-sm text-[#68746c]">Dirancang untuk menemani keseharian.</p></div>
            <div><p class="font-serif text-xl">Dibuat dengan teliti</p><p class="mt-1 text-sm text-[#68746c]">Detail kecil yang membuat perbedaan.</p></div>
        </div>
    </section>
@endsection