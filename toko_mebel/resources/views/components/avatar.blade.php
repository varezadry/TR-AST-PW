@props(['user', 'size' => 'size-9'])
@php
    $imageUrl = $user->avatarImageUrl();
    [$background, $foreground] = $user->avatarColors();
@endphp
@if ($imageUrl)
    <img src="{{ $imageUrl }}" alt="Foto profil {{ $user->name }}" loading="lazy" {{ $attributes->merge(['class' => "$size shrink-0 rounded-full object-cover"]) }}>
@else
    <svg viewBox="0 0 40 40" role="img" aria-label="Avatar {{ $user->name }}" {{ $attributes->merge(['class' => "$size shrink-0 rounded-full"]) }}>
        <rect width="40" height="40" fill="{{ $background }}"/>
        <text x="20" y="20" text-anchor="middle" dominant-baseline="central" fill="{{ $foreground }}" font-family="DM Sans, system-ui, sans-serif" font-size="16" font-weight="700">{{ $user->initials() }}</text>
    </svg>
@endif
