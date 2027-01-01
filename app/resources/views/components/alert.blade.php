@props([
    'variant' => 'success',
])

@php
    $styles = [
        'success' => 'bg-success-container text-on-success-container border border-success/25',
        'error' => 'bg-light-error-container text-light-on-error-container border border-light-error/25',
        'info' => 'bg-biru-muda-tint text-biru-tua border border-biru-tua/20',
        'warning' => 'bg-kuning-tint text-light-on-secondary-container border border-kuning-aksen',
    ];

    $icons = [
        'success' => 'check_circle',
        'error' => 'error',
        'info' => 'info',
        'warning' => 'warning',
    ];
@endphp

<div role="alert" {{ $attributes->merge(['class' => 'p-4 rounded-md flex items-start gap-2.5 font-label text-label-md ' . ($styles[$variant] ?? $styles['info'])]) }}>
    <span class="material-symbols-outlined text-title-lg shrink-0 mt-0.5" aria-hidden="true">{{ $icons[$variant] ?? 'info' }}</span>
    <div class="min-w-0 flex-1">{{ $slot }}</div>
</div>
