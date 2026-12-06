@extends('layouts.app')

@section('title', 'Profil')

@section('content')
    <section class="mx-auto max-w-3xl px-5 py-12 sm:px-8 sm:py-16">
        <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#bd5d3d]">Akunmu</p>
        <h1 class="mt-3 font-serif text-4xl">Profil</h1>

        <div class="mt-8 border border-[#26342d]/10 bg-white p-6 sm:p-9">
            <div class="flex flex-wrap items-center gap-5">
                <x-avatar :user="$user" size="size-24" />
                <div>
                    <p class="font-semibold">{{ $user->name }}</p>
                    <p class="mt-1 break-all text-sm text-[#68746c]">{{ $user->email }}</p>
                    <p class="mt-2 text-xs text-[#68746c]">{{ $user->avatar ? 'Memakai foto unggahanmu.' : 'Memakai avatar otomatis dari inisial namamu.' }}</p>
                </div>
            </div>

            @if ($errors->any())
                <p class="mt-6 rounded-sm border border-[#bd5d3d]/30 bg-[#fcf0ec] px-4 py-3 text-sm text-[#9b432c]" role="alert">{{ $errors->first() }}</p>
            @endif

            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="mt-7">
                @csrf
                @method('PATCH')
                <label for="name" class="block text-sm font-semibold">Nama</label>
                <input id="name" name="name" value="{{ old('name', $user->name) }}" required class="mt-2 w-full rounded-sm border border-[#26342d]/20 bg-[#fbfbf8] px-4 py-3 outline-none focus:border-[#bd5d3d]">

                <label for="avatar" class="mt-5 block text-sm font-semibold">Foto profil <span class="font-normal text-[#68746c]">(opsional)</span></label>
                <input id="avatar" type="file" name="avatar" accept="image/jpeg,image/png,image/webp" class="mt-2 block w-full text-sm text-[#68746c] file:mr-4 file:rounded-full file:border-0 file:bg-[#e9ece4] file:px-4 file:py-2 file:font-semibold file:text-[#26342d]">
                <p class="mt-2 text-xs text-[#68746c]">JPG, PNG, atau WebP, maks. 2 MB. Foto dipotong persegi dari tengah.</p>

                <button type="submit" class="mt-7 rounded-full bg-[#26342d] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#3b4b42]">Simpan perubahan</button>
            </form>

            @if ($user->avatar)
                <form action="{{ route('profile.photo.destroy') }}" method="POST" class="mt-4" onsubmit="return confirm('Hapus foto profil dan kembali ke avatar otomatis?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-sm font-semibold text-[#9b432c] underline underline-offset-4">Hapus foto, pakai avatar otomatis</button>
                </form>
            @endif
        </div>
    </section>
@endsection
