@php
    $campusName = $siteSettings['campus_name'] ?? 'Universitas Nusantara';
    $academicYear = $siteSettings['academic_year'] ?? '2026/2027';
    $campusAddress = $siteSettings['campus_address'] ?? 'Jl. Pendidikan Raya No. 88, Kota Bandung, Jawa Barat 40132.';
    $contactEmail = $siteSettings['contact_email'] ?? 'pmb@nusantara.ac.id';
    $contactPhone = $siteSettings['contact_phone'] ?? '(022) 555-0192';
    $contactHours = $siteSettings['contact_hours'] ?? 'Senin–Jumat, 08.00–16.00 WIB';
@endphp
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal PMB — ' . $campusName)</title>
    @include('partials.head-assets')
</head>
<body class="min-h-screen bg-light-surface text-light-on-surface font-body antialiased flex flex-col">

    <!-- NAVBAR RESPONSIF (Desktop horizontal + Mobile hamburger drawer) -->
    <header x-data="{ open: false }" class="sticky top-0 z-40 bg-light-surface-container-lowest border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 lg:h-20 flex items-center justify-between gap-4 lg:gap-6">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 lg:gap-3 min-w-0 shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-biru-tua rounded-md">
                <div class="w-9 h-9 lg:w-10 lg:h-10 rounded-md bg-biru-tua text-on-biru-tua flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-title-lg lg:text-headline-md" aria-hidden="true">school</span>
                </div>
                <div class="flex flex-col min-w-0">
                    <span class="font-headline text-title-md text-biru-tua leading-tight truncate">{{ $campusName }}</span>
                    <span class="font-label text-label-sm text-light-on-surface-variant truncate">Portal PMB {{ $academicYear }}</span>
                </div>
            </a>

            <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-6">
                <a href="{{ route('home') }}#sambutan" class="font-label text-label-lg text-light-on-surface hover:text-biru-tua transition-colors whitespace-nowrap">Sambutan</a>
                <a href="{{ route('home') }}#jalur-seleksi" class="font-label text-label-lg {{ request()->routeIs('admission-paths.*') ? 'text-biru-tua' : 'text-light-on-surface hover:text-biru-tua' }} transition-colors whitespace-nowrap">Jalur Seleksi</a>
                <a href="{{ route('home') }}#program-studi" class="font-label text-label-lg text-light-on-surface hover:text-biru-tua transition-colors whitespace-nowrap">Program Studi</a>
                <a href="{{ route('home') }}#fasilitas" class="font-label text-label-lg text-light-on-surface hover:text-biru-tua transition-colors whitespace-nowrap">Fasilitas</a>
                <a href="{{ route('home') }}#berita" class="font-label text-label-lg text-light-on-surface hover:text-biru-tua transition-colors whitespace-nowrap">Berita</a>
                <a href="{{ route('home') }}#pengumuman" class="font-label text-label-lg text-light-on-surface hover:text-biru-tua transition-colors whitespace-nowrap">Pengumuman</a>
                <a href="{{ route('home') }}#visi-misi" class="font-label text-label-lg text-light-on-surface hover:text-biru-tua transition-colors whitespace-nowrap">Visi &amp; Misi</a>
            </nav>

            <div class="flex items-center gap-3 shrink-0">
                <div class="hidden lg:flex">
                    <x-button variant="primary" :href="route('inquiries.create')">Minat Daftar</x-button>
                </div>

                <button
                    type="button"
                    @click="open = !open"
                    :aria-expanded="open.toString()"
                    aria-label="Buka menu navigasi"
                    class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-md border border-light-outline-variant bg-light-surface-container-lowest text-biru-tua hover:bg-biru-muda-tint transition-colors shrink-0"
                >
                    <span class="material-symbols-outlined text-headline-sm" x-text="open ? 'close' : 'menu'" aria-hidden="true">menu</span>
                </button>
            </div>
        </div>

        <!-- Drawer Mobile -->
        <nav
            x-cloak
            x-show="open"
            @click.outside="open = false"
            aria-label="Navigasi mobile"
            class="lg:hidden px-4 py-4 bg-light-surface-container-lowest border-t border-light-outline-variant flex flex-col gap-1.5"
        >
            <a @click="open = false" href="{{ route('home') }}#sambutan" class="px-3 py-2.5 rounded-md font-label text-label-lg text-light-on-surface hover:bg-biru-muda-tint hover:text-biru-tua">Sambutan Pimpinan</a>
            <a @click="open = false" href="{{ route('home') }}#jalur-seleksi" class="px-3 py-2.5 rounded-md font-label text-label-lg {{ request()->routeIs('admission-paths.*') ? 'bg-biru-muda-tint text-biru-tua' : 'text-light-on-surface hover:bg-biru-muda-tint hover:text-biru-tua' }}">Jalur Seleksi</a>
            <a @click="open = false" href="{{ route('home') }}#program-studi" class="px-3 py-2.5 rounded-md font-label text-label-lg text-light-on-surface hover:bg-biru-muda-tint hover:text-biru-tua">Program Studi</a>
            <a @click="open = false" href="{{ route('home') }}#fasilitas" class="px-3 py-2.5 rounded-md font-label text-label-lg text-light-on-surface hover:bg-biru-muda-tint hover:text-biru-tua">Fasilitas</a>
            <a @click="open = false" href="{{ route('home') }}#berita" class="px-3 py-2.5 rounded-md font-label text-label-lg text-light-on-surface hover:bg-biru-muda-tint hover:text-biru-tua">Berita</a>
            <a @click="open = false" href="{{ route('home') }}#pengumuman" class="px-3 py-2.5 rounded-md font-label text-label-lg text-light-on-surface hover:bg-biru-muda-tint hover:text-biru-tua">Pengumuman</a>
            <a @click="open = false" href="{{ route('home') }}#visi-misi" class="px-3 py-2.5 rounded-md font-label text-label-lg text-light-on-surface hover:bg-biru-muda-tint hover:text-biru-tua">Visi &amp; Misi</a>
            <x-button variant="primary" :href="route('inquiries.create')" class="mt-2 w-full">Minat Daftar</x-button>
        </nav>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <!-- FOOTER RESPONSIF -->
    <footer class="bg-light-primary text-light-on-primary border-t border-light-on-primary-container/15">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="flex flex-col gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-md bg-kuning-aksen text-on-kuning-aksen flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">school</span>
                    </div>
                    <span class="font-headline text-title-md text-on-biru-tua">{{ $campusName }}</span>
                </div>
                <p class="font-body text-body-sm text-light-on-primary-container text-pretty">
                    {{ $campusAddress }}
                </p>
            </div>

            <div class="flex flex-col gap-3">
                <h3 class="font-headline text-title-md text-kuning-aksen">Tautan Cepat</h3>
                <ul class="flex flex-col gap-2 font-body text-body-sm text-light-on-primary-container">
                    <li><a href="{{ route('home') }}#jalur-seleksi" class="hover:text-kuning-aksen transition-colors">Jalur Seleksi</a></li>
                    <li><a href="{{ route('home') }}#program-studi" class="hover:text-kuning-aksen transition-colors">Program Studi</a></li>
                    <li><a href="{{ route('home') }}#fasilitas" class="hover:text-kuning-aksen transition-colors">Fasilitas Kampus</a></li>
                    <li><a href="{{ route('home') }}#visi-misi" class="hover:text-kuning-aksen transition-colors">Visi &amp; Misi</a></li>
                </ul>
            </div>

            <div class="flex flex-col gap-3">
                <h3 class="font-headline text-title-md text-kuning-aksen">Layanan PMB</h3>
                <ul class="flex flex-col gap-2 font-body text-body-sm text-light-on-primary-container">
                    <li><a href="{{ route('home') }}#pengumuman" class="hover:text-kuning-aksen transition-colors">Pengumuman Resmi</a></li>
                    <li><a href="{{ route('home') }}#berita" class="hover:text-kuning-aksen transition-colors">Kabar &amp; Berita</a></li>
                    <li><a href="{{ route('inquiries.create') }}" class="hover:text-kuning-aksen transition-colors">Formulir Minat Daftar</a></li>
                </ul>
            </div>

            <div class="flex flex-col gap-3">
                <h3 class="font-headline text-title-md text-kuning-aksen">Kontak Panitia</h3>
                <ul class="flex flex-col gap-2 font-body text-body-sm text-light-on-primary-container">
                    <li class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-title-md text-kuning-aksen shrink-0" aria-hidden="true">mail</span>
                        <span class="break-all">{{ $contactEmail }}</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-title-md text-kuning-aksen shrink-0" aria-hidden="true">call</span>
                        <span class="tabular-nums">{{ $contactPhone }}</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-title-md text-kuning-aksen shrink-0" aria-hidden="true">schedule</span>
                        <span>{{ $contactHours }}</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="border-t border-light-on-primary-container/15">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 flex flex-col sm:flex-row items-center justify-between gap-3 text-center sm:text-left">
                <p class="font-body text-body-sm text-light-on-primary-container">
                    &copy; {{ date('Y') }} Portal Penerimaan Mahasiswa Baru {{ $campusName }}. Seluruh hak cipta dilindungi.
                </p>
                <p class="font-label text-label-sm text-kuning-aksen">
                    Tahun Akademik {{ $academicYear }}
                </p>
            </div>
        </div>
    </footer>

</body>
</html>
