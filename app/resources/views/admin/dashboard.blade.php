@extends('layouts.admin')

@section('title', 'Dashboard Admin — Portal PMB')
@section('page-title', 'Dashboard Ringkasan PMB')

@section('content')
@php
    $academicYear = $siteSettings['academic_year'] ?? '2026/2027';
@endphp

<div class="lg:hidden flex flex-col gap-1">
    <h1 class="font-headline text-headline-md text-light-on-surface">Ringkasan PMB</h1>
    <p class="font-body text-body-sm text-light-on-surface-variant">Tahun Akademik {{ $academicYear }} &middot; {{ auth()->user()?->name }}</p>
</div>

<!-- 3 KARTU METRIK UTAMA -->
<section aria-label="Ringkasan Metrik PMB" class="grid grid-cols-1 md:grid-cols-3 gap-4 lg:gap-6">
    <article class="p-5 lg:p-6 rounded-lg bg-light-surface-container-lowest border border-light-outline-variant shadow-sm flex flex-col gap-3 lg:gap-4">
        <div class="flex items-center justify-between gap-3">
            <span class="font-label text-label-md text-light-on-surface-variant">Jalur Aktif</span>
            <div class="w-10 h-10 rounded-md bg-biru-muda-tint text-biru-tua flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">route</span>
            </div>
        </div>
        <div class="flex items-baseline justify-between gap-2">
            <span class="font-display text-display-md-mobile lg:text-display-md text-biru-tua tabular-nums">{{ number_format($activePathsCount, 0, ',', '.') }}</span>
            <x-badge variant="{{ $activePathsCount > 0 ? 'success' : 'neutral' }}">{{ $activePathsCount > 0 ? 'Berjalan' : 'Kosong' }}</x-badge>
        </div>
        <p class="font-body text-body-sm text-light-on-surface-variant truncate">{{ $activePathNames ?: 'Belum ada jalur aktif' }}</p>
    </article>

    <article class="p-5 lg:p-6 rounded-lg bg-light-surface-container-lowest border border-light-outline-variant shadow-sm flex flex-col gap-3 lg:gap-4">
        <div class="flex items-center justify-between gap-3">
            <span class="font-label text-label-md text-light-on-surface-variant">Total Peminat</span>
            <div class="w-10 h-10 rounded-md bg-biru-muda-tint text-biru-tua flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">groups</span>
            </div>
        </div>
        <div class="flex items-baseline justify-between gap-2">
            <span class="font-display text-display-md-mobile lg:text-display-md text-light-on-surface tabular-nums">{{ number_format($totalInquiriesCount, 0, ',', '.') }}</span>
            <x-badge variant="brand">Tercatat</x-badge>
        </div>
        <p class="font-body text-body-sm text-light-on-surface-variant">Tercatat melalui portal minat daftar</p>
    </article>

    <article class="p-5 lg:p-6 rounded-lg bg-light-surface-container-lowest border border-light-outline-variant shadow-sm flex flex-col gap-3 lg:gap-4">
        <div class="flex items-center justify-between gap-3">
            <span class="font-label text-label-md text-light-on-surface-variant">Peminat Baru</span>
            <div class="w-10 h-10 rounded-md bg-kuning-tint text-light-on-secondary-container flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">person_add</span>
            </div>
        </div>
        <div class="flex items-baseline justify-between gap-2">
            <span class="font-display text-display-md-mobile lg:text-display-md text-light-on-surface tabular-nums">{{ number_format($newInquiriesCount, 0, ',', '.') }}</span>
            <x-badge variant="{{ $newInquiriesCount > 0 ? 'warning' : 'success' }}">{{ $newInquiriesCount > 0 ? 'Perlu Dihubungi' : 'Terkendali' }}</x-badge>
        </div>
        <p class="font-body text-body-sm text-light-on-surface-variant">Berstatus baru dan menunggu tindak lanjut</p>
    </article>
</section>

<!-- PEMINAT TERBARU & AKSI CEPAT -->
<section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <div class="lg:col-span-8 rounded-lg bg-light-surface-container-lowest border border-light-outline-variant overflow-hidden">
        <header class="px-5 lg:px-6 py-4 border-b border-light-outline-variant flex items-center justify-between gap-4">
            <h2 class="font-headline text-title-lg text-light-on-surface">Peminat Terbaru</h2>
            <a href="{{ route('admin.inquiries.index') }}" class="font-label text-label-md text-biru-tua hover:underline whitespace-nowrap">Lihat Semua</a>
        </header>

        @if ($latestInquiries->isEmpty())
            <div class="p-8 text-center">
                <p class="font-body text-body-md text-light-on-surface-variant">Belum ada data minat pendaftar masuk.</p>
            </div>
        @else
            <!-- Tampilan Kartu (Mobile) -->
            <div class="md:hidden divide-y divide-light-outline-variant">
                @foreach ($latestInquiries as $inquiry)
                    @php $badge = $inquiry->statusBadge(); @endphp
                    <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="p-4 flex flex-col gap-1.5 hover:bg-light-surface-container-low/60">
                        <div class="flex items-start justify-between gap-2">
                            <h3 class="font-headline text-title-md text-light-on-surface">{{ $inquiry->name }}</h3>
                            <x-badge :variant="$badge['variant']">{{ $badge['label'] }}</x-badge>
                        </div>
                        <p class="font-body text-body-sm text-light-on-surface-variant">
                            {{ $inquiry->studyProgram?->name }} ({{ $inquiry->studyProgram?->degree }}) &middot; {{ $inquiry->admissionPath?->name }}
                        </p>
                    </a>
                @endforeach
            </div>

            <!-- Tampilan Tabel (Desktop) -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-light-surface-container-low border-b border-light-outline-variant font-label text-label-sm text-light-on-surface-variant">
                            <th class="px-6 py-3">Nama Calon Mahasiswa</th>
                            <th class="px-6 py-3">Program Studi</th>
                            <th class="px-6 py-3">Jalur Seleksi</th>
                            <th class="px-6 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant font-body text-body-md">
                        @foreach ($latestInquiries as $inquiry)
                            @php $badge = $inquiry->statusBadge(); @endphp
                            <tr class="hover:bg-light-surface-container-low/50">
                                <td class="px-6 py-3.5 font-medium text-light-on-surface">
                                    <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="hover:text-biru-tua hover:underline">
                                        {{ $inquiry->name }}
                                    </a>
                                </td>
                                <td class="px-6 py-3.5 text-light-on-surface-variant">{{ $inquiry->studyProgram?->name }} ({{ $inquiry->studyProgram?->degree }})</td>
                                <td class="px-6 py-3.5 text-light-on-surface-variant">{{ $inquiry->admissionPath?->name }}</td>
                                <td class="px-6 py-3.5">
                                    <x-badge :variant="$badge['variant']">{{ $badge['label'] }}</x-badge>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="lg:col-span-4 rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-5 lg:p-6 flex flex-col gap-4">
        <h2 class="font-headline text-title-lg text-light-on-surface">Aksi Cepat</h2>
        <div class="flex flex-col gap-3">
            <x-button variant="primary" :href="route('admin.admission-paths.create')" class="w-full py-3">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">add_circle</span>
                <span>Tambah Jalur Seleksi</span>
            </x-button>
            <x-button variant="outline" :href="route('admin.admission-paths.index')" class="w-full">
                <span>Kelola Jalur Seleksi</span>
            </x-button>
            <x-button variant="outline" :href="route('admin.inquiries.index')" class="w-full">
                <span>Tindak Lanjut Data Minat</span>
            </x-button>
            <x-button variant="outline-neutral" :href="route('admin.settings.edit')" class="w-full">
                <span>Ubah Sambutan &amp; Visi-Misi</span>
            </x-button>
        </div>
    </div>
</section>
@endsection
