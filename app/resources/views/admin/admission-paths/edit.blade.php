@extends('layouts.admin')

@section('title', 'Ubah Jalur Seleksi — Admin PMB')
@section('page-title', 'Ubah Jalur Seleksi')
@section('back-url', route('admin.admission-paths.index'))

@section('content')
<div class="max-w-4xl flex flex-col gap-5">
    <a href="{{ route('admin.admission-paths.index') }}" class="lg:hidden inline-flex items-center gap-1.5 font-label text-label-md text-biru-tua">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
        <span>Kembali ke Daftar Jalur</span>
    </a>

    <div class="p-5 sm:p-6 lg:p-8 rounded-lg bg-light-surface-container-lowest border border-light-outline-variant shadow-sm">
        <form method="POST" action="{{ route('admin.admission-paths.update', $admissionPath) }}" class="flex flex-col gap-6">
            @csrf
            @method('PUT')

            <div class="flex flex-col gap-1 pb-4 border-b border-light-outline-variant">
                <h2 class="font-headline text-title-lg lg:text-headline-md text-light-on-surface">Edit Jalur Seleksi</h2>
                <p class="font-body text-body-sm text-light-on-surface-variant">Perubahan yang disimpan akan langsung diperbarui pada halaman beranda dan detail jalur.</p>
            </div>

            @include('admin.admission-paths._form', ['admissionPath' => $admissionPath])

            <div class="flex flex-col-reverse sm:flex-row sm:items-center justify-end gap-3 pt-4 border-t border-light-outline-variant">
                <x-button variant="outline-neutral" :href="route('admin.admission-paths.index')" class="w-full sm:w-auto">Batal</x-button>
                <x-button type="submit" variant="primary" class="w-full sm:w-auto">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">save</span>
                    <span>Simpan Perubahan</span>
                </x-button>
            </div>
        </form>
    </div>
</div>
@endsection
