@extends('layouts.app')

@section('title', $role === 'admin' ? 'Masuk Admin' : 'Masuk User')

@section('content')
    <section class="mx-auto grid max-w-6xl gap-10 px-5 py-12 sm:px-8 sm:py-16 lg:grid-cols-[0.9fr_1.1fr] lg:items-center">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#bd5d3d]">{{ $role === 'admin' ? 'Area pengelola' : 'Selamat datang kembali' }}</p>
            <h1 class="mt-4 font-serif text-4xl leading-tight sm:text-5xl">{{ $role === 'admin' ? 'Masuk ke panel admin.' : 'Masuk dan lanjutkan menata ruang.' }}</h1>
            <p class="mt-5 max-w-md leading-7 text-[#68746c]">{{ $role === 'admin' ? 'Gunakan akun admin yang terdaftar untuk mengelola toko.' : 'Masuk untuk melanjutkan ke dashboard Ruang Kayu.' }}</p>
        </div>
        <form action="{{ route($role.'.login.submit') }}" method="POST" class="mx-auto w-full max-w-lg border border-[#26342d]/10 bg-white p-6 sm:p-9">
            @csrf
            <h2 class="font-serif text-2xl">{{ $role === 'admin' ? 'Masuk sebagai admin' : 'Masuk ke akun' }}</h2>
            <p class="mt-2 text-sm text-[#68746c]">Gunakan email dan kata sandi akunmu.</p>
            @if ($errors->any())
                <p class="mt-5 rounded-sm border border-[#bd5d3d]/30 bg-[#fcf0ec] px-4 py-3 text-sm text-[#9b432c]" role="alert">{{ $errors->first() }}</p>
            @endif
            <label for="email" class="mt-7 block text-sm font-semibold">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required class="mt-2 w-full rounded-sm border border-[#26342d]/20 bg-[#fbfbf8] px-4 py-3 outline-none transition focus:border-[#bd5d3d] focus:ring-2 focus:ring-[#bd5d3d]/15">
            <label for="password" class="mt-5 block text-sm font-semibold">Kata sandi</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required class="mt-2 w-full rounded-sm border border-[#26342d]/20 bg-[#fbfbf8] px-4 py-3 outline-none transition focus:border-[#bd5d3d] focus:ring-2 focus:ring-[#bd5d3d]/15">
            <button type="submit" class="mt-7 w-full rounded-full bg-[#bd5d3d] px-5 py-3 font-semibold text-white transition hover:bg-[#a74d31]">Masuk</button>
            @if ($role === 'admin')
                <p class="mt-5 text-center text-sm text-[#68746c]">Login pengguna? <a href="{{ route('user.login') }}" class="font-semibold text-[#a74d31] underline underline-offset-4">Masuk sebagai user</a></p>
            @else
                <p class="mt-5 text-center text-sm text-[#68746c]">Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-[#a74d31] underline underline-offset-4">Daftar</a></p>
                <p class="mt-3 text-center text-sm text-[#68746c]">Pengelola toko? <a href="{{ route('admin.login') }}" class="font-semibold text-[#a74d31] underline underline-offset-4">Masuk admin</a></p>
            @endif
        </form>
    </section>
@endsection