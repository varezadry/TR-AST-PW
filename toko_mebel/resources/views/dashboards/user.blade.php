@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <section class="mx-auto max-w-7xl px-5 py-12 sm:px-8 sm:py-16">
        <div class="border-b border-[#26342d]/10 pb-8">
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#bd5d3d]">Dashboard pengguna</p>
            <h1 class="mt-4 font-serif text-4xl sm:text-5xl">Halo, {{ $user->name }}!</h1>
            <p class="mt-4 max-w-2xl leading-7 text-[#68746c]">Selamat datang di Ruang Kayu. Jelajahi inspirasi dan temukan furnitur yang cocok untuk ruangmu.</p>
        </div>
        <div class="grid gap-6 py-8 md:grid-cols-[1.2fr_0.8fr]">
            <div class="flex min-h-64 flex-col justify-between bg-[#d7e1d3] p-6 sm:p-8">
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#53635a]">Pilihan minggu ini</p>
                <div>
                    <h2 class="font-serif text-3xl">Ruang nyaman, dimulai dari satu pilihan.</h2>
                    <a href="{{ route('about') }}" class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-[#26342d] underline underline-offset-4">Kenali Ruang Kayu <span aria-hidden="true">↗</span></a>
                </div>
            </div>
            <div class="border border-[#26342d]/10 bg-white p-6 sm:p-8">
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#bd5d3d]">Profil akun</p>
                <h2 class="mt-3 font-serif text-2xl">Mulai jelajahi</h2>
                <p class="mt-3 break-all leading-6 text-[#68746c]">{{ $user->email }}</p>
                <p class="mt-2 text-sm text-[#68746c]">Akun pengguna tersimpan di database.</p>
                <a href="{{ route('home') }}" class="mt-6 inline-block rounded-full bg-[#26342d] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#3b4b42]">Kembali ke beranda</a>
            </div>
        </div>
    </section>
@endsection