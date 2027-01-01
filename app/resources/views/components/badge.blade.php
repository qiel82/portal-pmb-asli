@props([
    'variant' => 'brand',
    'dot' => false,
])

@php
    $styles = [
        'success' => 'bg-success-container text-on-success-container border border-success/20',
        'warning' => 'bg-kuning-tint text-light-on-secondary-container border border-kuning-aksen',
        'brand' => 'bg-biru-muda-tint text-biru-tua border border-biru-tua/20',
        'solid-brand' => 'bg-biru-tua text-on-biru-tua border border-biru-tua',
        'danger' => 'bg-light-error-container text-light-on-error-container border border-light-error/20',
        'neutral' => 'bg-light-surface-container text-light-on-surface-variant border border-light-outline-variant',
    ];

    $dotColors = [
        'success' => 'bg-success',
        'warning' => 'bg-light-secondary',
        'brand' => 'bg-biru-tua',
        'solid-brand' => 'bg-kuning-aksen',
        'danger' => 'bg-light-error',
        'neutral' => 'bg-light-outline',
    ];

    $classes = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-full font-label text-label-sm whitespace-nowrap shrink-0 ' . ($styles[$variant] ?? $styles['brand']);
    $dotClass = 'w-2 h-2 rounded-full shrink-0 ' . ($dotColors[$variant] ?? $dotColors['brand']);
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>
    @if ($dot)
        <span class="{{ $dotClass }}" aria-hidden="true"></span>
    @endif
    {{ $slot }}
</span>
