@extends('layouts.admin')

@section('title', 'Ubah Fasilitas — Admin PMB')
@section('page-title', 'Ubah Fasilitas')
@section('back-url', route('admin.facilities.index'))

@section('content')
<div class="max-w-3xl p-5 sm:p-6 lg:p-8 rounded-lg bg-light-surface-container-lowest border border-light-outline-variant shadow-sm">
    <form method="POST" action="{{ route('admin.facilities.update', $facility) }}" class="flex flex-col gap-6">
        @csrf
        @method('PUT')
        <div class="flex flex-col gap-1 pb-4 border-b border-light-outline-variant">
            <h2 class="font-headline text-title-lg lg:text-headline-md text-light-on-surface">Edit Fasilitas</h2>
        </div>

        @include('admin.facilities._form', ['facility' => $facility])

        <div class="flex flex-col-reverse sm:flex-row sm:items-center justify-end gap-3 pt-4 border-t border-light-outline-variant">
            <x-button variant="outline-neutral" :href="route('admin.facilities.index')" class="w-full sm:w-auto">Batal</x-button>
            <x-button type="submit" variant="primary" class="w-full sm:w-auto">Simpan Perubahan</x-button>
        </div>
    </form>
</div>
@endsection
