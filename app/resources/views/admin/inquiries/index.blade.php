@extends('layouts.admin')

@section('title', 'Data Minat Pendaftar — Admin PMB')
@section('page-title', 'Data Minat Pendaftar')

@section('content')
@php
    $tabs = [
        ['key' => 'semua', 'label' => 'Semua', 'dot' => null],
        ['key' => 'baru', 'label' => 'Baru', 'dot' => 'bg-light-secondary'],
        ['key' => 'dihubungi', 'label' => 'Dihubungi', 'dot' => 'bg-biru-tua'],
        ['key' => 'selesai', 'label' => 'Selesai', 'dot' => 'bg-success'],
    ];
@endphp

<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
    <div class="flex flex-col gap-1">
        <h2 class="font-headline text-headline-md text-light-on-surface">Daftar Calon Mahasiswa Berminat</h2>
        <p class="font-body text-body-sm lg:text-body-md text-light-on-surface-variant">Pantau, lihat detail, perbarui status tindak lanjut, atau hapus data peminat.</p>
    </div>

    <div class="flex flex-wrap items-center gap-2" role="tablist" aria-label="Filter status peminat">
        @foreach ($tabs as $tab)
            @php $isActive = $statusFilter === $tab['key']; @endphp
            <a
                href="{{ route('admin.inquiries.index', $tab['key'] === 'semua' ? [] : ['status' => $tab['key']]) }}"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full font-label text-label-sm lg:text-label-md transition-colors whitespace-nowrap {{ $isActive ? 'bg-biru-tua text-on-biru-tua' : 'bg-light-surface-container-low text-light-on-surface-variant hover:bg-biru-muda-tint hover:text-biru-tua' }}"
            >
                @if ($tab['dot'])
                    <span class="w-2 h-2 rounded-full {{ $isActive ? 'bg-kuning-aksen' : $tab['dot'] }}" aria-hidden="true"></span>
                @endif
                <span>{{ $tab['label'] }}</span>
            </a>
        @endforeach
    </div>
</div>

@if ($inquiries->isEmpty())
    <div class="p-10 rounded-lg bg-light-surface-container-lowest border border-light-outline-variant text-center">
        <p class="font-body text-body-md text-light-on-surface-variant">Tidak ada data minat pendaftar untuk filter ini.</p>
    </div>
@else
    <!-- KARTU MOBILE -->
    <div class="md:hidden flex flex-col gap-4">
        @foreach ($inquiries as $inquiry)
            @php $badge = $inquiry->statusBadge(); @endphp
            <article class="p-4 rounded-lg bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-3">
                <div class="flex items-start justify-between gap-2">
                    <div class="flex flex-col min-w-0">
                        <h3 class="font-headline text-title-md text-light-on-surface">{{ $inquiry->name }}</h3>
                        <span class="font-body text-body-sm text-light-on-surface-variant">{{ $inquiry->school_origin }}</span>
                    </div>
                    <x-badge :variant="$badge['variant']" :dot="true">{{ $badge['label'] }}</x-badge>
                </div>

                <div class="p-3 rounded-md bg-light-surface-container-low flex flex-col gap-1 font-body text-body-sm">
                    <span class="text-light-on-surface font-medium">{{ $inquiry->studyProgram?->name }} ({{ $inquiry->studyProgram?->degree }}) &middot; {{ $inquiry->admissionPath?->name }}</span>
                    <span class="text-light-on-surface-variant break-all tabular-nums">{{ $inquiry->email }} &middot; {{ $inquiry->phone }}</span>
                </div>

                <form method="POST" action="{{ route('admin.inquiries.status', $inquiry) }}" class="flex items-center gap-2">
                    @csrf
                    @method('PATCH')
                    <select
                        name="status"
                        onchange="this.form.submit()"
                        aria-label="Status {{ $inquiry->name }}"
                        class="flex-1 rounded-md border border-light-outline-variant px-3 py-2 text-label-md bg-light-surface-container-lowest focus:border-biru-tua focus:ring-biru-tua"
                    >
                        <option value="baru" @selected($inquiry->status === 'baru')>Baru</option>
                        <option value="dihubungi" @selected($inquiry->status === 'dihubungi')>Dihubungi</option>
                        <option value="selesai" @selected($inquiry->status === 'selesai')>Selesai</option>
                    </select>
                </form>

                <div class="grid grid-cols-2 gap-2.5">
                    <x-button variant="outline" size="sm" :href="route('admin.inquiries.show', $inquiry)" class="w-full py-2">Detail</x-button>
                    <x-confirm-delete
                        :action="route('admin.inquiries.destroy', $inquiry)"
                        :message="'Hapus data minat dari ' . $inquiry->name . '?'"
                        :full-width="true"
                    />
                </div>
            </article>
        @endforeach
    </div>

    <!-- TABEL DESKTOP -->
    <div class="hidden md:block rounded-lg bg-light-surface-container-lowest border border-light-outline-variant shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-light-surface-container-low border-b border-light-outline-variant font-label text-label-sm text-light-on-surface-variant">
                        <th class="px-6 py-3.5">Nama &amp; Kontak</th>
                        <th class="px-6 py-3.5">Asal Sekolah</th>
                        <th class="px-6 py-3.5">Program Studi</th>
                        <th class="px-6 py-3.5">Jalur Seleksi</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right whitespace-nowrap">Ubah Status &amp; Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant font-body text-body-md">
                    @foreach ($inquiries as $inquiry)
                        @php $badge = $inquiry->statusBadge(); @endphp
                        <tr class="hover:bg-light-surface-container-low/40">
                            <td class="px-6 py-4">
                                <div class="flex flex-col">
                                    <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="font-headline text-title-md text-light-on-surface hover:text-biru-tua hover:underline">{{ $inquiry->name }}</a>
                                    <span class="font-body text-body-sm text-light-on-surface-variant tabular-nums">{{ $inquiry->email }} &middot; {{ $inquiry->phone }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-light-on-surface-variant">{{ $inquiry->school_origin }}</td>
                            <td class="px-6 py-4 text-light-on-surface">{{ $inquiry->studyProgram?->name }} ({{ $inquiry->studyProgram?->degree }})</td>
                            <td class="px-6 py-4 text-light-on-surface-variant">{{ $inquiry->admissionPath?->name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <x-badge :variant="$badge['variant']" :dot="true">{{ $badge['label'] }}</x-badge>
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <form method="POST" action="{{ route('admin.inquiries.status', $inquiry) }}">
                                        @csrf
                                        @method('PATCH')
                                        <select
                                            name="status"
                                            onchange="this.form.submit()"
                                            aria-label="Ubah status {{ $inquiry->name }}"
                                            class="rounded-md border border-light-outline-variant px-2.5 py-1.5 bg-light-surface-container-lowest text-label-md text-light-on-surface focus:border-biru-tua focus:ring-biru-tua"
                                        >
                                            <option value="baru" @selected($inquiry->status === 'baru')>Baru</option>
                                            <option value="dihubungi" @selected($inquiry->status === 'dihubungi')>Dihubungi</option>
                                            <option value="selesai" @selected($inquiry->status === 'selesai')>Selesai</option>
                                        </select>
                                    </form>
                                    <x-button variant="outline" size="sm" :href="route('admin.inquiries.show', $inquiry)">Detail</x-button>
                                    <x-confirm-delete
                                        :action="route('admin.inquiries.destroy', $inquiry)"
                                        :message="'Hapus data minat dari ' . $inquiry->name . '?'"
                                    />
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @if ($inquiries->hasPages())
        <div class="pt-2">
            {{ $inquiries->links() }}
        </div>
    @endif
@endif
@endsection
