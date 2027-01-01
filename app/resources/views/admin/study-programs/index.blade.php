@extends('layouts.admin')

@section('title', 'Kelola Program Studi — Admin PMB')
@section('page-title', 'Kelola Program Studi')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div class="flex flex-col gap-1">
        <h2 class="font-headline text-headline-md text-light-on-surface">Daftar Program Studi</h2>
        <p class="font-body text-body-sm lg:text-body-md text-light-on-surface-variant">Kelola program studi yang tampil di beranda dan pilihan formulir minat.</p>
    </div>

    <x-button variant="primary" :href="route('admin.study-programs.create')" class="w-full sm:w-auto shrink-0">
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">add</span>
        <span>Tambah Program Studi</span>
    </x-button>
</div>

@if ($studyPrograms->isEmpty())
    <div class="p-10 rounded-lg bg-light-surface-container-lowest border border-light-outline-variant text-center">
        <p class="font-body text-body-md text-light-on-surface-variant">Belum ada program studi.</p>
    </div>
@else
    <!-- KARTU MOBILE -->
    <div class="md:hidden flex flex-col gap-4">
        @foreach ($studyPrograms as $program)
            <article class="p-5 rounded-lg bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-3">
                <div class="flex items-start justify-between gap-2">
                    <h3 class="font-headline text-title-md text-light-on-surface">{{ $program->name }}</h3>
                    <x-badge variant="brand">{{ $program->degree }}</x-badge>
                </div>
                <p class="font-body text-body-sm text-light-on-surface-variant">{{ $program->description }}</p>
                <div class="grid grid-cols-2 gap-2.5 pt-2 border-t border-light-outline-variant">
                    <x-button variant="outline" size="sm" :href="route('admin.study-programs.edit', $program)" class="w-full py-2">Ubah</x-button>
                    <x-confirm-delete :action="route('admin.study-programs.destroy', $program)" :message="'Hapus program studi ' . $program->name . '?'" :full-width="true" />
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
                        <th class="px-6 py-3.5">Nama Program Studi</th>
                        <th class="px-6 py-3.5 whitespace-nowrap">Jenjang</th>
                        <th class="px-6 py-3.5">Deskripsi</th>
                        <th class="px-6 py-3.5 whitespace-nowrap">Peminat</th>
                        <th class="px-6 py-3.5 text-right whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant font-body text-body-md">
                    @foreach ($studyPrograms as $program)
                        <tr class="hover:bg-light-surface-container-low/40">
                            <td class="px-6 py-4 font-headline text-title-md text-light-on-surface">{{ $program->name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap"><x-badge variant="brand">{{ $program->degree }}</x-badge></td>
                            <td class="px-6 py-4 text-body-sm text-light-on-surface-variant max-w-md">{{ \Illuminate\Support\Str::limit($program->description, 95) }}</td>
                            <td class="px-6 py-4 tabular-nums text-light-on-surface-variant whitespace-nowrap">{{ $program->inquiries_count }}</td>
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <x-button variant="outline" size="sm" :href="route('admin.study-programs.edit', $program)">Ubah</x-button>
                                    <x-confirm-delete :action="route('admin.study-programs.destroy', $program)" :message="'Hapus program studi ' . $program->name . '?'" />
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
