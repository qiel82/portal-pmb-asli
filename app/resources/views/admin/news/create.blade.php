@extends('layouts.admin')

@section('title', 'Tambah Berita — Admin PMB')
@section('page-title', 'Tambah Berita')
@section('back-url', route('admin.news.index'))

@section('content')
<div class="max-w-3xl p-5 sm:p-6 lg:p-8 rounded-lg bg-light-surface-container-lowest border border-light-outline-variant shadow-sm">
    <form method="POST" action="{{ route('admin.news.store') }}" class="flex flex-col gap-6">
        @csrf
        <div class="flex flex-col gap-1 pb-4 border-b border-light-outline-variant">
            <h2 class="font-headline text-title-lg lg:text-headline-md text-light-on-surface">Berita Baru</h2>
        </div>

        @include('admin.news._form')

        <div class="flex flex-col-reverse sm:flex-row sm:items-center justify-end gap-3 pt-4 border-t border-light-outline-variant">
            <x-button variant="outline-neutral" :href="route('admin.news.index')" class="w-full sm:w-auto">Batal</x-button>
            <x-button type="submit" variant="primary" class="w-full sm:w-auto">Simpan Berita</x-button>
        </div>
    </form>
</div>
@endsection
