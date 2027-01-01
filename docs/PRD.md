# PRD: Portal Penerimaan Mahasiswa Baru (PMB)

Project 25, UAS Praktik Web. Nama institusi: [Nama Kampus].

## 1. Latar belakang dan tujuan
Calon mahasiswa membutuhkan satu tempat untuk mengenal kampus, melihat jalur seleksi, dan menyampaikan minat. Panitia PMB membutuhkan halaman admin untuk mengelola informasi dan menindaklanjuti data peminat.

## 2. Pengguna dan hak akses

| Fitur | Pengunjung | Admin |
| --- | --- | --- |
| Melihat konten publik | Ya | Ya |
| Mengirim form minat | Ya | Ya |
| Mengelola konten dan jalur seleksi | Tidak | Ya |
| Melihat dan mengelola data minat | Tidak | Ya |

Tidak ada registrasi publik. Akun admin dibuat lewat seeder.

## 3. Fitur publik
- Beranda: hero, sambutan, berita, pengumuman, visi-misi, program studi, fasilitas, jalur seleksi, footer.
- Detail jalur seleksi: deskripsi, syarat, kuota, tanggal buka dan tutup.
- Form minat calon mahasiswa dengan pesan sukses dan pesan kesalahan.

## 4. Fitur admin
- Login dan logout.
- Dashboard: jumlah jalur aktif, total peminat, peminat berstatus baru.
- CRUD jalur seleksi, berita, pengumuman, program studi, dan fasilitas.
- Ubah sambutan dan visi-misi.
- Data minat: daftar, detail, ubah status, hapus.

## 5. Data

| Tabel | Kolom utama |
| --- | --- |
| users | name, email, password |
| admission_paths | name, slug, description, requirements, quota, open_date, close_date, is_active |
| inquiries | name, email, phone, school_origin, study_program_id, admission_path_id, message, status |
| study_programs | name, degree, description |
| news | title, slug, content, published_at |
| announcements | title, content, published_at |
| facilities | name, description, image_url |
| settings | key, value |

Relasi: satu jalur seleksi dan satu program studi dapat memiliki banyak data minat.

## 6. Aturan validasi
- Nama, email, nomor HP, asal sekolah, program studi, dan jalur wajib diisi.
- Email berformat benar. Nomor HP 9 sampai 15 digit. Pesan maksimal 1000 karakter.
- Kuota minimal 1. Tanggal tutup tidak boleh sebelum tanggal buka.
- Status data minat: baru, dihubungi, selesai.
- Jalur tidak aktif tidak tampil di publik.
- Form minat hanya menerima jalur yang aktif.

## 7. Kebutuhan nonfungsional
- Stack: Laravel 13, Blade, Tailwind CSS, Alpine.js. MySQL untuk lokal, PostgreSQL Supabase untuk online, hosting Vercel.
- Rapi pada lebar 360 px dan 1366 px.
- Keamanan: CSRF, password di-hash, pembatasan percobaan login, `.env` tidak diunggah.
- Data pribadi peminat hanya dapat diakses admin.
- Bahasa antarmuka: Indonesia.

## 8. Kriteria selesai
- [ ] Semua bagian beranda tampil dengan data dari database.
- [ ] CRUD jalur seleksi berjalan dan hasilnya tampil di publik.
- [ ] Form tervalidasi, tersimpan, dan muncul di admin.
- [ ] Halaman `/admin` tanpa login diarahkan ke `/login`.
- [ ] Tampilan rapi di 360 px dan 1366 px.
- [ ] Aplikasi online di Vercel dengan database Supabase.

## 9. Di luar cakupan
Pembayaran, ujian online, unggah berkas pendaftar, dan akun calon mahasiswa.
