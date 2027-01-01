@extends('layouts.guest')

@section('title', 'Login Admin — Portal PMB ' . ($siteSettings['campus_name'] ?? 'Universitas Nusantara'))

@section('content')
@php
    $campusName = $siteSettings['campus_name'] ?? 'Universitas Nusantara';
    $academicYear = $siteSettings['academic_year'] ?? '2026/2027';
@endphp

<div class="w-full max-w-md flex flex-col gap-6">
    <!-- Brand -->
    <div class="flex flex-col items-center text-center gap-3">
        <div class="w-12 h-12 rounded-lg bg-biru-tua text-on-biru-tua flex items-center justify-center shadow-sm">
            <span class="material-symbols-outlined text-headline-lg" aria-hidden="true">school</span>
        </div>
        <div class="flex flex-col gap-1">
            <h1 class="font-headline text-headline-md text-biru-tua">Portal Admin PMB</h1>
            <p class="font-body text-body-sm sm:text-body-md text-light-on-surface-variant">{{ $campusName }} &middot; Tahun Akademik {{ $academicYear }}</p>
        </div>
    </div>

    <!-- Auth Card -->
    <div class="p-6 sm:p-8 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant shadow-sm flex flex-col gap-6">
        <div class="flex flex-col gap-1">
            <h2 class="font-headline text-title-lg text-light-on-surface">Masuk ke Panel Pengelola</h2>
            <p class="font-body text-body-sm text-light-on-surface-variant">Gunakan akun staf admisi resmi untuk mengelola informasi PMB dan data minat.</p>
        </div>

        <form method="POST" action="{{ route('login.attempt') }}" class="flex flex-col gap-4" x-data="{ showPassword: false }">
            @csrf

            <x-input
                name="email"
                label="Email Institusi"
                type="email"
                placeholder="nama@nusantara.ac.id"
                autocomplete="email"
                :required="true"
            />

            <div class="flex flex-col gap-1.5">
                <label for="field-password" class="font-label text-label-md text-light-on-surface">
                    Kata Sandi <span class="text-light-error">*</span>
                </label>
                <div class="relative">
                    <input
                        id="field-password"
                        name="password"
                        :type="showPassword ? 'text' : 'password'"
                        required
                        autocomplete="current-password"
                        placeholder="Masukkan kata sandi"
                        class="w-full pr-11 rounded-md border px-3.5 py-2.5 bg-light-surface-container-lowest text-body-md text-light-on-surface placeholder:text-light-outline focus:outline-none focus:ring-2 focus:ring-biru-tua/25 {{ $errors->has('password') ? 'border-light-error focus:border-light-error' : 'border-light-outline-variant focus:border-biru-tua' }}"
                    >
                    <button
                        type="button"
                        @click="showPassword = !showPassword"
                        aria-label="Tampilkan atau sembunyikan kata sandi"
                        class="absolute inset-y-0 right-0 px-3 flex items-center text-light-on-surface-variant hover:text-biru-tua"
                    >
                        <span class="material-symbols-outlined text-title-lg" x-text="showPassword ? 'visibility_off' : 'visibility'" aria-hidden="true">visibility</span>
                    </button>
                </div>
                @error('password')
                    <p role="alert" class="flex items-center gap-1.5 font-label text-body-sm text-light-error">
                        <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">error</span>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <label class="inline-flex items-center gap-2 cursor-pointer pt-1">
                <input type="checkbox" name="remember" value="1" class="rounded border-light-outline-variant text-biru-tua focus:ring-biru-tua">
                <span class="font-body text-body-sm text-light-on-surface-variant">Ingat perangkat ini</span>
            </label>

            <x-button type="submit" variant="secondary" size="md" class="mt-2 w-full py-3">
                <span>Masuk ke Dashboard</span>
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
            </x-button>
        </form>
    </div>

    <div class="flex items-center justify-center">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 font-label text-label-md text-biru-tua hover:underline">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Portal Publik PMB</span>
        </a>
    </div>
</div>
@endsection
