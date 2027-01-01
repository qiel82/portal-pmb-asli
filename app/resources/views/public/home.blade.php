@extends('layouts.public')

@section('title', 'Beranda — Portal Penerimaan Mahasiswa Baru ' . ($siteSettings['campus_name'] ?? 'Universitas Nusantara'))

@section('content')
@php
    $campusName = $siteSettings['campus_name'] ?? 'Universitas Nusantara';
    $academicYear = $siteSettings['academic_year'] ?? '2026/2027';
    $heroTitle = $siteSettings['hero_title'] ?? 'Wujudkan Potensi Terbaikmu di ' . $campusName;
    $heroSubtitle = $siteSettings['hero_subtitle'] ?? 'Portal resmi pendaftaran calon mahasiswa baru untuk jenjang Sarjana dan Vokasi.';
    $rectorName = $siteSettings['rector_name'] ?? 'Prof. Dr. Ir. Hendra Wijaya, M.Sc.';
    $rectorTitle = $siteSettings['rector_title'] ?? 'Rektor ' . $campusName;
    $greetingTitle = $siteSettings['greeting_title'] ?? 'Membangun Generasi Unggul, Adaptif, dan Berintegritas';
    $greetingParagraphs = collect(preg_split('/\r?\n\r?\n/', (string) ($siteSettings['greeting_body'] ?? '')))->filter();
    $vision = $siteSettings['vision'] ?? '';
    $missions = collect(preg_split('/\r\n|\r|\n/', (string) ($siteSettings['mission'] ?? '')))->map(fn ($line) => trim($line))->filter()->values();

    $featuredPath = $admissionPaths->first();
    $facilitiesWithImage = $facilities->whereNotNull('image_url')->values();
    $facilitiesWithoutImage = $facilities->whereNull('image_url')->values();
    $facilityIcons = ['apartment', 'sports_basketball', 'local_hospital', 'science', 'computer', 'menu_book'];
    $newsImages = ['/images/image_5.png', '/images/image_6.png', '/images/image_1.png'];
@endphp

<!-- 1. HERO -->
<section id="beranda" class="bg-biru-tua text-on-biru-tua py-10 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
        <div class="lg:col-span-7 flex flex-col gap-5 lg:gap-6 items-start">
            <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-light-primary text-light-on-primary-container font-label text-label-sm lg:text-label-md border border-light-on-primary-container/20">
                <span class="w-2 h-2 rounded-full bg-kuning-aksen shrink-0"></span>
                <span>Penerimaan Mahasiswa Baru &middot; TA {{ $academicYear }}</span>
            </span>

            <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-on-biru-tua text-balance">
                {{ $heroTitle }}
            </h1>

            <p class="font-body text-body-md lg:text-body-lg text-light-on-primary-container max-w-prose text-pretty">
                {{ $heroSubtitle }}
            </p>

            <div class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center gap-3 sm:gap-4 pt-1 lg:pt-2 w-full sm:w-auto">
                <x-button variant="primary" size="lg" :href="route('inquiries.create')" class="w-full sm:w-auto px-8 lg:px-9 py-4 text-title-md font-headline rounded-lg">
                    <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">how_to_reg</span>
                    <span>Minat Daftar</span>
                </x-button>

                <x-button variant="outline-light" size="md" href="#jalur-seleksi" class="w-full sm:w-auto py-3 lg:py-3.5">
                    <span>Lihat Jalur Seleksi</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_downward</span>
                </x-button>
            </div>

            <div class="grid grid-cols-3 gap-4 sm:gap-6 pt-5 lg:pt-6 mt-1 lg:mt-2 border-t border-light-on-primary-container/20 w-full max-w-xl">
                <div class="flex flex-col gap-0.5 lg:gap-1">
                    <span class="font-headline text-headline-sm lg:text-headline-md text-kuning-aksen tabular-nums">{{ $studyPrograms->count() }}</span>
                    <span class="font-body text-body-sm text-light-on-primary-container">Program Studi</span>
                </div>
                <div class="flex flex-col gap-0.5 lg:gap-1">
                    <span class="font-headline text-headline-sm lg:text-headline-md text-kuning-aksen tabular-nums">{{ number_format($totalQuota, 0, ',', '.') }}</span>
                    <span class="font-body text-body-sm text-light-on-primary-container">Total Kuota</span>
                </div>
                <div class="flex flex-col gap-0.5 lg:gap-1">
                    <span class="font-headline text-headline-sm lg:text-headline-md text-kuning-aksen tabular-nums">{{ $admissionPaths->count() }}</span>
                    <span class="font-body text-body-sm text-light-on-primary-container">Jalur Aktif</span>
                </div>
            </div>
        </div>

        <div class="lg:col-span-5">
            <div class="rounded-xl overflow-hidden border-2 border-kuning-aksen/60 shadow-lg bg-light-primary">
                <img src="{{ asset('images/image_1.png') }}" alt="Gedung utama dan taman mahasiswa {{ $campusName }}" class="w-full h-52 sm:h-72 lg:h-96 object-cover">
                <div class="p-3.5 lg:p-4 bg-light-primary flex items-center justify-between gap-4">
                    <div class="flex flex-col min-w-0">
                        <span class="font-label text-label-md text-kuning-aksen truncate">
                            {{ $featuredPath ? $featuredPath->name : 'Pendaftaran Segera Dibuka' }}
                        </span>
                        <span class="font-body text-body-sm text-light-on-primary-container truncate">
                            @if ($featuredPath)
                                Pendaftaran hingga {{ $featuredPath->close_date->translatedFormat('d M Y') }}
                            @else
                                Tahun Akademik {{ $academicYear }}
                            @endif
                        </span>
                    </div>
                    <span class="material-symbols-outlined text-kuning-aksen shrink-0" aria-hidden="true">verified</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. SAMBUTAN PIMPINAN -->
<section id="sambutan" class="bg-light-surface-container-lowest py-12 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-10 items-center">
        <div class="lg:col-span-4 order-2 lg:order-1">
            <div class="rounded-xl overflow-hidden border border-light-outline-variant bg-light-surface-container-low">
                <img src="{{ asset('images/image_2.png') }}" alt="Potret {{ $rectorName }}, {{ $rectorTitle }}" class="w-full h-64 sm:h-80 object-cover object-top">
                <div class="p-4 bg-light-surface-container-low border-t border-light-outline-variant">
                    <p class="font-headline text-title-md text-biru-tua">{{ $rectorName }}</p>
                    <p class="font-body text-body-sm text-light-on-surface-variant">{{ $rectorTitle }}</p>
                </div>
            </div>
        </div>

        <div class="lg:col-span-8 order-1 lg:order-2 flex flex-col gap-4 lg:gap-5">
            <div class="flex flex-col gap-2">
                <span class="font-label text-label-md text-biru-tua">Sambutan Pimpinan</span>
                <h2 class="font-headline text-display-md-mobile lg:text-display-md text-light-on-surface text-balance">
                    {{ $greetingTitle }}
                </h2>
            </div>

            <div class="w-16 h-1 rounded-full bg-kuning-aksen"></div>

            <div class="flex flex-col gap-4 max-w-prose">
                @foreach ($greetingParagraphs as $index => $paragraph)
                    <p class="font-body {{ $index === 0 ? 'text-body-md lg:text-body-lg' : 'text-body-md' }} text-light-on-surface-variant text-pretty">
                        {{ trim($paragraph) }}
                    </p>
                @endforeach
            </div>

            <div class="flex flex-wrap items-center gap-4 lg:gap-6 pt-2">
                <div class="flex items-center gap-2 text-biru-tua">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">workspace_premium</span>
                    <span class="font-label text-label-md">Terakreditasi Institusi Unggul</span>
                </div>
                <div class="flex items-center gap-2 text-biru-tua">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">public</span>
                    <span class="font-label text-label-md">120+ Mitra Industri &amp; Kampus Global</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 3. JALUR SELEKSI -->
<section id="jalur-seleksi" class="bg-light-surface-container-low py-12 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-8 lg:gap-10">
        <div class="flex flex-col gap-2 max-w-2xl">
            <span class="font-label text-label-md text-biru-tua">Jalur Penerimaan</span>
            <h2 class="font-headline text-display-md-mobile lg:text-display-md text-light-on-surface text-balance">
                Pilihan Jalur Seleksi Masuk
            </h2>
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                Periksa kuota daya tampung dan batas waktu pendaftaran setiap jalur seleksi sebelum mengajukan minat daftar.
            </p>
        </div>

        @if ($admissionPaths->isEmpty())
            <div class="p-8 rounded-lg bg-light-surface-container-lowest border border-light-outline-variant text-center">
                <p class="font-body text-body-md text-light-on-surface-variant">Belum ada jalur seleksi aktif yang dibuka saat ini.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 lg:gap-6 items-stretch">
                @foreach ($admissionPaths as $path)
                    @php
                        $badge = $path->statusBadge();
                        $shortDesc = \Illuminate\Support\Str::limit(preg_replace('/\s+/', ' ', strip_tags($path->description)), 105);
                    @endphp
                    <article class="h-full flex flex-col justify-between p-5 lg:p-6 bg-light-surface-container-lowest rounded-lg border border-light-outline-variant shadow-sm gap-5 lg:gap-6">
                        <div class="flex flex-col gap-4 lg:gap-5">
                            <header class="flex items-start justify-between gap-3">
                                <div class="flex flex-col gap-1.5 min-w-0">
                                    <h3 class="font-headline text-title-md lg:text-title-lg text-light-on-surface">{{ $path->name }}</h3>
                                    <p class="font-body text-body-sm text-light-on-surface-variant">{{ $shortDesc }}</p>
                                </div>
                                <x-badge :variant="$badge['variant']">{{ $badge['label'] }}</x-badge>
                            </header>

                            <div class="flex flex-col gap-2.5 lg:gap-3">
                                <div class="flex items-center justify-between gap-3 px-4 py-2.5 lg:py-3 rounded-md bg-light-surface-container-low">
                                    <span class="font-label text-label-sm text-light-on-surface-variant">Kuota</span>
                                    <span class="font-headline text-title-md text-biru-tua tabular-nums whitespace-nowrap">{{ number_format($path->quota, 0, ',', '.') }} Kursi</span>
                                </div>
                                <div class="flex items-center justify-between gap-3 px-4 py-3 lg:py-3.5 rounded-md bg-kuning-tint border border-kuning-aksen">
                                    <div class="flex items-center gap-2 min-w-0">
                                        <span class="material-symbols-outlined text-title-md lg:text-title-lg text-light-on-secondary-container shrink-0" aria-hidden="true">event</span>
                                        <span class="font-label text-label-md text-light-on-secondary-container truncate">Tanggal Tutup</span>
                                    </div>
                                    <span class="font-headline text-title-md lg:text-title-lg text-light-on-secondary-container tabular-nums whitespace-nowrap">{{ $path->close_date->translatedFormat('d M Y') }}</span>
                                </div>
                            </div>
                        </div>

                        <footer class="pt-4 border-t border-light-outline-variant">
                            <x-button variant="secondary" :href="route('admission-paths.show', $path->slug)" class="w-full">
                                <span>Lihat Detail Jalur</span>
                            </x-button>
                        </footer>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>

<!-- 4. PROGRAM STUDI -->
<section id="program-studi" class="bg-light-surface-container-lowest py-12 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-7 lg:gap-8">
        <div class="flex flex-col gap-2 max-w-2xl">
            <span class="font-label text-label-md text-biru-tua">Pilihan Akademik</span>
            <h2 class="font-headline text-display-md-mobile lg:text-display-md text-light-on-surface text-balance">
                Program Studi Unggulan
            </h2>
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                Pilih program studi sarjana dan sarjana terapan yang selaras dengan minat dan rencana karier masa depan Anda.
            </p>
        </div>

        @if ($studyPrograms->isEmpty())
            <div class="p-8 rounded-lg bg-light-surface-container-low border border-light-outline-variant text-center">
                <p class="font-body text-body-md text-light-on-surface-variant">Data program studi belum tersedia.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 lg:gap-5 items-stretch">
                @foreach ($studyPrograms as $program)
                    <a
                        href="{{ route('inquiries.create') }}"
                        class="h-full flex flex-col justify-between gap-4 p-5 lg:p-6 bg-light-surface-container-lowest rounded-lg border border-light-outline-variant hover:border-biru-tua hover:bg-biru-muda-tint/50 transition-colors duration-150 ease-out"
                    >
                        <div class="flex flex-col gap-2">
                            <header class="flex items-center justify-between gap-2">
                                <span class="font-mono text-mono-sm text-biru-tua">{{ $program->degree }}</span>
                                <x-badge variant="brand">Aktif</x-badge>
                            </header>
                            <h3 class="font-headline text-title-md lg:text-title-lg text-light-on-surface">{{ $program->name }}</h3>
                            <p class="font-body text-body-sm text-light-on-surface-variant text-pretty">{{ $program->description }}</p>
                        </div>
                        <div class="flex items-center justify-between text-biru-tua pt-2.5 border-t border-light-outline-variant">
                            <span class="font-label text-label-md">Ajukan Minat</span>
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</section>

<!-- 5. FASILITAS -->
<section id="fasilitas" class="bg-light-surface-container-low py-12 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-8 lg:gap-10">
        <div class="flex flex-col gap-2 max-w-2xl">
            <span class="font-label text-label-md text-biru-tua">Lingkungan Belajar</span>
            <h2 class="font-headline text-display-md-mobile lg:text-display-md text-light-on-surface text-balance">
                Fasilitas Kampus Modern &amp; Terpadu
            </h2>
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                Dirancang untuk mendukung kegiatan akademik, riset, dan kehidupan mahasiswa yang nyaman dan produktif.
            </p>
        </div>

        @if ($facilities->isEmpty())
            <div class="p-8 rounded-lg bg-light-surface-container-lowest border border-light-outline-variant text-center">
                <p class="font-body text-body-md text-light-on-surface-variant">Data fasilitas kampus belum tersedia.</p>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 lg:gap-6">
                @foreach ($facilitiesWithImage as $facility)
                    <article class="lg:col-span-6 rounded-lg overflow-hidden bg-light-surface-container-lowest border border-light-outline-variant flex flex-col">
                        <img src="{{ $facility->image_url }}" alt="{{ $facility->name }}" class="w-full h-48 sm:h-64 object-cover">
                        <div class="p-5 lg:p-6 flex flex-col gap-2">
                            <h3 class="font-headline text-title-md lg:text-title-lg text-light-on-surface">{{ $facility->name }}</h3>
                            <p class="font-body text-body-sm lg:text-body-md text-light-on-surface-variant text-pretty">{{ $facility->description }}</p>
                        </div>
                    </article>
                @endforeach

                @foreach ($facilitiesWithoutImage as $index => $facility)
                    <article class="lg:col-span-4 p-5 lg:p-6 rounded-lg bg-light-surface-container-lowest border border-light-outline-variant flex items-start gap-4">
                        <div class="w-11 h-11 rounded-md bg-biru-muda-tint text-biru-tua flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-headline-md" aria-hidden="true">{{ $facilityIcons[$index % count($facilityIcons)] }}</span>
                        </div>
                        <div class="flex flex-col gap-1 min-w-0">
                            <h3 class="font-headline text-title-md text-light-on-surface">{{ $facility->name }}</h3>
                            <p class="font-body text-body-sm text-light-on-surface-variant text-pretty">{{ $facility->description }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>

<!-- 6. BERITA -->
<section id="berita" class="bg-light-surface-container-lowest py-12 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-8 lg:gap-10">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div class="flex flex-col gap-2">
                <span class="font-label text-label-md text-biru-tua">Kabar Kampus</span>
                <h2 class="font-headline text-display-md-mobile lg:text-display-md text-light-on-surface text-balance">
                    Berita Terbaru
                </h2>
            </div>
            <a href="#pengumuman" class="inline-flex items-center gap-1.5 font-label text-label-lg text-biru-tua hover:underline self-start md:self-auto">
                <span>Lihat Pengumuman</span>
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
            </a>
        </div>

        @if ($newsItems->isEmpty())
            <div class="p-8 rounded-lg bg-light-surface-container-low border border-light-outline-variant text-center">
                <p class="font-body text-body-md text-light-on-surface-variant">Belum ada berita terbaru yang diterbitkan.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 lg:gap-6 items-stretch">
                @foreach ($newsItems as $index => $news)
                    <article
                        x-data="{ expanded: false }"
                        class="h-full flex flex-col bg-light-surface-container-lowest rounded-lg border border-light-outline-variant overflow-hidden shadow-sm hover:shadow-md transition-shadow duration-150 ease-out"
                    >
                        <img src="{{ asset($newsImages[$index % count($newsImages)]) }}" alt="{{ $news->title }}" class="h-44 lg:h-48 w-full object-cover">
                        <div class="p-5 lg:p-6 flex flex-col gap-3 flex-1">
                            <header class="flex items-center justify-between gap-2">
                                <span class="font-label text-label-sm text-biru-tua">Kabar PMB</span>
                                <span class="font-body text-body-sm text-light-on-surface-variant tabular-nums">{{ $news->published_at?->translatedFormat('d M Y') }}</span>
                            </header>
                            <h3 class="font-headline text-title-md lg:text-title-lg text-light-on-surface text-balance">
                                {{ $news->title }}
                            </h3>
                            <p class="font-body text-body-sm lg:text-body-md text-light-on-surface-variant text-pretty flex-1" x-show="!expanded">
                                {{ \Illuminate\Support\Str::limit(preg_replace('/\s+/', ' ', $news->content), 130) }}
                            </p>
                            <p class="font-body text-body-sm lg:text-body-md text-light-on-surface-variant text-pretty whitespace-pre-line flex-1" x-cloak x-show="expanded">
                                {{ $news->content }}
                            </p>
                            <button
                                type="button"
                                @click="expanded = !expanded"
                                class="self-start inline-flex items-center gap-1 font-label text-label-md text-biru-tua hover:underline pt-1"
                            >
                                <span x-text="expanded ? 'Tutup' : 'Baca Selengkapnya'">Baca Selengkapnya</span>
                            </button>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>

<!-- 7. PENGUMUMAN -->
<section id="pengumuman" class="bg-light-surface-container-low py-12 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-6 lg:gap-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
            <div class="flex flex-col gap-2">
                <span class="font-label text-label-md text-biru-tua">Informasi Resmi Panitia</span>
                <h2 class="font-headline text-display-md-mobile lg:text-display-md text-light-on-surface text-balance">
                    Pengumuman Penting PMB
                </h2>
            </div>
            <x-badge variant="solid-brand">{{ $announcements->count() }} Pengumuman Aktif</x-badge>
        </div>

        @if ($announcements->isEmpty())
            <div class="p-8 rounded-lg bg-light-surface-container-lowest border border-light-outline-variant text-center">
                <p class="font-body text-body-md text-light-on-surface-variant">Belum ada pengumuman resmi saat ini.</p>
            </div>
        @else
            <div class="bg-light-surface-container-lowest rounded-lg border border-light-outline-variant divide-y divide-light-outline-variant overflow-hidden">
                @foreach ($announcements as $index => $announcement)
                    <article x-data="{ open: false }" class="p-5 lg:p-6 hover:bg-light-surface-container-low/60 transition-colors duration-150 ease-out">
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 md:gap-4">
                            <div class="flex flex-col gap-1.5 min-w-0">
                                <div class="flex flex-wrap items-center gap-2.5">
                                    <x-badge :variant="$index === 0 ? 'warning' : 'brand'">{{ $index === 0 ? 'Terbaru' : 'Informasi' }}</x-badge>
                                    <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ $announcement->published_at?->translatedFormat('d M Y') }}</span>
                                </div>
                                <h3 class="font-headline text-title-md text-light-on-surface">{{ $announcement->title }}</h3>
                            </div>
                            <button
                                type="button"
                                @click="open = !open"
                                :aria-expanded="open.toString()"
                                class="inline-flex items-center gap-1.5 font-label text-label-lg text-biru-tua hover:underline shrink-0 self-start md:self-auto"
                            >
                                <span x-text="open ? 'Sembunyikan' : 'Baca Detail'">Baca Detail</span>
                                <span class="material-symbols-outlined text-title-md" x-text="open ? 'expand_less' : 'expand_more'" aria-hidden="true">expand_more</span>
                            </button>
                        </div>
                        <div x-cloak x-show="open" class="mt-3 pt-3 border-t border-light-outline-variant">
                            <p class="font-body text-body-md text-light-on-surface-variant whitespace-pre-line max-w-prose">{{ $announcement->content }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>

<!-- 8. VISI & MISI -->
<section id="visi-misi" class="bg-biru-tua text-on-biru-tua py-12 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">
        <div class="lg:col-span-5 flex flex-col gap-5">
            <span class="font-label text-label-md text-kuning-aksen">Arah Institusi</span>
            <h2 class="font-headline text-display-md-mobile lg:text-display-md text-on-biru-tua text-balance">
                Visi &amp; Misi Universitas
            </h2>
            <div class="w-16 h-1 rounded-full bg-kuning-aksen"></div>
            <div class="p-5 lg:p-6 rounded-lg bg-light-primary border border-light-on-primary-container/20 flex flex-col gap-3">
                <span class="font-label text-label-md text-kuning-aksen">Visi Institusi</span>
                <p class="font-headline text-title-md lg:text-headline-sm text-on-biru-tua text-pretty">
                    &ldquo;{{ $vision }}&rdquo;
                </p>
            </div>
        </div>

        <div class="lg:col-span-7 flex flex-col gap-4">
            <span class="font-label text-label-md text-kuning-aksen">Misi Utama</span>
            <div class="grid grid-cols-1 gap-3.5 lg:gap-4">
                @foreach ($missions as $mission)
                    <div class="p-4 lg:p-5 rounded-lg bg-light-primary/70 border border-light-on-primary-container/15 flex items-start gap-3.5 lg:gap-4">
                        <span class="material-symbols-outlined text-kuning-aksen shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                        <p class="font-body text-body-sm lg:text-body-md text-light-on-primary-container text-pretty">
                            {{ $mission }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endsection
