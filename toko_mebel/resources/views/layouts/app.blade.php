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
                <span class="grid size-9 place-items-center rounded-full bg-[#d7e1d3] text-sm">RK</span>
                Ruang Kayu
            </a>
            <div class="flex items-center gap-5 text-sm font-medium">
                <a href="{{ route('about') }}" class="hidden text-[#53635a] transition hover:text-[#bd5d3d] sm:inline">Tentang</a>
                @auth
                    <span class="hidden text-[#53635a] sm:inline">{{ auth()->user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="rounded-full border border-[#26342d]/20 px-4 py-2.5 transition hover:border-[#26342d]">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('user.login') }}" class="text-[#53635a] transition hover:text-[#bd5d3d]">Masuk</a>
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

    <main class="min-h-[65vh]">
        @yield('content')
    </main>

    <footer class="border-t border-[#26342d]/10">
        <div class="mx-auto flex max-w-7xl flex-col gap-2 px-5 py-7 text-sm text-[#68746c] sm:flex-row sm:items-center sm:justify-between sm:px-8">
            <p class="font-semibold text-[#26342d]">Ruang Kayu <span class="font-normal text-[#68746c]">· Furnitur untuk hidup sehari-hari</span></p>
            <p>© {{ date('Y') }} Ruang Kayu</p>
        </div>
    </footer>
</body>
</html>