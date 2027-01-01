<?php

namespace Database\Seeders;

use App\Models\AdmissionPath;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\Inquiry;
use App\Models\News;
use App\Models\Setting;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Isi data awal Portal PMB sesuai konten desain.
     * Aman dijalankan ulang karena memakai firstOrCreate / updateOrCreate.
     */
    public function run(): void
    {
        // Akun admin default (wajib diganti di produksi)
        User::query()->firstOrCreate(
            ['email' => 'admin.pmb@nusantara.ac.id'],
            [
                'name' => 'Rina Kartika',
                'password' => Hash::make('AdminPMB2026!'),
            ],
        );

        // Pengaturan umum kampus, sambutan pimpinan, dan visi-misi
        $settings = [
            'campus_name' => 'Universitas Nusantara',
            'academic_year' => '2026/2027',
            'campus_address' => 'Jl. Pendidikan Raya No. 88, Kota Bandung, Jawa Barat 40132.',
            'contact_email' => 'pmb@nusantara.ac.id',
            'contact_phone' => '(022) 555-0192',
            'contact_hours' => 'Senin–Jumat, 08.00–16.00 WIB',
            'hero_title' => 'Wujudkan Potensi Terbaikmu di Universitas Nusantara',
            'hero_subtitle' => 'Portal resmi pendaftaran calon mahasiswa baru untuk jenjang Sarjana dan Vokasi. Temukan jalur seleksi yang sesuai, jelajahi program studi terakreditasi unggul, dan raih peluang beasiswa penuh.',
            'rector_name' => 'Prof. Dr. Ir. Hendra Wijaya, M.Sc.',
            'rector_title' => 'Rektor Universitas Nusantara',
            'greeting_title' => 'Membangun Generasi Unggul, Adaptif, dan Berintegritas',
            'greeting_body' => "Selamat datang calon mahasiswa baru di Portal Penerimaan Mahasiswa Baru Universitas Nusantara. Kami berkomitmen menghadirkan ekosistem pembelajaran berbasis riset terapan, kolaborasi industri, serta pengembangan karakter kepemimpinan yang relevan dengan tantangan masa depan.\n\nMelalui berbagai pilihan jalur seleksi yang transparan dan dukungan beasiswa pendidikan, kami mengundang putra-putri terbaik dari seluruh Indonesia untuk bergabung dan bertumbuh bersama sivitas akademika kami.",
            'vision' => 'Menjadi perguruan tinggi rujukan di Asia Tenggara yang unggul dalam inovasi sains, teknologi, dan humaniora berlandaskan nilai kebangsaan.',
            'mission' => "Menyelenggarakan pendidikan tinggi bermutu tinggi yang adaptif terhadap perkembangan ilmu pengetahuan, teknologi digital, dan kebutuhan dunia kerja global.\nMengembangkan penelitian terapan dan inovasi yang memberikan solusi nyata bagi pembangunan berkelanjutan serta kemandirian industri nasional.\nMendorong pengabdian kepada masyarakat melalui pemberdayaan ekonomi daerah, literasi teknologi, dan peningkatan kualitas kesehatan masyarakat.\nMembangun tata kelola universitas yang transparan, akuntabel, inklusif, serta membuka akses pendidikan seluas-luasnya bagi mahasiswa berprestasi.",
        ];

        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        // Jalur seleksi
        $today = Carbon::today();
        $paths = [
            [
                'slug' => 'jalur-prestasi-akademik-snbp',
                'name' => 'Jalur Prestasi Akademik (SNBP)',
                'description' => "Jalur Prestasi Akademik (SNBP) merupakan skema seleksi penerimaan mahasiswa baru tingkat sarjana dan sarjana terapan yang menilai rekam jejak prestasi akademik siswa selama menempuh pendidikan menengah atas tanpa melalui ujian tulis.\n\nPenilaian dilakukan secara menyeluruh berdasarkan rata-rata nilai rapor seluruh mata pelajaran semester 1 sampai semester 5, kesesuaian mata pelajaran pendukung program studi yang dituju, serta prestasi akademik maupun non-akademik tingkat kabupaten/kota hingga internasional.",
                'requirements' => "Siswa SMA/SMK/MA kelas XII yang memiliki prestasi unggul dan terdaftar dalam Pangkalan Data Sekolah dan Siswa (PDSS).\nMemiliki Nomor Induk Siswa Nasional (NISN) yang valid dan akun portal seleksi nasional yang telah terverifikasi permanen.\nMasuk dalam kuota pemeringkatan siswa terbaik sekolah sesuai akreditasi sekolah (40% untuk akreditasi A, 25% untuk B, dan 5% untuk C).\nMelampirkan salinan rapor semester 1 hingga 5 yang telah disahkan oleh kepala sekolah beserta sertifikat prestasi (maksimal 3 prestasi terbaik, jika ada).\nMemenuhi syarat kesehatan khusus (bebas buta warna parsial/total) bagi pendaftar Fakultas Kedokteran, Teknik Elektro, dan Ilmu Gizi.",
                'quota' => 1250,
                'open_date' => $today->copy()->subDays(10)->toDateString(),
                'close_date' => $today->copy()->addDays(35)->toDateString(),
                'is_active' => true,
            ],
            [
                'slug' => 'jalur-ujian-tulis-snbt-utbk',
                'name' => 'Jalur Ujian Tulis (SNBT-UTBK)',
                'description' => "Seleksi nasional berbasis nilai Ujian Tulis Berbasis Komputer (UTBK) dan tes potensi skolastik.\n\nJalur ini terbuka bagi lulusan SMA/SMK/MA/sederajat yang ingin bersaing secara objektif melalui tes penalaran, literasi bahasa Indonesia dan Inggris, serta penalaran matematika.",
                'requirements' => "Lulusan SMA/SMK/MA/sederajat maksimal 3 tahun terakhir.\nMemiliki nilai UTBK yang diterbitkan panitia seleksi nasional.\nMemilih maksimal dua program studi sesuai ketentuan rumpun ilmu.\nSehat jasmani dan rohani untuk mengikuti kegiatan perkuliahan.",
                'quota' => 1800,
                'open_date' => $today->copy()->addDays(15)->toDateString(),
                'close_date' => $today->copy()->addDays(60)->toDateString(),
                'is_active' => true,
            ],
            [
                'slug' => 'jalur-seleksi-mandiri-nusantara',
                'name' => 'Jalur Seleksi Mandiri Nusantara',
                'description' => "Seleksi mandiri universitas melalui ujian daring terpadu serta jalur minat bakat dan beasiswa.\n\nDirancang untuk menjaring calon mahasiswa potensial di bidang akademik, kepemimpinan, seni, olahraga, maupun wirausaha muda.",
                'requirements' => "Lulusan SMA/SMK/MA atau siswa kelas XII tahun berjalan.\nMelengkapi formulir minat dan identitas sekolah asal.\nMengikuti ujian seleksi daring terpadu sesuai jadwal panitia.\nMenyiapkan bukti prestasi khusus apabila mendaftar skema minat bakat atau beasiswa.",
                'quota' => 950,
                'open_date' => $today->copy()->subDays(3)->toDateString(),
                'close_date' => $today->copy()->addDays(90)->toDateString(),
                'is_active' => true,
            ],
        ];

        $createdPaths = [];
        foreach ($paths as $pathData) {
            $createdPaths[$pathData['slug']] = AdmissionPath::query()->updateOrCreate(
                ['slug' => $pathData['slug']],
                $pathData,
            );
        }

        // Program studi
        $programs = [
            [
                'name' => 'Teknik Informatika',
                'degree' => 'S1',
                'description' => 'Fakultas Ilmu Komputer dengan fokus pada Kecerdasan Artifisial, Rekayasa Perangkat Lunak, dan Sistem Terdistribusi.',
            ],
            [
                'name' => 'Teknik Elektro',
                'degree' => 'S1',
                'description' => 'Fakultas Teknik dengan fokus pada Sistem Tenaga Terbarukan, Robotika, dan Otomasi Industri.',
            ],
            [
                'name' => 'Pendidikan Dokter',
                'degree' => 'S1',
                'description' => 'Fakultas Kedokteran yang terintegrasi dengan Rumah Sakit Pendidikan Tipe A dan laboratorium simulasi klinis.',
            ],
            [
                'name' => 'Ilmu Gizi & Kesehatan',
                'degree' => 'S1',
                'description' => 'Fakultas Ilmu Kesehatan dengan kurikulum nutrisi klinik, gizi olahraga, dan kesehatan masyarakat.',
            ],
            [
                'name' => 'Manajemen Bisnis Digital',
                'degree' => 'S1',
                'description' => 'Fakultas Ekonomi & Bisnis yang memadukan analisis keuangan, pemasaran digital, dan kewirausahaan.',
            ],
            [
                'name' => 'Akuntansi Sektor Publik',
                'degree' => 'D4',
                'description' => 'Sekolah Vokasi jenjang sarjana terapan dengan program magang industri terstruktur selama 2 semester.',
            ],
        ];

        $createdPrograms = [];
        foreach ($programs as $programData) {
            $createdPrograms[$programData['name']] = StudyProgram::query()->firstOrCreate(
                ['name' => $programData['name'], 'degree' => $programData['degree']],
                $programData,
            );
        }

        // Fasilitas
        $facilities = [
            [
                'name' => 'Perpustakaan Pusat & Ruang Belajar Digital',
                'description' => 'Akses 120.000+ koleksi cetak dan jurnal internasional daring, lengkap dengan ruang diskusi kelompok dan bilik belajar tenang 24 jam.',
                'image_url' => '/images/image_3.png',
            ],
            [
                'name' => 'Laboratorium Riset & Komputasi Terpadu',
                'description' => 'Dilengkapi perangkat komputasi performa tinggi, studio desain rekayasa, dan laboratorium pengujian terstandar nasional.',
                'image_url' => '/images/image_4.png',
            ],
            [
                'name' => 'Asrama Mahasiswa',
                'description' => 'Hunian aman di dalam area kampus bagi mahasiswa tahun pertama dari luar daerah.',
                'image_url' => null,
            ],
            [
                'name' => 'Gelanggang Olahraga & Seni',
                'description' => 'Lapangan indoor multifungsi, lintasan lari, dan auditorium pertunjukan mahasiswa.',
                'image_url' => null,
            ],
            [
                'name' => 'Klinik & Pusat Konseling',
                'description' => 'Layanan kesehatan primer, konsultasi psikologi, dan bimbingan karier mahasiswa.',
                'image_url' => null,
            ],
        ];

        foreach ($facilities as $facilityData) {
            Facility::query()->firstOrCreate(
                ['name' => $facilityData['name']],
                $facilityData,
            );
        }

        // Berita
        $newsItems = [
            [
                'slug' => 'kuota-beasiswa-nusantara-penuh-ditambah-250-kursi',
                'title' => 'Kuota Beasiswa Nusantara Penuh Ditambah 250 Kursi di Tahun 2026',
                'content' => "Program beasiswa pembebasan UKT penuh dan bantuan biaya hidup kini menjangkau lebih banyak calon mahasiswa berprestasi dari seluruh provinsi di Indonesia.\n\nPenambahan kuota 250 kursi ini difokuskan bagi pendaftar dari keluarga prasejahtera yang memiliki prestasi akademik maupun non-akademik tingkat daerah hingga nasional.",
                'published_at' => now()->subDays(5),
            ],
            [
                'slug' => 'tim-riset-mahasiswa-raih-medali-emas-inovasi-energi-bersih',
                'title' => 'Tim Riset Mahasiswa Raih Medali Emas Inovasi Energi Bersih Asia',
                'content' => "Karya sistem mikro-grid surya hemat biaya hasil kolaborasi lintas fakultas berhasil mengungguli 42 tim universitas mancanegara.\n\nInovasi ini dirancang untuk membantu elektrifikasi daerah terpencil dengan biaya pemeliharaan rendah dan pemantauan otomatis berbasis Internet of Things.",
                'published_at' => now()->subDays(12),
            ],
            [
                'slug' => 'pembukaan-program-studi-baru-sarjana-terapan-sains-data',
                'title' => 'Pembukaan Program Studi Baru Sarjana Terapan Sains Data',
                'content' => "Mulai semester gasal mendatang, calon mahasiswa dapat memilih program studi vokasi yang berfokus pada analitik data industri.\n\nKurikulum dirancang bersama mitra industri teknologi agar lulusan siap terjun sebagai analis data dan insinyur pembelajaran mesin.",
                'published_at' => now()->subDays(20),
            ],
        ];

        foreach ($newsItems as $newsData) {
            News::query()->updateOrCreate(
                ['slug' => $newsData['slug']],
                $newsData,
            );
        }

        // Pengumuman
        $announcements = [
            [
                'title' => 'Jadwal Verifikasi Berkas KIP-Kuliah dan Beasiswa Nusantara Gelombang I',
                'content' => 'Calon mahasiswa yang mengajukan Beasiswa Nusantara dan KIP-Kuliah diminta memastikan data diri dan dokumen pendukung sesuai ketentuan resmi panitia sebelum batas waktu penutupan gelombang.',
                'published_at' => now()->subDays(2),
            ],
            [
                'title' => 'Ketentuan Portofolio Khusus Pendaftar Program Studi Desain Komunikasi Visual',
                'content' => 'Panduan teknis format dan kriteria penilaian portofolio karya dapat diperoleh dengan menghubungi sekretariat PMB atau mengirimkan pertanyaan melalui formulir minat.',
                'published_at' => now()->subDays(7),
            ],
            [
                'title' => 'Panduan Layanan Informasi dan Jadwal Konsultasi Admisi Daring',
                'content' => 'Panitia PMB membuka sesi konsultasi langsung setiap hari Senin hingga Jumat pukul 08.00–16.00 WIB melalui telepon (022) 555-0192 dan email pmb@nusantara.ac.id.',
                'published_at' => now()->subDays(14),
            ],
            [
                'title' => 'Kalender Akademik dan Jadwal Daftar Ulang Mahasiswa Baru Tahun 2026/2027',
                'content' => 'Informasi lengkap mengenai kalender akademik semester gasal dan tahapan daftar ulang akan diumumkan bersamaan dengan hasil seleksi setiap jalur.',
                'published_at' => now()->subDays(22),
            ],
        ];

        foreach ($announcements as $announcementData) {
            Announcement::query()->firstOrCreate(
                ['title' => $announcementData['title']],
                $announcementData,
            );
        }

        // Contoh data minat pendaftar
        $inquiries = [
            [
                'name' => 'Nadia Kusuma Wardani',
                'email' => 'nadia.kusuma@email.com',
                'phone' => '081234567890',
                'school_origin' => 'SMAN 3 Bandung',
                'study_program_id' => $createdPrograms['Teknik Informatika']->id,
                'admission_path_id' => $createdPaths['jalur-prestasi-akademik-snbp']->id,
                'message' => 'Mohon informasi syarat sertifikat prestasi untuk pendaftaran jalur SNBP.',
                'status' => 'baru',
            ],
            [
                'name' => 'Bagas Pratama Putra',
                'email' => 'bagas.putra@email.com',
                'phone' => '081399881122',
                'school_origin' => 'SMAN 1 Yogyakarta',
                'study_program_id' => $createdPrograms['Pendidikan Dokter']->id,
                'admission_path_id' => $createdPaths['jalur-ujian-tulis-snbt-utbk']->id,
                'message' => 'Apakah ada syarat tes kesehatan khusus untuk Fakultas Kedokteran?',
                'status' => 'dihubungi',
            ],
            [
                'name' => 'Siti Aisyah Rahma',
                'email' => 'aisyah.rahma@email.com',
                'phone' => '085722334455',
                'school_origin' => 'MAN 2 Malang',
                'study_program_id' => $createdPrograms['Manajemen Bisnis Digital']->id,
                'admission_path_id' => $createdPaths['jalur-seleksi-mandiri-nusantara']->id,
                'message' => 'Saya berminat mendaftar sekaligus menanyakan beasiswa Nusantara.',
                'status' => 'selesai',
            ],
            [
                'name' => 'Dimas Aditya Nugroho',
                'email' => 'dimas.aditya@email.com',
                'phone' => '082177665544',
                'school_origin' => 'SMKN 1 Cimahi',
                'study_program_id' => $createdPrograms['Teknik Elektro']->id,
                'admission_path_id' => $createdPaths['jalur-prestasi-akademik-snbp']->id,
                'message' => 'Apakah lulusan SMK jurusan Mekatronika bisa mendaftar Teknik Elektro?',
                'status' => 'baru',
            ],
        ];

        foreach ($inquiries as $inquiryData) {
            Inquiry::query()->firstOrCreate(
                ['email' => $inquiryData['email'], 'admission_path_id' => $inquiryData['admission_path_id']],
                $inquiryData,
            );
        }
    }
}
