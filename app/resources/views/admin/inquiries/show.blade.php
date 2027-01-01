@extends('layouts.admin')

@section('title', 'Detail Data Minat — Admin PMB')
@section('page-title', 'Detail Data Minat')
@section('back-url', route('admin.inquiries.index'))

@section('content')
@php $badge = $inquiry->statusBadge(); @endphp

<div class="max-w-4xl flex flex-col gap-5">
    <a href="{{ route('admin.inquiries.index') }}" class="lg:hidden inline-flex items-center gap-1.5 font-label text-label-md text-biru-tua">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
        <span>Kembali ke Data Minat</span>
    </a>

    <div class="p-5 sm:p-6 lg:p-8 rounded-lg bg-light-surface-container-lowest border border-light-outline-variant shadow-sm flex flex-col gap-6">
        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 pb-5 border-b border-light-outline-variant">
            <div class="flex flex-col gap-1">
                <h2 class="font-headline text-headline-md text-light-on-surface">{{ $inquiry->name }}</h2>
                <p class="font-body text-body-sm text-light-on-surface-variant tabular-nums">
                    Masuk pada {{ $inquiry->created_at?->translatedFormat('d F Y, H:i') }} WIB
                </p>
            </div>
            <x-badge :variant="$badge['variant']" :dot="true">{{ $badge['label'] }}</x-badge>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="p-4 rounded-md bg-light-surface-container-low flex flex-col gap-1">
                <span class="font-label text-label-sm text-light-on-surface-variant">Alamat Email</span>
                <span class="font-body text-body-md text-light-on-surface break-all">{{ $inquiry->email }}</span>
            </div>
            <div class="p-4 rounded-md bg-light-surface-container-low flex flex-col gap-1">
                <span class="font-label text-label-sm text-light-on-surface-variant">Nomor HP / WhatsApp</span>
                <span class="font-body text-body-md text-light-on-surface tabular-nums">{{ $inquiry->phone }}</span>
            </div>
            <div class="p-4 rounded-md bg-light-surface-container-low flex flex-col gap-1">
                <span class="font-label text-label-sm text-light-on-surface-variant">Asal Sekolah</span>
                <span class="font-body text-body-md text-light-on-surface">{{ $inquiry->school_origin }}</span>
            </div>
            <div class="p-4 rounded-md bg-light-surface-container-low flex flex-col gap-1">
                <span class="font-label text-label-sm text-light-on-surface-variant">Program Studi Diminati</span>
                <span class="font-body text-body-md text-light-on-surface">{{ $inquiry->studyProgram?->name }} ({{ $inquiry->studyProgram?->degree }})</span>
            </div>
            <div class="p-4 rounded-md bg-light-surface-container-low md:col-span-2 flex flex-col gap-1">
                <span class="font-label text-label-sm text-light-on-surface-variant">Jalur Seleksi Pilihan</span>
                <span class="font-headline text-title-md text-biru-tua">{{ $inquiry->admissionPath?->name }}</span>
            </div>
        </div>

        <div class="flex flex-col gap-2">
            <span class="font-label text-label-md text-light-on-surface">Pesan atau Pertanyaan</span>
            <div class="p-4 rounded-md bg-light-surface-container-low border border-light-outline-variant">
                @if ($inquiry->message)
                    <p class="font-body text-body-md text-light-on-surface whitespace-pre-line">{{ $inquiry->message }}</p>
                @else
                    <p class="font-body text-body-md text-light-on-surface-variant italic">Tidak ada pesan tambahan.</p>
                @endif
            </div>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-5 border-t border-light-outline-variant">
            <form method="POST" action="{{ route('admin.inquiries.status', $inquiry) }}" class="flex flex-col sm:flex-row sm:items-center gap-3 w-full sm:w-auto">
                @csrf
                @method('PATCH')
                <label for="detail-status" class="font-label text-label-md text-light-on-surface whitespace-nowrap">Ubah Status:</label>
                <select
                    id="detail-status"
                    name="status"
                    class="rounded-md border border-light-outline-variant px-3.5 py-2 bg-light-surface-container-lowest text-body-md text-light-on-surface focus:border-biru-tua focus:ring-biru-tua"
                >
                    <option value="baru" @selected($inquiry->status === 'baru')>Baru</option>
                    <option value="dihubungi" @selected($inquiry->status === 'dihubungi')>Dihubungi</option>
                    <option value="selesai" @selected($inquiry->status === 'selesai')>Selesai</option>
                </select>
                <x-button type="submit" variant="primary" size="sm" class="py-2">Simpan Status</x-button>
            </form>

            <x-confirm-delete
                :action="route('admin.inquiries.destroy', $inquiry)"
                :message="'Hapus data minat dari ' . $inquiry->name . '?'"
            />
        </div>
    </div>
</div>
@endsection
