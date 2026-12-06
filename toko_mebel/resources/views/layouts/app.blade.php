<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f6f5ef">
    <title>@yield('title', 'Ruang Kayu') · Ruang Kayu</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fraunces:opsz,wght@9..144,500;9..144,600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f6f5ef] font-sans text-[#26342d] antialiased">
    <header class="border-b border-[#26342d]/10 bg-[#f6f5ef]">
        <nav class="mx-auto flex max-w-7xl items-center justify-between px-5 py-5 sm:px-8" aria-label="Navigasi utama">
            <a href="{{ route('home') }}" class="flex items-center gap-3 text-lg font-bold tracking-wide text-[#26342d]">
                <span class="size-9 shrink-0 overflow-hidden rounded-full bg-[#d7e1d3]">
                    <img src="{{ asset('images/logo.jpeg') }}" alt="Ruang Kayu" class="size-full rounded-full object-cover">
                </span>
                Ruang Kayu
            </a>
            <div class="flex items-center gap-5 text-sm font-medium">
                <a href="{{ route('products.index') }}" class="hidden text-[#53635a] transition hover:text-[#bd5d3d] sm:inline">Katalog</a>
                <a href="{{ route('about') }}" class="hidden text-[#53635a] transition hover:text-[#bd5d3d] sm:inline">Tentang</a>
                <form action="{{ route('products.index') }}" method="GET" class="hidden md:block">
                    <label class="sr-only" for="nav-search">Cari produk</label>
                    <input id="nav-search" name="q" type="search" value="{{ request('q') }}" placeholder="Cari mebel..." class="w-36 rounded-full border border-[#26342d]/15 bg-white/70 px-4 py-2 text-sm outline-none transition focus:w-48 focus:border-[#bd5d3d]">
                </form>
                @auth
                    <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('profile.show') }}" class="flex items-center gap-2 text-[#53635a] transition hover:text-[#bd5d3d]" title="{{ auth()->user()->role === 'admin' ? 'Kelola Toko' : 'Profil saya' }}">
                        <x-avatar :user="auth()->user()" size="size-8" />
                        <span class="hidden sm:inline">{{ auth()->user()->name }}</span>
                    </a>
                    @if (auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="hidden text-[#53635a] transition hover:text-[#bd5d3d] sm:inline">Kelola Toko</a>
                    @elseif (auth()->user()->role === 'user')
                        <a href="{{ route('user.dashboard') }}" class="hidden text-[#53635a] transition hover:text-[#bd5d3d] sm:inline">Akun Saya</a>
                        <a href="{{ route('cart.index') }}" class="hidden text-[#53635a] transition hover:text-[#bd5d3d] sm:inline">Keranjang</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="rounded-full border border-[#26342d]/20 px-4 py-2.5 transition hover:border-[#26342d]">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-[#53635a] transition hover:text-[#bd5d3d]">Masuk</a>
                    <a href="{{ route('register') }}" class="rounded-full bg-[#bd5d3d] px-4 py-2.5 text-white transition hover:bg-[#a74d31]">Daftar</a>
                @endauth
            </div>
        </nav>
    </header>

    @if (session('status'))
        <div class="mx-auto mt-5 w-[min(100%-2.5rem,80rem)] rounded-md border border-[#9bad94] bg-[#e8eee4] px-4 py-3 text-sm text-[#314c38]" role="status">
            {{ session('status') }}
        </div>
    @endif
    @if (session('error'))
        <div class="mx-auto mt-5 w-[min(100%-2.5rem,80rem)] rounded-md border border-[#bd5d3d]/30 bg-[#fcf0ec] px-4 py-3 text-sm text-[#9b432c]" role="alert">
            {{ session('error') }}
        </div>
    @endif

    <main class="min-h-[65vh]">
        @yield('content')
    </main>

    <footer class="border-t border-[#26342d]/10">
        <div class="mx-auto flex max-w-7xl flex-col gap-2 px-5 py-7 text-sm text-[#68746c] sm:flex-row sm:items-center sm:justify-between sm:px-8">
            <p class="font-semibold text-[#26342d]">Ruang Kayu <span class="font-normal text-[#68746c]">· Furnitur untuk hidup sehari-hari</span></p>
            <p>© {{ date('Y') }} Ruang Kayu</p>
        </div>
    </footer>
    @yield('scripts')
</body>
</html>