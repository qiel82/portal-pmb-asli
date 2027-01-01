@props([
    'variant' => 'primary',
    'size' => 'md',
    'href' => null,
    'type' => 'button',
])

@php
    $base = 'inline-flex items-center justify-center gap-2 font-label rounded-md transition-colors duration-150 ease-out focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-biru-tua focus-visible:ring-offset-2 disabled:opacity-60 disabled:cursor-not-allowed whitespace-nowrap';

    $variants = [
        'primary' => 'bg-kuning-aksen text-on-kuning-aksen hover:bg-light-secondary-container shadow-sm',
        'secondary' => 'bg-biru-tua text-on-biru-tua hover:bg-light-primary',
        'outline' => 'border border-light-outline-variant bg-light-surface-container-lowest text-biru-tua hover:bg-biru-muda-tint',
        'outline-neutral' => 'border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface hover:bg-light-surface-container-low',
        'outline-light' => 'border border-light-on-primary-container/40 text-on-biru-tua hover:bg-light-primary',
        'danger' => 'border border-light-outline-variant bg-light-surface-container-lowest text-light-error hover:bg-light-error-container',
    ];

    $sizes = [
        'sm' => 'px-3 py-1.5 text-label-md',
        'md' => 'px-5 py-2.5 text-label-lg',
        'lg' => 'px-7 py-3.5 text-label-lg',
    ];

    $classes = $base . ' ' . ($variants[$variant] ?? $variants['primary']) . ' ' . ($sizes[$size] ?? $sizes['md']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
