@extends('layouts.admin')

@section('title', 'Kelola Jalur Seleksi — Admin PMB')
@section('page-title', 'Kelola Jalur Seleksi')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div class="flex flex-col gap-1">
        <h2 class="font-headline text-headline-md text-light-on-surface">Daftar Jalur Seleksi Masuk</h2>
        <p class="font-body text-body-sm lg:text-body-md text-light-on-surface-variant">Atur kuota, jadwal buka-tutup, dan status aktif setiap jalur seleksi pada portal PMB.</p>
    </div>

    <x-button variant="primary" :href="route('admin.admission-paths.create')" class="w-full sm:w-auto shrink-0">
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">add</span>
        <span>Tambah Jalur</span>
    </x-button>
</div>

@if ($admissionPaths->isEmpty())
    <div class="p-10 rounded-lg bg-light-surface-container-lowest border border-light-outline-variant text-center flex flex-col items-center gap-3">
        <p class="font-body text-body-md text-light-on-surface-variant">Belum ada jalur seleksi yang ditambahkan.</p>
        <x-button variant="primary" :href="route('admin.admission-paths.create')">Tambah Jalur Pertama</x-button>
    </div>
@else
    <!-- KARTU MOBILE -->
    <div class="md:hidden flex flex-col gap-4">
        @foreach ($admissionPaths as $path)
            @php $badge = $path->statusBadge(); @endphp
            <article class="p-5 rounded-lg bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-4">
                <div class="flex items-start justify-between gap-2">
                    <div class="flex flex-col gap-0.5 min-w-0">
                        <h3 class="font-headline text-title-md text-light-on-surface">{{ $path->name }}</h3>
                        <span class="font-body text-body-sm text-light-on-surface-variant">{{ $path->inquiries_count }} peminat tercatat</span>
                    </div>
                    <x-badge :variant="$badge['variant']">{{ $badge['label'] }}</x-badge>
                </div>

                <div class="grid grid-cols-2 gap-3 p-3 rounded-md bg-light-surface-container-low">
                    <div class="flex flex-col">
                        <span class="font-label text-label-sm text-light-on-surface-variant">Kuota</span>
                        <span class="font-headline text-title-md text-biru-tua tabular-nums whitespace-nowrap">{{ number_format($path->quota, 0, ',', '.') }} Kursi</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-label text-label-sm text-light-on-surface-variant">Buka &ndash; Tutup</span>
                        <span class="font-body text-body-sm text-light-on-surface tabular-nums">{{ $path->open_date->translatedFormat('d M') }} &ndash; {{ $path->close_date->translatedFormat('d M Y') }}</span>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-2.5">
                    <x-button variant="outline" size="sm" :href="route('admin.admission-paths.edit', $path)" class="w-full py-2">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
                        <span>Ubah</span>
                    </x-button>
                    <x-confirm-delete
                        :action="route('admin.admission-paths.destroy', $path)"
                        :message="'Hapus jalur seleksi ' . $path->name . '?'"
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
                        <th class="px-6 py-3.5">Nama Jalur Seleksi</th>
                        <th class="px-6 py-3.5 whitespace-nowrap">Kuota</th>
                        <th class="px-6 py-3.5 whitespace-nowrap">Tanggal Buka</th>
                        <th class="px-6 py-3.5 whitespace-nowrap">Tanggal Tutup</th>
                        <th class="px-6 py-3.5 whitespace-nowrap">Status</th>
                        <th class="px-6 py-3.5 text-right whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant font-body text-body-md">
                    @foreach ($admissionPaths as $path)
                        @php $badge = $path->statusBadge(); @endphp
                        <tr class="hover:bg-light-surface-container-low/40">
                            <td class="px-6 py-4">
                                <div class="flex flex-col">
                                    <span class="font-headline text-title-md text-light-on-surface">{{ $path->name }}</span>
                                    <span class="font-body text-body-sm text-light-on-surface-variant tabular-nums">{{ $path->inquiries_count }} peminat &middot; /jalur/{{ $path->slug }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 tabular-nums font-medium text-biru-tua whitespace-nowrap">{{ number_format($path->quota, 0, ',', '.') }} Kursi</td>
                            <td class="px-6 py-4 tabular-nums text-light-on-surface-variant whitespace-nowrap">{{ $path->open_date->translatedFormat('d M Y') }}</td>
                            <td class="px-6 py-4 tabular-nums text-light-on-surface-variant whitespace-nowrap">{{ $path->close_date->translatedFormat('d M Y') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <x-badge :variant="$badge['variant']">{{ $badge['label'] }}</x-badge>
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <x-button variant="outline" size="sm" :href="route('admin.admission-paths.edit', $path)">
                                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
                                        <span>Ubah</span>
                                    </x-button>
                                    <x-confirm-delete
                                        :action="route('admin.admission-paths.destroy', $path)"
                                        :message="'Hapus jalur seleksi ' . $path->name . '?'"
                                    />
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
