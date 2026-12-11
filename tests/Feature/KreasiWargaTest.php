<?php

namespace Tests\Feature;

use Database\Seeders\KreasiWargaLombaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class KreasiWargaTest extends TestCase
{
    use RefreshDatabase;

    private string $uploads;

    protected function setUp(): void
    {
        parent::setUp();
        $this->uploads = sys_get_temp_dir().'/kw-uploads-'.uniqid();
        config(['kreasiwarga.upload_path' => $this->uploads]);
        $this->seed(KreasiWargaLombaSeeder::class);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->uploads);
        parent::tearDown();
    }

    private function user(string $role = 'peserta', string $email = 'sari@example.com'): int
    {
        return DB::table('pengguna')->insertGetId([
            'nama_depan' => 'Sari', 'nama_belakang' => 'Wulandari', 'email' => $email,
            'password_hash' => Hash::make('rahasia123'), 'role' => $role, 'gender' => 'Perempuan',
            'tanggal_lahir' => '1998-04-17', 'dibuat_pada' => now(),
        ]);
    }

    private function registration(int $userId, string $code = 'lingkunganku-bersih', string $status = 'Terdaftar'): int
    {
        return DB::table('pendaftaran')->insertGetId([
            'pengguna_id' => $userId, 'lomba_id' => DB::table('lomba')->where('kode', $code)->value('id'),
            'nama_peserta' => 'Sari', 'tipe_tim' => 'Individu', 'nomor_induk' => '', 'asal' => 'RT 03 / RW 05',
            'email' => 'sari@example.com', 'whatsapp' => '081234567890', 'tahap' => 'terbuka',
            'status' => $status, 'dibuat_pada' => now(),
        ]);
    }

    public function test_public_pages_render_with_new_branding(): void
    {
        $this->get('/')->assertOk()->assertSee('KreasiWarga')->assertSee('Lingkunganku Bersih')->assertDontSee('Kemenham');
        $this->get('/kompetisi')->assertOk()->assertSee('Semangat Gotong Royong');
        $this->get('/kompetisi?q=pesta')->assertOk()->assertSee('Pesta Rakyat')->assertDontSee('Gotong Royong RW');
        $this->get('/kompetisi/gotong-royong')->assertOk()->assertSee('Ketentuan lomba')->assertSee('Masuk &amp; daftar', false);
        $this->get('/kompetisi/tidak-ada')->assertNotFound();
        $this->get('/masuk')->assertOk();
        $this->get('/daftar-akun')->assertOk();
        $this->get('/admin/masuk')->assertOk();
    }

    public function test_legacy_notification_url_stays_unavailable(): void
    {
        $this->get('/notifikasi')->assertNotFound();
    }

    public function test_participant_pages_require_login(): void
    {
        foreach (['/dashboard', '/kompetisi-saya', '/kirim-karya', '/karya', '/akun/notifikasi', '/profil', '/lomba/gotong-royong/daftar'] as $url) {
            $this->get($url)->assertRedirect();
        }
        $this->get('/dashboard')->assertRedirect(route('login', ['next' => '/dashboard']));
    }

    public function test_participant_pages_render_and_show_revision_note(): void
    {
        $id = $this->user();
        $reg = $this->registration($id, 'lingkunganku-bersih', 'Perlu revisi');
        DB::table('pendaftaran')->where('id', $reg)->update(['catatan_admin' => 'Resolusi terlalu rendah']);
        DB::table('karya')->insert(['pendaftaran_id' => $reg, 'judul' => 'Tanam Satu', 'file_pdf' => str_repeat('a', 32).'.png', 'dikirim_pada' => now()]);
        DB::table('notifikasi')->insert(['pengguna_id' => $id, 'pesan' => 'Halo notifikasi', 'dibuat_pada' => now()]);

        $s = $this->withSession(['uid' => $id]);
        $s->get('/dashboard')->assertOk()->assertSee('perlu revisi')->assertSee('Halo notifikasi');
        $s->get('/kompetisi-saya')->assertOk()->assertSee('Resolusi terlalu rendah');
        $s->get('/kompetisi-saya?filter=selesai')->assertOk()->assertDontSee('Resolusi terlalu rendah');
        $s->get('/kirim-karya')->assertOk()->assertSee('Pesta Rakyat');
        $s->get('/karya')->assertOk()->assertSee('Tanam Satu')->assertSee('Kirim revisi');
        $s->get('/akun/notifikasi')->assertOk()->assertSee('Tandai semua dibaca');
        $s->get('/profil')->assertOk()->assertSee('Ubah kata sandi');
    }

    public function test_registration_then_poster_upload_flow(): void
    {
        $id = $this->user();
        $s = $this->withSession(['uid' => $id]);

        $s->post('/lomba/gotong-royong/daftar', [
            'tim' => 'individu', 'peserta' => 'Sari', 'asal' => 'RT 03 / RW 05',
            'email' => 'sari@example.com', 'wa' => '0812 3456 7890', 'setuju' => '1',
        ])->assertRedirect(route('work.show', 'gotong-royong'));
        $this->assertDatabaseHas('pendaftaran', ['pengguna_id' => $id, 'status' => 'Terdaftar']);

        // satu akun boleh ikut lebih dari satu lomba
        $s->post('/lomba/pesta-rakyat/daftar', [
            'tim' => 'individu', 'peserta' => 'Sari', 'asal' => 'RT 03 / RW 05',
            'email' => 'sari@example.com', 'wa' => '081234567890', 'setuju' => '1',
        ])->assertRedirect();
        $this->assertSame(2, DB::table('pendaftaran')->count());

        $s->get('/lomba/gotong-royong/unggah')->assertOk()->assertSee('Kebijakan AI');

        $s->post('/lomba/gotong-royong/unggah', ['judul' => 'Atap Kita', 'setuju' => '1'])->assertSessionHasErrors('poster');
        $s->post('/lomba/gotong-royong/unggah', ['judul' => 'Atap Kita', 'setuju' => '1', 'poster' => UploadedFile::fake()->create('x.docx', 10)])->assertSessionHasErrors('poster');

        $s->post('/lomba/gotong-royong/unggah', [
            'judul' => 'Atap Kita', 'setuju' => '1', 'poster' => UploadedFile::fake()->image('poster.png'),
        ])->assertRedirect(route('submissions'));

        $this->assertDatabaseHas('karya', ['judul' => 'Atap Kita']);
        $this->assertDatabaseHas('pendaftaran', ['status' => 'Karya terkirim', 'tahap' => 'terkirim']);

        $reg = DB::table('pendaftaran')->where('lomba_id', DB::table('lomba')->where('kode', 'gotong-royong')->value('id'))->first();
        $s->get(route('files.download', [$reg->id, 'poster']))->assertOk()->assertHeader('X-Content-Type-Options', 'nosniff');

        // setelah terkirim, unggah ulang ditolak sampai panitia minta revisi
        $s->post('/lomba/gotong-royong/unggah', ['judul' => 'Lagi', 'setuju' => '1', 'poster' => UploadedFile::fake()->image('b.png')])->assertForbidden();
    }

    public function test_participant_cannot_open_another_participants_file(): void
    {
        $owner = $this->user('peserta', 'a@example.com');
        $other = $this->user('peserta', 'b@example.com');
        $reg = $this->registration($owner);
        File::ensureDirectoryExists($this->uploads);
        $name = str_repeat('b', 32).'.png';
        file_put_contents($this->uploads.'/'.$name, 'x');
        DB::table('karya')->insert(['pendaftaran_id' => $reg, 'judul' => 'K', 'file_pdf' => $name, 'dikirim_pada' => now()]);

        $this->withSession(['uid' => $owner])->get(route('files.download', [$reg, 'poster']))->assertOk();
        $this->withSession(['uid' => $other])->get(route('files.download', [$reg, 'poster']))->assertNotFound();
    }

    public function test_password_change_requires_current_password(): void
    {
        $id = $this->user();
        $s = $this->withSession(['uid' => $id]);

        $s->post('/profil/kata-sandi', ['password_lama' => 'salah', 'password_baru' => 'baru12345', 'password_baru_confirmation' => 'baru12345'])
            ->assertSessionHasErrors('password_lama');
        $s->post('/profil/kata-sandi', ['password_lama' => 'rahasia123', 'password_baru' => 'baru12345', 'password_baru_confirmation' => 'baru12345'])
            ->assertRedirect(route('profile'));
        $this->assertTrue(Hash::check('baru12345', DB::table('pengguna')->where('id', $id)->value('password_hash')));
    }

    public function test_marking_notifications_read_only_affects_current_participant(): void
    {
        $a = $this->user('peserta', 'a@example.com');
        $b = $this->user('peserta', 'b@example.com');
        DB::table('notifikasi')->insert([
            ['pengguna_id' => $a, 'pesan' => 'A', 'dibuat_pada' => now()],
            ['pengguna_id' => $b, 'pesan' => 'B', 'dibuat_pada' => now()],
        ]);

        $this->withSession(['uid' => $a])->post('/notifikasi/baca')->assertRedirect(route('account.notifications'));
        $this->assertDatabaseHas('notifikasi', ['pengguna_id' => $a, 'dibaca' => 1]);
        $this->assertDatabaseHas('notifikasi', ['pengguna_id' => $b, 'dibaca' => 0]);
    }

    public function test_admin_area_is_guarded_and_can_review(): void
    {
        $this->get('/admin/dashboard')->assertRedirect(route('admin.login'));

        $participant = $this->user();
        $reg = $this->registration($participant, 'lingkunganku-bersih', 'Karya terkirim');
        $admin = $this->user('admin', 'admin@example.com');
        $s = $this->withSession(['admin_id' => $admin, 'admin' => 'Admin', 'email' => 'admin@example.com']);

        $s->get('/admin/dashboard')->assertOk()->assertSee('Daftar pendaftaran');
        $s->get('/admin/notifikasi')->assertOk();
        $s->get('/admin/profil')->assertOk();
        $s->get('/admin/tinjau/'.$reg)->assertOk()->assertSee('Hasil tinjauan');
        $s->post('/admin/tinjau/'.$reg, ['status' => 'Perlu revisi', 'catatan' => 'Naikkan resolusi'])
            ->assertRedirect(route('admin.review', $reg));
        $this->assertDatabaseHas('pendaftaran', ['id' => $reg, 'status' => 'Perlu revisi', 'tahap' => 'terbuka']);
        $this->assertDatabaseHas('notifikasi', ['pengguna_id' => $participant]);
    }

    public function test_login_and_signup_validate_input(): void
    {
        $this->post('/masuk', ['email' => 'x@example.com', 'password' => 'salah'])->assertSessionHasErrors('email');
        $this->post('/daftar-akun', ['email' => 'bukan-email'])->assertSessionHasErrors(['first_name', 'email', 'password']);
        $this->post('/daftar-akun', [
            'first_name' => 'Budi', 'email' => 'budi@example.com', 'password' => 'rahasia123',
            'gender' => 'Laki-laki', 'birth_date' => '1990-01-01',
        ])->assertRedirect();
        $this->assertDatabaseHas('pengguna', ['email' => 'budi@example.com', 'role' => 'peserta']);
    }

    private function verifiedImageWork(int $userId, string $code = 'lingkunganku-bersih'): array
    {
        $reg = $this->registration($userId, $code, 'Diverifikasi');
        File::ensureDirectoryExists($this->uploads);
        $name = bin2hex(random_bytes(16)).'.png';
        $fake = UploadedFile::fake()->image('p.png');
        copy($fake->getPathname(), $this->uploads.'/'.$name);
        $work = DB::table('karya')->insertGetId(['pendaftaran_id' => $reg, 'judul' => 'Tanam Satu', 'file_pdf' => $name, 'dikirim_pada' => now()]);

        return [$reg, $work];
    }

    public function test_gallery_only_shows_works_picked_by_admin(): void
    {
        $id = $this->user();
        [, $work] = $this->verifiedImageWork($id);

        $this->get('/galeri')->assertOk()->assertDontSee('Tanam Satu');
        $this->get('/galeri/'.$work)->assertNotFound();
        $this->get('/galeri/'.$work.'/gambar')->assertNotFound();

        DB::table('karya')->where('id', $work)->update(['tampil_galeri' => 1, 'peringkat' => 'Juara 1']);

        $this->get('/galeri')->assertOk()->assertSee('Tanam Satu')->assertSee('Juara 1');
        $this->get('/galeri/'.$work)->assertOk()->assertSee('Tanam Satu');
        $this->get('/galeri/'.$work.'/gambar')->assertOk()->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->get('/')->assertOk()->assertSee('Dinding karya warga')->assertSee('Tanam Satu');
        $this->get('/galeri?lomba=pesta-rakyat')->assertOk()->assertDontSee('Tanam Satu');
    }

    public function test_unverified_work_never_appears_in_gallery_even_if_flagged(): void
    {
        $id = $this->user();
        [$reg, $work] = $this->verifiedImageWork($id);
        DB::table('karya')->where('id', $work)->update(['tampil_galeri' => 1]);
        DB::table('pendaftaran')->where('id', $reg)->update(['status' => 'Perlu revisi']);

        $this->get('/galeri/'.$work.'/gambar')->assertNotFound();
        $this->get('/galeri')->assertDontSee('Tanam Satu');
    }

    public function test_admin_manages_gallery_and_announcements(): void
    {
        $participant = $this->user();
        [, $work] = $this->verifiedImageWork($participant);
        $admin = $this->user('admin', 'admin@example.com');
        $s = $this->withSession(['admin_id' => $admin, 'admin' => 'Panitia', 'email' => 'admin@example.com']);

        $s->get('/admin/galeri')->assertOk()->assertSee('Tanam Satu');
        $s->post('/admin/galeri/'.$work, ['tampil' => '1', 'peringkat' => 'Juara 2'])->assertSessionHas('success');
        $this->assertDatabaseHas('karya', ['id' => $work, 'tampil_galeri' => 1, 'peringkat' => 'Juara 2']);

        $s->get('/admin/pengumuman')->assertOk();
        $s->post('/admin/pengumuman', ['judul' => 'Tenggat diperpanjang', 'isi' => 'Hingga 20 Desember.', 'kategori' => 'jadwal', 'dipublikasi' => '1', 'disematkan' => '1'])
            ->assertRedirect(route('admin.announcements'));
        $this->assertDatabaseHas('pengumuman', ['judul' => 'Tenggat diperpanjang', 'penulis' => 'Panitia']);
        $this->assertDatabaseHas('notifikasi', ['pengguna_id' => $participant, 'pesan' => 'Pengumuman baru: Tenggat diperpanjang']);

        $id = DB::table('pengumuman')->value('id');
        $s->get('/admin/pengumuman/'.$id.'/ubah')->assertOk()->assertSee('Ubah pengumuman');
        $s->post('/admin/pengumuman', ['judul' => '', 'isi' => 'x', 'kategori' => 'salah'])->assertSessionHasErrors(['judul', 'kategori']);

        $this->get('/pengumuman')->assertOk()->assertSee('Tenggat diperpanjang')->assertSee('Disematkan');
        $this->get('/pengumuman?kategori=hasil')->assertOk()->assertDontSee('Tenggat diperpanjang');
        $this->get('/')->assertOk()->assertSee('Tenggat diperpanjang');

        $s->post('/admin/pengumuman/'.$id.'/hapus')->assertRedirect();
        $this->assertDatabaseMissing('pengumuman', ['id' => $id]);
    }

    public function test_admin_cannot_put_unverified_or_pdf_work_in_gallery(): void
    {
        $participant = $this->user();
        $reg = $this->registration($participant, 'lingkunganku-bersih', 'Karya terkirim');
        $work = DB::table('karya')->insertGetId(['pendaftaran_id' => $reg, 'judul' => 'Belum', 'file_pdf' => str_repeat('c', 32).'.png', 'dikirim_pada' => now()]);
        $this->post('/admin/galeri/'.$work, ['tampil' => '1'])->assertRedirect(route('admin.login'));

        $admin = $this->user('admin', 'admin@example.com');
        $s = $this->withSession(['admin_id' => $admin, 'admin' => 'Panitia']);

        $s->post('/admin/galeri/'.$work, ['tampil' => '1'])->assertSessionHas('error');
        $this->assertDatabaseHas('karya', ['id' => $work, 'tampil_galeri' => 0]);
    }

    public function test_announcements_page_adapts_layout_for_logged_in_participant(): void
    {
        $id = $this->user();
        DB::table('pengumuman')->insert(['judul' => 'Pameran poster', 'isi' => 'Minggu pagi.', 'kategori' => 'umum', 'dibuat_pada' => now()]);

        $this->get('/pengumuman')->assertOk()->assertSee('Pameran poster')->assertDontSee('Menu peserta');
        $this->withSession(['uid' => $id])->get('/pengumuman')->assertOk()->assertSee('Pameran poster')->assertSee('Menu peserta');
    }
}
