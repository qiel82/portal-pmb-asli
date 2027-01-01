<?php

namespace Tests\Feature;

use App\Models\AdmissionPath;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\Inquiry;
use App\Models\News;
use App\Models\Setting;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PmbPortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_home_page_displays_all_sections_and_only_active_paths(): void
    {
        AdmissionPath::query()->create([
            'name' => 'Jalur Rahasia Nonaktif',
            'slug' => 'jalur-rahasia-nonaktif',
            'description' => 'Tidak boleh tampil di publik.',
            'requirements' => 'Syarat.',
            'quota' => 100,
            'open_date' => now()->toDateString(),
            'close_date' => now()->addDays(10)->toDateString(),
            'is_active' => false,
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Jalur Prestasi Akademik (SNBP)');
        $response->assertSee('Teknik Informatika');
        $response->assertSee('Perpustakaan Pusat');
        $response->assertSee('Kuota Beasiswa Nusantara Penuh Ditambah 250 Kursi');
        $response->assertSee('Jadwal Verifikasi Berkas KIP-Kuliah');
        $response->assertSee('Visi & Misi Universitas');
        $response->assertDontSee('Jalur Rahasia Nonaktif');
    }

    public function test_detail_page_returns_404_for_inactive_path(): void
    {
        $inactive = AdmissionPath::query()->create([
            'name' => 'Jalur Nonaktif',
            'slug' => 'jalur-nonaktif',
            'description' => 'Nonaktif.',
            'requirements' => 'Syarat.',
            'quota' => 50,
            'open_date' => now()->toDateString(),
            'close_date' => now()->addDays(10)->toDateString(),
            'is_active' => false,
        ]);

        $this->get('/jalur/' . $inactive->slug)->assertNotFound();

        $active = AdmissionPath::query()->active()->firstOrFail();
        $this->get('/jalur/' . $active->slug)
            ->assertOk()
            ->assertSee($active->name);
    }

    public function test_inquiry_form_validates_rules_and_saves_valid_submission(): void
    {
        $program = StudyProgram::query()->firstOrFail();
        $activePath = AdmissionPath::query()->active()->firstOrFail();
        $inactivePath = AdmissionPath::query()->create([
            'name' => 'Jalur Ditutup Admin',
            'slug' => 'jalur-ditutup-admin',
            'description' => 'Nonaktif.',
            'requirements' => 'Syarat.',
            'quota' => 20,
            'open_date' => now()->toDateString(),
            'close_date' => now()->addDays(5)->toDateString(),
            'is_active' => false,
        ]);

        // Tolak nomor HP terlalu pendek, pesan > 1000 karakter, dan jalur tidak aktif
        $this->post('/minat-daftar', [
            'name' => 'Calon Uji',
            'email' => 'calon@example.com',
            'phone' => '12345',
            'school_origin' => 'SMAN 1 Uji',
            'study_program_id' => $program->id,
            'admission_path_id' => $inactivePath->id,
            'message' => str_repeat('a', 1001),
        ])->assertSessionHasErrors(['phone', 'admission_path_id', 'message']);

        // Terima data valid
        $this->post('/minat-daftar', [
            'name' => 'Calon Mahasiswa Baru',
            'email' => 'mahasiswa.baru@example.com',
            'phone' => '0812-3456-7890',
            'school_origin' => 'SMAN 2 Bandung',
            'study_program_id' => $program->id,
            'admission_path_id' => $activePath->id,
            'message' => 'Saya ingin menanyakan jadwal pendaftaran.',
        ])->assertRedirect('/minat-daftar')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('inquiries', [
            'email' => 'mahasiswa.baru@example.com',
            'phone' => '081234567890',
            'status' => 'baru',
        ]);
    }

    public function test_admin_routes_redirect_guests_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/admission-paths')->assertRedirect('/login');
        $this->get('/admin/inquiries')->assertRedirect('/login');
    }

    public function test_admin_login_and_logout_flow(): void
    {
        $this->post('/login', [
            'email' => 'admin.pmb@nusantara.ac.id',
            'password' => 'salah',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->post('/login', [
            'email' => 'admin.pmb@nusantara.ac.id',
            'password' => 'AdminPMB2026!',
        ])->assertRedirect('/admin');

        $this->assertAuthenticated();

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_admin_can_manage_admission_paths_and_inquiries(): void
    {
        $admin = User::query()->where('email', 'admin.pmb@nusantara.ac.id')->firstOrFail();

        // Dashboard
        $this->actingAs($admin)->get('/admin')
            ->assertOk()
            ->assertSee('Dashboard Ringkasan PMB');

        // Validasi kuota minimal 1 & tanggal tutup >= tanggal buka
        $this->actingAs($admin)->post('/admin/admission-paths', [
            'name' => 'Jalur Tidak Valid',
            'description' => 'Deskripsi uji.',
            'requirements' => 'Syarat uji.',
            'quota' => 0,
            'open_date' => '2026-06-10',
            'close_date' => '2026-06-01',
            'is_active' => 1,
        ])->assertSessionHasErrors(['quota', 'close_date']);

        // Tambah jalur valid
        $this->actingAs($admin)->post('/admin/admission-paths', [
            'name' => 'Jalur Beasiswa Unggulan',
            'description' => 'Seleksi beasiswa penuh.',
            'requirements' => "Nilai rapor minimal 85\nSurat rekomendasi sekolah",
            'quota' => 150,
            'open_date' => now()->subDay()->toDateString(),
            'close_date' => now()->addDays(20)->toDateString(),
            'is_active' => 1,
        ])->assertRedirect('/admin/admission-paths');

        $this->get('/')->assertSee('Jalur Beasiswa Unggulan');

        $path = AdmissionPath::query()->where('name', 'Jalur Beasiswa Unggulan')->firstOrFail();
        $this->actingAs($admin)->delete("/admin/admission-paths/{$path->id}")
            ->assertRedirect('/admin/admission-paths');
        $this->assertDatabaseMissing('admission_paths', ['id' => $path->id]);

        // Ubah status & hapus inquiry
        $inquiry = Inquiry::query()->firstOrFail();
        $this->actingAs($admin)->get("/admin/inquiries/{$inquiry->id}")->assertOk();
        $this->actingAs($admin)->patch("/admin/inquiries/{$inquiry->id}/status", [
            'status' => 'selesai',
        ])->assertSessionHas('success');
        $this->assertEquals('selesai', $inquiry->fresh()->status);

        $this->actingAs($admin)->delete("/admin/inquiries/{$inquiry->id}")
            ->assertRedirect('/admin/inquiries');
        $this->assertDatabaseMissing('inquiries', ['id' => $inquiry->id]);
    }

    public function test_admin_can_manage_content_and_settings(): void
    {
        $admin = User::query()->where('email', 'admin.pmb@nusantara.ac.id')->firstOrFail();

        // Program studi
        $this->actingAs($admin)->post('/admin/study-programs', [
            'name' => 'Sains Data',
            'degree' => 'D4',
            'description' => 'Analitik data industri.',
        ])->assertRedirect('/admin/study-programs');
        $program = StudyProgram::query()->where('name', 'Sains Data')->firstOrFail();
        $this->assertDatabaseHas('study_programs', ['id' => $program->id]);

        // Fasilitas
        $this->actingAs($admin)->post('/admin/facilities', [
            'name' => 'Studio Multimedia',
            'description' => 'Ruang produksi audio visual.',
            'image_url' => '/images/image_3.png',
        ])->assertRedirect('/admin/facilities');
        $this->assertDatabaseHas('facilities', ['name' => 'Studio Multimedia']);

        // Berita
        $this->actingAs($admin)->post('/admin/news', [
            'title' => 'Berita Uji Portal PMB',
            'content' => 'Isi berita uji.',
            'published_at' => now()->toDateString(),
        ])->assertRedirect('/admin/news');
        $this->assertDatabaseHas('news', ['title' => 'Berita Uji Portal PMB']);

        // Pengumuman
        $this->actingAs($admin)->post('/admin/announcements', [
            'title' => 'Pengumuman Uji Portal PMB',
            'content' => 'Isi pengumuman uji.',
            'published_at' => now()->toDateString(),
        ])->assertRedirect('/admin/announcements');
        $this->assertDatabaseHas('announcements', ['title' => 'Pengumuman Uji Portal PMB']);

        // Settings
        $this->actingAs($admin)->put('/admin/settings', [
            'campus_name' => 'Universitas Nusantara',
            'academic_year' => '2026/2027',
            'campus_address' => 'Jl. Pendidikan Raya No. 88',
            'contact_email' => 'pmb@nusantara.ac.id',
            'contact_phone' => '(022) 555-0192',
            'contact_hours' => 'Senin–Jumat, 08.00–16.00 WIB',
            'hero_title' => 'Judul Hero Baru',
            'hero_subtitle' => 'Subjudul Hero Baru',
            'rector_name' => 'Prof. Hendra',
            'rector_title' => 'Rektor',
            'greeting_title' => 'Sambutan Diperbarui',
            'greeting_body' => 'Isi sambutan baru.',
            'vision' => 'Visi baru kampus.',
            'mission' => "Misi pertama\nMisi kedua",
        ])->assertRedirect('/admin/settings');

        $this->assertSame('Sambutan Diperbarui', Setting::getValue('greeting_title'));
        $this->get('/')->assertSee('Sambutan Diperbarui')->assertSee('Visi baru kampus.');

        // Pastikan model lain terhitung & query bersih
        $this->assertGreaterThan(0, News::query()->count());
        $this->assertGreaterThan(0, Announcement::query()->count());
        $this->assertGreaterThan(0, Facility::query()->count());
    }
}
