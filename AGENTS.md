# AGENTS.md

Instruksi untuk agen AI yang mengerjakan Portal Penerimaan Mahasiswa Baru.

## Acuan
- Kebutuhan: `docs/PRD.md`
- Desain: folder `design/`
Jika desain dan PRD berbeda, ikuti PRD dan beri tahu saya.

## Stack
Laravel 13, Blade, Tailwind CSS, Alpine.js, Vite. MySQL (lokal), PostgreSQL Supabase (online), Vercel.

## Perintah
- `composer install` dan `npm install`
- `php artisan serve` dan `npm run dev`
- `php artisan migrate --seed`
- `php artisan test`
- `npm run build`

## Konvensi kode
- Controller di `app/Http/Controllers`, controller admin di subfolder `Admin/`.
- View memakai komponen Blade (`resources/views/components`).
- Nama tabel, kolom, class, dan variabel dalam bahasa Inggris. Teks antarmuka bahasa Indonesia.
- Gunakan Eloquent dan migration. Query harus jalan di MySQL dan PostgreSQL.
- Validasi semua input di server. Setiap form memakai `@csrf`.
- Tampilkan input pengguna dengan `{{ }}`, bukan `{!! !!}`.
- Semua route admin memakai middleware `auth`.
- Halaman harus rapi di lebar 360 px dan 1366 px.

## Larangan
- Jangan commit `.env`, API key, atau password.
- Jangan menjalankan `migrate:fresh` atau menghapus data tanpa persetujuan saya, terutama di Supabase.
- Jangan menambah paket baru tanpa menjelaskan alasannya.
- Jangan menambah fitur di luar PRD.

## Cara kerja
1. Jelaskan rencana singkat sebelum mengubah kode.
2. Kerjakan satu fitur dalam satu waktu.
3. Uji fitur tersebut, lalu sebutkan file yang berubah.
4. Jelaskan kode dengan bahasa sederhana, karena saya harus bisa menjelaskannya saat demo.
