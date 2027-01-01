@extends('layouts.admin')

@section('title', 'Sambutan & Visi-Misi — Admin PMB')
@section('page-title', 'Sambutan & Visi-Misi')

@section('content')
<div class="max-w-4xl p-5 sm:p-6 lg:p-8 rounded-lg bg-light-surface-container-lowest border border-light-outline-variant shadow-sm">
    <form method="POST" action="{{ route('admin.settings.update') }}" class="flex flex-col gap-8">
        @csrf
        @method('PUT')

        <!-- Identitas & Kontak Kampus -->
        <section class="flex flex-col gap-5">
            <div class="pb-3 border-b border-light-outline-variant">
                <h2 class="font-headline text-title-lg text-light-on-surface">Identitas &amp; Kontak Kampus</h2>
                <p class="font-body text-body-sm text-light-on-surface-variant">Tampil di header, hero, dan footer portal publik.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <x-input name="campus_name" label="Nama Kampus" :value="$settings['campus_name'] ?? ''" :required="true" />
                <x-input name="academic_year" label="Tahun Akademik" :value="$settings['academic_year'] ?? ''" placeholder="2026/2027" :required="true" />
                <div class="md:col-span-2">
                    <x-input name="campus_address" label="Alamat Kampus" :value="$settings['campus_address'] ?? ''" :required="true" />
                </div>
                <x-input name="contact_email" label="Email Kontak PMB" type="email" :value="$settings['contact_email'] ?? ''" :required="true" />
                <x-input name="contact_phone" label="Telepon PMB" :value="$settings['contact_phone'] ?? ''" :required="true" />
                <div class="md:col-span-2">
                    <x-input name="contact_hours" label="Jam Layanan" :value="$settings['contact_hours'] ?? ''" :required="true" />
                </div>
                <div class="md:col-span-2">
                    <x-input name="hero_title" label="Judul Utama Hero" :value="$settings['hero_title'] ?? ''" :required="true" />
                </div>
                <div class="md:col-span-2">
                    <x-textarea name="hero_subtitle" label="Deskripsi Singkat Hero" rows="3" :value="$settings['hero_subtitle'] ?? ''" :required="true" />
                </div>
            </div>
        </section>

        <!-- Sambutan Pimpinan -->
        <section class="flex flex-col gap-5">
            <div class="pb-3 border-b border-light-outline-variant">
                <h2 class="font-headline text-title-lg text-light-on-surface">Sambutan Pimpinan</h2>
                <p class="font-body text-body-sm text-light-on-surface-variant">Pisahkan paragraf dengan satu baris kosong.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <x-input name="rector_name" label="Nama Pimpinan / Rektor" :value="$settings['rector_name'] ?? ''" :required="true" />
                <x-input name="rector_title" label="Jabatan" :value="$settings['rector_title'] ?? ''" :required="true" />
                <div class="md:col-span-2">
                    <x-input name="greeting_title" label="Judul Sambutan" :value="$settings['greeting_title'] ?? ''" :required="true" />
                </div>
                <div class="md:col-span-2">
                    <x-textarea name="greeting_body" label="Isi Sambutan" rows="6" :value="$settings['greeting_body'] ?? ''" :required="true" />
                </div>
            </div>
        </section>

        <!-- Visi & Misi -->
        <section class="flex flex-col gap-5">
            <div class="pb-3 border-b border-light-outline-variant">
                <h2 class="font-headline text-title-lg text-light-on-surface">Visi &amp; Misi</h2>
                <p class="font-body text-body-sm text-light-on-surface-variant">Setiap baris baru pada kolom Misi akan tampil sebagai satu butir misi.</p>
            </div>

            <x-textarea name="vision" label="Visi" rows="3" :value="$settings['vision'] ?? ''" :required="true" />
            <x-textarea name="mission" label="Misi (satu poin per baris)" rows="6" :value="$settings['mission'] ?? ''" :required="true" />
        </section>

        <div class="flex flex-col sm:flex-row sm:items-center justify-end gap-3 pt-4 border-t border-light-outline-variant">
            <x-button type="submit" variant="primary" class="w-full sm:w-auto">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">save</span>
                <span>Simpan Pengaturan</span>
            </x-button>
        </div>
    </form>
</div>
@endsection
