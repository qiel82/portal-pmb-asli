---
name: "Portal PMB — Desain Sistem"
description: "Sistem desain bersih, modern, dan terpercaya untuk portal Penerimaan Mahasiswa Baru berbasis biru tua (#1E3A8A), kuning aksen (#FACC15), dan tipografi Plus Jakarta Sans."
---

# Portal PMB — Design System

## Overview

Sistem desain ini dirancang untuk portal **Penerimaan Mahasiswa Baru (PMB)** perguruan tinggi di Indonesia. Bahasa visualnya mengutamakan keterbacaan tinggi, struktur informasi yang tegas, dan kesan akademis yang modern serta ramah bagi calon mahasiswa dan orang tua.

Gaya utama menggabungkan **Corporate / Modern** dengan pendekatan **Minimalism** yang lapang: permukaan terang yang bersih, hierarki tipografi yang jelas, kartu informasi yang terstruktur, serta penekanan aksen kuning hanya pada titik aksi utama seperti tombol pendaftaran dan penanda status penting.

## Colors

Palet warna berpusat pada **Biru Tua** (`#1E3A8A`) sebagai identitas institusi yang berwibawa dan **Kuning Aksen** (`#FACC15`) untuk panggilan aksi utama dan sorotan. Peran permukaan menggunakan sistem tonal terang (`#FAF8FF` dan `#FFFFFF`) agar dokumen, jadwal seleksi, dan berita kampus nyaman dibaca.

- **Biru Tua (`biru-tua`)**: Warna utama merek untuk navigasi aktif, bagian hero, blok visi-misi, dan footer. Dipasangkan dengan teks putih (`on-biru-tua`).
- **Kuning Aksen (`kuning-aksen`)**: Warna aksen untuk tombol utama **"Minat Daftar"**, lencana sorotan, dan garis aksen tipis. Selalu dipasangkan dengan teks gelap (`on-kuning-aksen`) agar kontras terjaga.
- **Permukaan & Teks (`light.*`)**: Latar belakang bersih dengan kontras teks gelap (`#1A1B21`) dan teks sekunder (`#444651`) untuk keterbacaan optimal.

```yaml
colors:
  biru-tua: "#1E3A8A"
  on-biru-tua: "#FFFFFF"
  kuning-aksen: "#FACC15"
  on-kuning-aksen: "#1A1B21"
  biru-muda-tint: "#EFF0FF"
  kuning-tint: "#FFF0CA"
  success: "#15803D"
  on-success: "#FFFFFF"
  success-container: "#DCFCE7"
  on-success-container: "#14532D"
  light:
    primary: "#00236F"
    on-primary: "#FFFFFF"
    primary-container: "#1E3A8A"
    on-primary-container: "#DCE1FF"
    secondary: "#735C00"
    on-secondary: "#FFFFFF"
    secondary-container: "#FED01B"
    on-secondary-container: "#231B00"
    tertiary: "#4B1C00"
    on-tertiary: "#FFFFFF"
    error: "#BA1A1A"
    on-error: "#FFFFFF"
    error-container: "#FFDAD6"
    on-error-container: "#93000A"
    background: "#FAF8FF"
    on-background: "#1A1B21"
    surface: "#FAF8FF"
    surface-dim: "#DAD9E1"
    surface-bright: "#FAF8FF"
    surface-container-lowest: "#FFFFFF"
    surface-container-low: "#F4F3FA"
    surface-container: "#EEEDF4"
    surface-container-high: "#E9E7EF"
    surface-container-highest: "#E3E1E9"
    on-surface: "#1A1B21"
    surface-variant: "#E1E1EF"
    on-surface-variant: "#444651"
    outline: "#757682"
    outline-variant: "#C5C5D3"
    inverse-surface: "#2F3036"
    inverse-on-surface: "#F1F0F7"
    inverse-primary: "#B6C4FF"
```

## Typography

Seluruh antarmuka menggunakan **Plus Jakarta Sans** untuk judul maupun teks isi agar tampil modern, geometris, dan mudah dipindai dalam bahasa Indonesia. **Red Hat Mono** digunakan secara terbatas untuk kode program studi, kuota numerik, atau nomor pengumuman.

```yaml
typography:
  display-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 48px
    fontWeight: 800
    lineHeight: 56px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 32px
    fontWeight: 800
    lineHeight: 40px
    letterSpacing: -0.25px
  display-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 36px
    fontWeight: 700
    lineHeight: 44px
    letterSpacing: -0.35px
  display-md-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 36px
    letterSpacing: -0.2px
  headline-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 30px
    fontWeight: 700
    lineHeight: 38px
    letterSpacing: -0.2px
  headline-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 24px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: -0.15px
  headline-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 20px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: 0px
  title-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 26px
    letterSpacing: 0px
  title-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 26px
    letterSpacing: 0px
  body-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0px
  body-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 12px
    fontWeight: 400
    lineHeight: 18px
    letterSpacing: 0.1px
  label-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.1px
  label-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.2px
  label-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.3px
  mono-sm:
    fontFamily: "Red Hat Mono"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 18px
    letterSpacing: 0px
```

## Layout & Spacing

Halaman desktop menggunakan kontainer terpusat selebar maksimal `1280px` (`max-w-7xl`) dengan grid 12 kolom dan jarak antar kolom `24px`. Ritme vertikal antar-seksi menggunakan jarak lega (`64px` hingga `80px`) dengan pergantian latar belakang halus antara `light-surface-container-lowest` (`#FFFFFF`) dan `light-surface-container-low` (`#F4F3FA`) agar setiap bagian halaman mudah dibedakan tanpa garis berlebih.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section-sm: 48px
  section-md: 64px
  section-lg: 80px
  page-margin: 32px
```

## Elevation & Depth

Hierarki visual mengandalkan **Tonal Layers** (perbedaan kontras antara `light-surface-container-lowest` dan `light-surface-container-low`) serta **Low-contrast Outlines** (`1px` menggunakan `light-outline-variant`). Kartu interaktif menggunakan bayangan ambient sangat halus saat *hover* dan menghindari bayangan berat atau efek kaca buram (*glassmorphism*).

## Shapes

Sudut membulat dirancang seimbang agar terasa modern dan rapi: kartu besar menggunakan `16px` (`rounded-lg`), tombol dan input menggunakan `10px` atau `12px` (`rounded-md`), dan lencana status menggunakan bentuk pil penuh (`rounded-full`).

```yaml
rounded:
  sm: 6px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  xl: 24px
  full: 9999px
```

## Motion & Micro-interaction

Transisi bersifat cepat, presisi, dan fungsional. Umpan balik *hover* pada tombol dan kartu berlangsung singkat tanpa animasi berulang atau efek melompat yang mengganggu pembacaan.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 240ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
```

## Voice & Content Strategy

- **Nada bicara**: Informatif, resmi namun hangat, dan mudah dipahami siswa SMA/SMK serta orang tua.
- **Kapitalisasi**: *Sentence case* untuk paragraf dan deskripsi; *Title Case* untuk judul bagian, nama program studi, dan label tombol aksi.
- **Label aksi**: Gunakan kata kerja atau frasa tujuan yang jelas, seperti **"Minat Daftar"**, **"Lihat Persyaratan"**, **"Jelajahi Program Studi"**, dan **"Baca Selengkapnya"**.
- **Format angka & tanggal**: Gunakan format Indonesia (`15 Juli 2026`, `1.200 Kursi`) dengan angka `tabular-nums` pada kuota dan tanggal tutup jalur seleksi.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Typography** → `@components/typography.html` — `typography-display`, `typography-body`, `typography-label`

## Do's and Don'ts

- **Do**: Gunakan `#1E3A8A` (`bg-biru-tua`) untuk identitas institusi (hero, blok visi-misi, footer) dengan teks `#FFFFFF` (`text-on-biru-tua`).
- **Do**: Gunakan `#FACC15` (`bg-kuning-aksen`) untuk tombol utama **"Minat Daftar"** dan penanda penting dengan teks `#1A1B21` (`text-on-kuning-aksen`).
- **Don't**: Jangan gunakan gradien ungu-biru, efek *glassmorphism* atau `backdrop-blur`, garis tepi `border-l-4` pada kartu, atau nomor urut dekoratif `01 / 02 / 03`.
- **Don't**: Jangan menumpuk kontainer bersarang lebih dari dua tingkat.
