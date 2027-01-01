@php
    $campusName = $siteSettings['campus_name'] ?? 'Universitas Nusantara';
    $academicYear = $siteSettings['academic_year'] ?? '2026/2027';
    $user = auth()->user();
    $initials = $user ? collect(explode(' ', trim($user->name)))->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('') : 'AD';

    $navItems = [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard', 'icon' => 'dashboard'],
        ['label' => 'Kelola Jalur Seleksi', 'route' => 'admin.admission-paths.index', 'active' => 'admin.admission-paths.*', 'icon' => 'route'],
        ['label' => 'Data Minat', 'route' => 'admin.inquiries.index', 'active' => 'admin.inquiries.*', 'icon' => 'group'],
        ['label' => 'Program Studi', 'route' => 'admin.study-programs.index', 'active' => 'admin.study-programs.*', 'icon' => 'menu_book'],
        ['label' => 'Fasilitas', 'route' => 'admin.facilities.index', 'active' => 'admin.facilities.*', 'icon' => 'apartment'],
        ['label' => 'Berita', 'route' => 'admin.news.index', 'active' => 'admin.news.*', 'icon' => 'newspaper'],
        ['label' => 'Pengumuman', 'route' => 'admin.announcements.index', 'active' => 'admin.announcements.*', 'icon' => 'campaign'],
        ['label' => 'Sambutan & Visi-Misi', 'route' => 'admin.settings.edit', 'active' => 'admin.settings.*', 'icon' => 'settings'],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin PMB — ' . $campusName)</title>
    @include('partials.head-assets')
</head>
<body class="min-h-screen bg-light-surface text-light-on-surface font-body antialiased" x-data="{ menuOpen: false }">

    <div class="min-h-screen flex flex-col lg:flex-row">

        <!-- SIDEBAR DESKTOP -->
        <aside class="hidden lg:flex w-64 shrink-0 bg-biru-tua text-on-biru-tua flex-col justify-between border-r border-light-primary sticky top-0 h-screen overflow-y-auto">
            <div class="flex flex-col gap-6 p-5">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-md bg-kuning-aksen text-on-kuning-aksen flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">school</span>
                    </div>
                    <div class="flex flex-col min-w-0">
                        <span class="font-headline text-title-md text-on-biru-tua leading-tight truncate">Admin PMB</span>
                        <span class="font-label text-label-sm text-light-on-primary-container truncate">{{ $campusName }}</span>
                    </div>
                </a>

                <nav aria-label="Menu Admin" class="flex flex-col gap-1">
                    @foreach ($navItems as $item)
                        @php $isActive = request()->routeIs($item['active']); @endphp
                        <a
                            href="{{ route($item['route']) }}"
                            class="flex items-center gap-3 px-3.5 py-2.5 rounded-md font-label text-label-lg transition-colors {{ $isActive ? 'bg-light-primary text-kuning-aksen' : 'text-light-on-primary-container hover:bg-light-primary hover:text-on-biru-tua' }}"
                        >
                            <span class="material-symbols-outlined text-title-lg shrink-0" aria-hidden="true">{{ $item['icon'] }}</span>
                            <span class="truncate">{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </nav>
            </div>

            <div class="p-5 border-t border-light-on-primary-container/15 flex flex-col gap-1.5">
                <a href="{{ route('home') }}" target="_blank" rel="noopener" class="flex items-center gap-3 px-3.5 py-2 rounded-md text-light-on-primary-container hover:bg-light-primary hover:text-on-biru-tua font-label text-label-md transition-colors">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">open_in_new</span>
                    <span>Lihat Portal Publik</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-3.5 py-2 rounded-md text-light-on-primary-container hover:bg-light-primary hover:text-kuning-aksen font-label text-label-md transition-colors text-left">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- HEADER HAMBURGER MOBILE -->
        <header class="lg:hidden sticky top-0 z-40 bg-biru-tua text-on-biru-tua border-b border-light-primary">
            <div class="px-4 h-16 flex items-center justify-between gap-3">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 min-w-0">
                    <div class="w-9 h-9 rounded-md bg-kuning-aksen text-on-kuning-aksen flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">school</span>
                    </div>
                    <div class="flex flex-col min-w-0">
                        <span class="font-headline text-title-md text-on-biru-tua leading-tight truncate">Admin PMB</span>
                        <span class="font-label text-label-sm text-light-on-primary-container truncate">@yield('page-title', 'Dashboard')</span>
                    </div>
                </a>

                <button
                    type="button"
                    @click="menuOpen = !menuOpen"
                    :aria-expanded="menuOpen.toString()"
                    aria-label="Buka menu admin"
                    class="inline-flex items-center justify-center w-10 h-10 rounded-md bg-light-primary text-on-biru-tua shrink-0"
                >
                    <span class="material-symbols-outlined text-headline-sm" x-text="menuOpen ? 'close' : 'menu'" aria-hidden="true">menu</span>
                </button>
            </div>

            <nav
                x-cloak
                x-show="menuOpen"
                @click.outside="menuOpen = false"
                aria-label="Navigasi admin mobile"
                class="px-4 py-4 bg-light-primary border-t border-light-on-primary-container/15 flex flex-col gap-1"
            >
                @foreach ($navItems as $item)
                    @php $isActive = request()->routeIs($item['active']); @endphp
                    <a
                        href="{{ route($item['route']) }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-md font-label text-label-lg {{ $isActive ? 'bg-biru-tua text-kuning-aksen' : 'text-light-on-primary-container' }}"
                    >
                        <span class="material-symbols-outlined text-title-lg shrink-0" aria-hidden="true">{{ $item['icon'] }}</span>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
                <div class="mt-2 pt-2 border-t border-light-on-primary-container/15 flex flex-col gap-1.5">
                    <a href="{{ route('home') }}" class="px-3 py-2 rounded-md border border-light-on-primary-container/25 text-light-on-primary-container font-label text-label-md">Lihat Portal Publik</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left px-3 py-2 text-kuning-aksen font-label text-label-md">Keluar</button>
                    </form>
                </div>
            </nav>
        </header>

        <!-- KONTEN UTAMA -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- TOP BAR DESKTOP -->
            <header class="hidden lg:flex h-16 bg-light-surface-container-lowest border-b border-light-outline-variant px-8 items-center justify-between gap-4 sticky top-0 z-30">
                <div class="flex items-center gap-3 min-w-0">
                    @hasSection('back-url')
                        <a href="@yield('back-url')" class="inline-flex items-center justify-center w-8 h-8 rounded-md border border-light-outline-variant text-light-on-surface-variant hover:text-biru-tua hover:bg-biru-muda-tint transition-colors shrink-0" aria-label="Kembali">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                        </a>
                    @endif
                    <h1 class="font-headline text-title-lg text-light-on-surface truncate">@yield('page-title', 'Dashboard Ringkasan PMB')</h1>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    <x-badge variant="brand">TA {{ $academicYear }}</x-badge>
                    <div class="flex items-center gap-2 pl-3 border-l border-light-outline-variant">
                        <div class="w-8 h-8 rounded-full bg-biru-tua text-on-biru-tua flex items-center justify-center font-label text-label-sm shrink-0">{{ $initials }}</div>
                        <span class="font-label text-label-md text-light-on-surface whitespace-nowrap">{{ $user?->name }}</span>
                    </div>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8 flex flex-col gap-6 min-w-0">
                @if (session('success'))
                    <x-alert variant="success">{{ session('success') }}</x-alert>
                @endif

                @if (session('error'))
                    <x-alert variant="error">{{ session('error') }}</x-alert>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

</body>
</html>
