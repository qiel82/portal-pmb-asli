@extends('layouts.admin')

@section('title', 'Kelola Pengumuman — Admin PMB')
@section('page-title', 'Kelola Pengumuman')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div class="flex flex-col gap-1">
        <h2 class="font-headline text-headline-md text-light-on-surface">Daftar Pengumuman Resmi</h2>
        <p class="font-body text-body-sm lg:text-body-md text-light-on-surface-variant">Pengumuman yang sudah diterbitkan langsung tampil di beranda portal PMB.</p>
    </div>

    <x-button variant="primary" :href="route('admin.announcements.create')" class="w-full sm:w-auto shrink-0">
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">add</span>
        <span>Tambah Pengumuman</span>
    </x-button>
</div>

@if ($announcements->isEmpty())
    <div class="p-10 rounded-lg bg-light-surface-container-lowest border border-light-outline-variant text-center">
        <p class="font-body text-body-md text-light-on-surface-variant">Belum ada pengumuman.</p>
    </div>
@else
    <!-- KARTU MOBILE -->
    <div class="md:hidden flex flex-col gap-4">
        @foreach ($announcements as $item)
            <article class="p-5 rounded-lg bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-3">
                <div class="flex items-start justify-between gap-2">
                    <h3 class="font-headline text-title-md text-light-on-surface">{{ $item->title }}</h3>
                    <x-badge :variant="$item->published_at ? 'success' : 'neutral'">{{ $item->published_at ? 'Aktif' : 'Draf' }}</x-badge>
                </div>
                <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">
                    {{ $item->published_at?->translatedFormat('d M Y') ?? 'Belum dijadwalkan' }}
                </span>
                <div class="grid grid-cols-2 gap-2.5 pt-2 border-t border-light-outline-variant">
                    <x-button variant="outline" size="sm" :href="route('admin.announcements.edit', $item)" class="w-full py-2">Ubah</x-button>
                    <x-confirm-delete :action="route('admin.announcements.destroy', $item)" :message="'Hapus pengumuman ini?'" :full-width="true" />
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
                        <th class="px-6 py-3.5">Judul Pengumuman</th>
                        <th class="px-6 py-3.5 whitespace-nowrap">Tanggal Terbit</th>
                        <th class="px-6 py-3.5 whitespace-nowrap">Status</th>
                        <th class="px-6 py-3.5 text-right whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant font-body text-body-md">
                    @foreach ($announcements as $item)
                        <tr class="hover:bg-light-surface-container-low/40">
                            <td class="px-6 py-4">
                                <div class="flex flex-col">
                                    <span class="font-headline text-title-md text-light-on-surface">{{ $item->title }}</span>
                                    <span class="font-body text-body-sm text-light-on-surface-variant">{{ \Illuminate\Support\Str::limit(preg_replace('/\s+/', ' ', $item->content), 85) }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 tabular-nums text-light-on-surface-variant whitespace-nowrap">{{ $item->published_at?->translatedFormat('d M Y') ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <x-badge :variant="$item->published_at ? 'success' : 'neutral'">{{ $item->published_at ? 'Aktif' : 'Draf' }}</x-badge>
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <x-button variant="outline" size="sm" :href="route('admin.announcements.edit', $item)">Ubah</x-button>
                                    <x-confirm-delete :action="route('admin.announcements.destroy', $item)" :message="'Hapus pengumuman ' . $item->title . '?'" />
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection
