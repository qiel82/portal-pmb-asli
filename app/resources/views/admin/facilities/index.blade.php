@extends('layouts.admin')

@section('title', 'Kelola Fasilitas — Admin PMB')
@section('page-title', 'Kelola Fasilitas')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div class="flex flex-col gap-1">
        <h2 class="font-headline text-headline-md text-light-on-surface">Daftar Fasilitas Kampus</h2>
        <p class="font-body text-body-sm lg:text-body-md text-light-on-surface-variant">Fasilitas dengan URL gambar tampil sebagai kartu besar di bagian atas seksi Fasilitas.</p>
    </div>

    <x-button variant="primary" :href="route('admin.facilities.create')" class="w-full sm:w-auto shrink-0">
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">add</span>
        <span>Tambah Fasilitas</span>
    </x-button>
</div>

@if ($facilities->isEmpty())
    <div class="p-10 rounded-lg bg-light-surface-container-lowest border border-light-outline-variant text-center">
        <p class="font-body text-body-md text-light-on-surface-variant">Belum ada data fasilitas.</p>
    </div>
@else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach ($facilities as $facility)
            <article class="rounded-lg bg-light-surface-container-lowest border border-light-outline-variant overflow-hidden flex flex-col">
                @if ($facility->image_url)
                    <img src="{{ $facility->image_url }}" alt="{{ $facility->name }}" class="w-full h-40 object-cover">
                @else
                    <div class="w-full h-24 bg-biru-muda-tint text-biru-tua flex items-center justify-center">
                        <span class="material-symbols-outlined text-display-md" aria-hidden="true">apartment</span>
                    </div>
                @endif
                <div class="p-5 flex flex-col gap-3 flex-1">
                    <div class="flex flex-col gap-1 flex-1">
                        <h3 class="font-headline text-title-md text-light-on-surface">{{ $facility->name }}</h3>
                        <p class="font-body text-body-sm text-light-on-surface-variant">{{ $facility->description }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-2.5 pt-3 border-t border-light-outline-variant">
                        <x-button variant="outline" size="sm" :href="route('admin.facilities.edit', $facility)" class="w-full py-2">Ubah</x-button>
                        <x-confirm-delete :action="route('admin.facilities.destroy', $facility)" :message="'Hapus fasilitas ' . $facility->name . '?'" :full-width="true" />
                    </div>
                </div>
            </article>
        @endforeach
    </div>
@endif
@endsection
