@extends('layouts.public')

@section('title', $admissionPath->name . ' — Portal PMB ' . ($siteSettings['campus_name'] ?? 'Universitas Nusantara'))

@section('content')
@php
    $badge = $admissionPath->statusBadge();
    $academicYear = $siteSettings['academic_year'] ?? '2026/2027';
    $contactPhone = $siteSettings['contact_phone'] ?? '(022) 555-0192';
    $paragraphs = collect(preg_split('/\r?\n\r?\n/', (string) $admissionPath->description))->filter();
    $requirements = $admissionPath->requirementsList();
@endphp

<!-- HEADER DETAIL JALUR -->
<section class="bg-biru-tua text-on-biru-tua py-8 lg:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-5 lg:gap-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('home') }}#jalur-seleksi" class="inline-flex items-center gap-2 font-label text-label-md text-light-on-primary-container hover:text-kuning-aksen transition-colors">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Beranda PMB</span>
            </a>

            <x-badge :variant="$badge['variant']">{{ $badge['label'] }}</x-badge>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-end">
            <div class="lg:col-span-8 flex flex-col gap-3">
                <span class="font-label text-label-md text-kuning-aksen">Detail Jalur Seleksi &middot; Tahun Akademik {{ $academicYear }}</span>
                <h1 class="font-display text-display-md-mobile lg:text-display-lg text-on-biru-tua text-balance">
                    {{ $admissionPath->name }}
                </h1>
                <p class="font-body text-body-md lg:text-body-lg text-light-on-primary-container max-w-prose text-pretty">
                    {{ \Illuminate\Support\Str::limit(trim($paragraphs->first() ?? ''), 180) }}
                </p>
            </div>

            <div class="lg:col-span-4 flex lg:justify-end">
                <x-button variant="primary" size="lg" :href="route('inquiries.create', ['jalur' => $admissionPath->slug])" class="w-full lg:w-auto">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">how_to_reg</span>
                    <span>Daftar Minat</span>
                </x-button>
            </div>
        </div>
    </div>
</section>

<!-- KONTEN UTAMA -->
<section class="py-8 lg:py-20 bg-light-surface">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">

        <!-- RINGKASAN KUOTA & JADWAL (tampil di atas pada mobile, sticky kanan pada desktop) -->
        <aside class="lg:col-span-4 order-first lg:order-last flex flex-col gap-5 lg:gap-6 lg:sticky lg:top-28">
            <div class="p-5 lg:p-6 rounded-lg bg-light-surface-container-lowest border border-light-outline-variant shadow-sm flex flex-col gap-5 lg:gap-6">
                <div class="flex flex-col gap-1">
                    <span class="font-label text-label-md text-biru-tua">Ringkasan Jalur</span>
                    <h2 class="font-headline text-title-lg lg:text-headline-sm text-light-on-surface">Informasi Kuota &amp; Jadwal</h2>
                </div>

                <div class="flex flex-col gap-3">
                    <div class="p-3.5 lg:p-4 rounded-md bg-light-surface-container-low flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5 text-light-on-surface-variant">
                            <span class="material-symbols-outlined text-title-lg text-biru-tua shrink-0" aria-hidden="true">groups</span>
                            <span class="font-label text-label-md">Kuota Daya Tampung</span>
                        </div>
                        <span class="font-headline text-title-md text-biru-tua tabular-nums whitespace-nowrap">{{ number_format($admissionPath->quota, 0, ',', '.') }} Kursi</span>
                    </div>

                    <div class="p-3.5 lg:p-4 rounded-md bg-light-surface-container-low flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5 text-light-on-surface-variant">
                            <span class="material-symbols-outlined text-title-lg text-biru-tua shrink-0" aria-hidden="true">calendar_today</span>
                            <span class="font-label text-label-md">Tanggal Buka</span>
                        </div>
                        <span class="font-headline text-title-md text-light-on-surface tabular-nums whitespace-nowrap">{{ $admissionPath->open_date->translatedFormat('d M Y') }}</span>
                    </div>

                    <div class="p-3.5 lg:p-4 rounded-md bg-kuning-tint border border-kuning-aksen flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5 text-light-on-secondary-container">
                            <span class="material-symbols-outlined text-title-lg shrink-0" aria-hidden="true">event_busy</span>
                            <span class="font-label text-label-md">Tanggal Tutup</span>
                        </div>
                        <span class="font-headline text-title-md text-light-on-secondary-container tabular-nums whitespace-nowrap">{{ $admissionPath->close_date->translatedFormat('d M Y') }}</span>
                    </div>
                </div>

                <div class="flex flex-col gap-3 pt-2 border-t border-light-outline-variant">
                    <x-button variant="primary" size="lg" :href="route('inquiries.create', ['jalur' => $admissionPath->slug])" class="w-full">
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">how_to_reg</span>
                        <span>Daftar Minat</span>
                    </x-button>
                    <x-button variant="outline" :href="route('home') . '#program-studi'" class="w-full">
                        <span>Lihat Program Studi</span>
                    </x-button>
                </div>
            </div>

            <div class="hidden lg:flex p-5 rounded-lg bg-biru-muda-tint border border-light-outline-variant items-start gap-3">
                <span class="material-symbols-outlined text-biru-tua shrink-0 mt-0.5" aria-hidden="true">support_agent</span>
                <div class="flex flex-col gap-1">
                    <h3 class="font-headline text-title-md text-biru-tua">Butuh Bantuan?</h3>
                    <p class="font-body text-body-sm text-light-on-surface-variant">
                        Hubungi Halo PMB di <span class="tabular-nums">{{ $contactPhone }}</span> atau kirim pertanyaan melalui halaman Form Minat.
                    </p>
                </div>
            </div>
        </aside>

        <!-- DESKRIPSI & PERSYARATAN -->
        <div class="lg:col-span-8 flex flex-col gap-6 lg:gap-8">
            <article class="p-5 lg:p-8 rounded-lg bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-md bg-biru-muda-tint text-biru-tua flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">description</span>
                    </div>
                    <h2 class="font-headline text-title-lg lg:text-headline-md text-light-on-surface">Deskripsi Jalur Seleksi</h2>
                </div>

                <div class="flex flex-col gap-4 max-w-prose">
                    @foreach ($paragraphs as $paragraph)
                        <p class="font-body text-body-md lg:text-body-lg text-light-on-surface-variant text-pretty whitespace-pre-line">
                            {{ trim($paragraph) }}
                        </p>
                    @endforeach
                </div>
            </article>

            <article class="p-5 lg:p-8 rounded-lg bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-5">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-md bg-biru-muda-tint text-biru-tua flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">checklist</span>
                    </div>
                    <h2 class="font-headline text-title-lg lg:text-headline-md text-light-on-surface">Persyaratan Pendaftaran</h2>
                </div>

                <ul class="flex flex-col gap-3">
                    @foreach ($requirements as $item)
                        <li class="p-3.5 lg:p-4 rounded-md bg-light-surface-container-low flex items-start gap-3">
                            <span class="material-symbols-outlined text-biru-tua text-title-md lg:text-title-lg shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                            <span class="font-body text-body-sm lg:text-body-md text-light-on-surface">{{ $item }}</span>
                        </li>
                    @endforeach
                </ul>
            </article>

            <div class="lg:hidden">
                <x-button variant="primary" size="lg" :href="route('inquiries.create', ['jalur' => $admissionPath->slug])" class="w-full">
                    <span>Daftar Minat Sekarang</span>
                </x-button>
            </div>
        </div>

    </div>
</section>
@endsection
