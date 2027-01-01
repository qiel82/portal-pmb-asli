@extends('layouts.public')

@section('title', 'Formulir Minat Daftar — Portal PMB ' . ($siteSettings['campus_name'] ?? 'Universitas Nusantara'))

@section('content')
@php
    $campusName = $siteSettings['campus_name'] ?? 'Universitas Nusantara';
    $contactEmail = $siteSettings['contact_email'] ?? 'pmb@nusantara.ac.id';
    $contactPhone = $siteSettings['contact_phone'] ?? '(022) 555-0192';
    $defaultPathId = old('admission_path_id', $selectedPathId);
@endphp

<!-- HEADER FORM MINAT -->
<section class="bg-biru-tua text-on-biru-tua py-8 lg:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-4 lg:gap-5">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 font-label text-label-md text-light-on-primary-container hover:text-kuning-aksen transition-colors self-start">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Beranda PMB</span>
        </a>

        <div class="flex flex-col gap-2.5 lg:gap-3 max-w-2xl">
            <span class="font-label text-label-md text-kuning-aksen">Pendaftaran Minat Calon Mahasiswa</span>
            <h1 class="font-display text-display-md-mobile lg:text-display-lg text-on-biru-tua text-balance">
                Formulir Minat Daftar
            </h1>
            <p class="font-body text-body-md lg:text-body-lg text-light-on-primary-container text-pretty">
                Lengkapi data diri Anda di bawah ini untuk menerima jadwal seleksi, panduan jalur masuk, dan informasi program studi dari tim PMB {{ $campusName }}.
            </p>
        </div>
    </div>
</section>

<!-- KONTEN FORMULIR -->
<section id="formulir-minat" class="py-8 lg:py-20 bg-light-surface">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">

        <!-- KOLOM KIRI: FORMULIR -->
        <div class="lg:col-span-8">
            <div class="p-5 sm:p-6 lg:p-8 rounded-lg bg-light-surface-container-lowest border border-light-outline-variant shadow-sm">
                @if (session('success'))
                    <div class="py-6 flex flex-col items-center text-center gap-5">
                        <div class="w-14 h-14 rounded-full bg-success-container text-on-success-container flex items-center justify-center">
                            <span class="material-symbols-outlined text-headline-lg" aria-hidden="true">check_circle</span>
                        </div>
                        <div class="flex flex-col gap-2 max-w-md">
                            <h2 class="font-headline text-headline-md text-light-on-surface">Formulir Minat Berhasil Dikirim</h2>
                            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                                {{ session('success') }}
                            </p>
                        </div>
                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-center gap-3 pt-2 w-full sm:w-auto">
                            <x-button variant="secondary" :href="route('home')" class="w-full sm:w-auto">Kembali ke Beranda</x-button>
                            <x-button variant="outline-neutral" :href="route('inquiries.create')" class="w-full sm:w-auto">Isi Formulir Baru</x-button>
                        </div>
                    </div>
                @else
                    <form method="POST" action="{{ route('inquiries.store') }}" class="flex flex-col gap-6" novalidate x-data="{ messageCount: {{ mb_strlen((string) old('message', '')) }} }">
                        @csrf

                        <div class="flex flex-col gap-1 pb-4 border-b border-light-outline-variant">
                            <h2 class="font-headline text-title-lg lg:text-headline-md text-light-on-surface">Data Calon Mahasiswa</h2>
                            <p class="font-body text-body-sm text-light-on-surface-variant">
                                Pastikan alamat email dan nomor HP aktif untuk menerima informasi resmi. Kolom bertanda <span class="text-light-error">*</span> wajib diisi.
                            </p>
                        </div>

                        @if ($errors->any())
                            <x-alert variant="error">
                                <p>Mohon periksa kembali data yang Anda masukkan:</p>
                                <ul class="list-disc list-inside mt-1 font-body text-body-sm space-y-0.5">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </x-alert>
                        @endif

                        @if ($admissionPaths->isEmpty())
                            <x-alert variant="warning">
                                Saat ini belum ada jalur seleksi aktif yang dapat dipilih. Silakan kembali beberapa saat lagi.
                            </x-alert>
                        @endif

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div class="md:col-span-2">
                                <x-input
                                    name="name"
                                    label="Nama Lengkap"
                                    placeholder="Contoh: Nadia Kusuma Wardani"
                                    :required="true"
                                />
                            </div>

                            <x-input
                                name="email"
                                label="Email"
                                type="email"
                                placeholder="nadia.kusuma@email.com"
                                :required="true"
                            />

                            <x-input
                                name="phone"
                                label="Nomor HP / WhatsApp"
                                type="tel"
                                placeholder="081234567890"
                                hint="Masukkan 9 sampai 15 digit angka aktif."
                                class="tabular-nums"
                                :required="true"
                            />

                            <div class="md:col-span-2">
                                <x-input
                                    name="school_origin"
                                    label="Asal Sekolah"
                                    placeholder="Contoh: SMAN 3 Bandung"
                                    :required="true"
                                />
                            </div>

                            <x-select name="study_program_id" label="Program Studi Diminati" :required="true">
                                <option value="">Pilih Program Studi</option>
                                @foreach ($studyPrograms as $program)
                                    <option value="{{ $program->id }}" @selected((string) old('study_program_id') === (string) $program->id)>
                                        {{ $program->name }} ({{ $program->degree }})
                                    </option>
                                @endforeach
                            </x-select>

                            <x-select name="admission_path_id" label="Jalur Seleksi" :required="true">
                                <option value="">Pilih Jalur Seleksi</option>
                                @foreach ($admissionPaths as $path)
                                    <option value="{{ $path->id }}" @selected((string) $defaultPathId === (string) $path->id)>
                                        {{ $path->name }}
                                    </option>
                                @endforeach
                            </x-select>

                            <div class="md:col-span-2 flex flex-col gap-1">
                                <x-textarea
                                    name="message"
                                    label="Pesan atau Pertanyaan"
                                    rows="4"
                                    maxlength="1000"
                                    placeholder="Tuliskan pertanyaan seputar jalur seleksi, beasiswa, atau program studi (opsional)"
                                    x-on:input="messageCount = $event.target.value.length"
                                />
                                <span class="font-body text-body-sm text-light-on-surface-variant self-end tabular-nums">
                                    <span x-text="messageCount">0</span> / 1000 karakter
                                </span>
                            </div>
                        </div>

                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-4 border-t border-light-outline-variant">
                            <p class="font-body text-body-sm text-light-on-surface-variant">
                                Data Anda hanya digunakan untuk keperluan informasi PMB {{ $campusName }}.
                            </p>
                            <x-button type="submit" variant="primary" size="lg" class="w-full sm:w-auto px-8 shrink-0" :disabled="$admissionPaths->isEmpty()">
                                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">send</span>
                                <span>Kirim</span>
                            </x-button>
                        </div>
                    </form>
                @endif
            </div>
        </div>

        <!-- KOLOM KANAN: INFORMASI PENDUKUNG -->
        <aside class="lg:col-span-4 flex flex-col gap-6">
            <div class="p-5 lg:p-6 rounded-lg bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-5">
                <h2 class="font-headline text-headline-sm text-biru-tua">Manfaat Mengisi Form Minat</h2>
                <ul class="flex flex-col gap-4">
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-biru-tua shrink-0 mt-0.5" aria-hidden="true">notifications_active</span>
                        <div class="flex flex-col gap-0.5">
                            <span class="font-headline text-title-md text-light-on-surface">Pengingat Jadwal Seleksi</span>
                            <span class="font-body text-body-sm text-light-on-surface-variant">Informasi saat tanggal buka dan tutup jalur pilihan Anda semakin dekat.</span>
                        </div>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-biru-tua shrink-0 mt-0.5" aria-hidden="true">menu_book</span>
                        <div class="flex flex-col gap-0.5">
                            <span class="font-headline text-title-md text-light-on-surface">Panduan &amp; Informasi Resmi</span>
                            <span class="font-body text-body-sm text-light-on-surface-variant">Akses rincian jalur seleksi, program studi, dan fasilitas kampus.</span>
                        </div>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-biru-tua shrink-0 mt-0.5" aria-hidden="true">forum</span>
                        <div class="flex flex-col gap-0.5">
                            <span class="font-headline text-title-md text-light-on-surface">Konsultasi Admisi</span>
                            <span class="font-body text-body-sm text-light-on-surface-variant">Jawaban langsung dari panitia terkait syarat dan pemilihan jurusan.</span>
                        </div>
                    </li>
                </ul>
            </div>

            <div class="p-5 lg:p-6 rounded-lg bg-biru-tua text-on-biru-tua flex flex-col gap-4">
                <h3 class="font-headline text-title-lg text-kuning-aksen">Layanan Informasi PMB</h3>
                <p class="font-body text-body-sm text-light-on-primary-container">
                    Butuh respon cepat mengenai pendaftaran jalur seleksi? Hubungi panitia resmi kami.
                </p>
                <div class="flex flex-col gap-2.5 pt-2 border-t border-light-on-primary-container/20 font-body text-body-sm text-light-on-primary-container">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-kuning-aksen text-title-md shrink-0" aria-hidden="true">mail</span>
                        <span class="break-all">{{ $contactEmail }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-kuning-aksen text-title-md shrink-0" aria-hidden="true">call</span>
                        <span class="tabular-nums">{{ $contactPhone }}</span>
                    </div>
                </div>
            </div>
        </aside>

    </div>
</section>
@endsection
