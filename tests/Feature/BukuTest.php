<?php

namespace Tests\Feature;

use App\Models\Buku;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Testing (Tahap 5 soal): CRUD, validasi, autentikasi, export PDF.
 * Jalankan:  php artisan test
 */
class BukuTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::create(['name' => 'Admin Uji', 'username' => 'admin', 'password' => 'admin123']);
    }

    private function dataBuku(array $ganti = []): array
    {
        return array_merge([
            'gambar'       => UploadedFile::fake()->image('sampul.jpg', 400, 600),
            'judul_buku'   => 'Laskar Pelangi',
            'penulis'      => 'Andrea Hirata',
            'penerbit'     => 'Bentang Pustaka',
            'tahun_terbit' => 2005,
            'kategori'     => 'Novel',
            'status'       => 'Tersedia',
            'stok'         => 3,
        ], $ganti);
    }

    private function buatBuku(array $ganti = []): Buku
    {
        return Buku::create(array_merge([
            'gambar' => 'images/buku/laskar-pelangi.jpg', 'judul_buku' => 'Buku Contoh', 'penulis' => 'Penulis',
            'penerbit' => 'Penerbit', 'tahun_terbit' => 2020, 'kategori' => 'Novel', 'status' => 'Tersedia', 'stok' => 2,
        ], $ganti));
    }

    // ----------------------------------------------------------------- publik

    public function test_halaman_publik_bisa_dibuka_tanpa_login(): void
    {
        $this->buatBuku(['judul_buku' => 'Bumi Manusia']);

        $this->get('/')->assertOk()->assertSee('Bumi Manusia')->assertSee('Rak Buku');
        $this->get('/buku/1')->assertOk()->assertSee('Bumi Manusia');
    }

    // ------------------------------------------------------------------ login

    public function test_tamu_tidak_bisa_membuka_halaman_admin(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/buku')->assertRedirect('/login');
        $this->get('/admin/laporan/unduh')->assertRedirect('/login');
    }

    public function test_login_berhasil_dengan_username_dan_password(): void
    {
        $this->admin();

        $this->post('/login', ['username' => 'admin', 'password' => 'admin123'])->assertRedirect('/admin');
        $this->get('/admin')->assertOk()->assertSee('Dashboard');
    }

    public function test_login_gagal_jika_password_salah(): void
    {
        $this->admin();

        $this->post('/login', ['username' => 'admin', 'password' => 'salah'])
            ->assertRedirect()->assertSessionHas('error');
        $this->assertGuest();
    }

    public function test_login_dengan_ingat_saya(): void
    {
        $this->admin();

        $this->post('/login', ['username' => 'admin', 'password' => 'admin123', 'ingat' => 1])->assertRedirect('/admin');
        $this->assertAuthenticated();
    }

    public function test_login_wajib_diisi(): void
    {
        $this->post('/login', [])->assertSessionHasErrors(['username', 'password']);
    }

    public function test_password_disimpan_dalam_bentuk_hash(): void
    {
        $user = $this->admin();

        $this->assertNotSame('admin123', $user->password);
        $this->assertTrue(Hash::check('admin123', $user->password));
    }

    public function test_logout(): void
    {
        $this->actingAs($this->admin())->post('/logout')->assertRedirect('/')->assertSessionHas('success');
        $this->assertGuest();
    }

    // ------------------------------------------------------------------- CRUD

    public function test_create_buku_dengan_upload_gambar(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin())
            ->post('/admin/buku', $this->dataBuku())
            ->assertRedirect('/admin/buku')
            ->assertSessionHas('success');

        $buku = Buku::first();
        $this->assertSame('Laskar Pelangi', $buku->judul_buku);
        Storage::disk('public')->assertExists($buku->gambar);
    }

    public function test_read_daftar_dan_detail_buku(): void
    {
        $buku = $this->buatBuku(['judul_buku' => 'Sapiens']);
        $this->actingAs($this->admin());

        $this->get('/admin/buku')->assertOk()->assertSee('Sapiens');
        $this->get('/admin/buku/' . $buku->id_buku)->assertOk()->assertSee('Sapiens');
    }

    public function test_update_buku_tanpa_dan_dengan_ganti_gambar(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());
        $this->post('/admin/buku', $this->dataBuku());
        $buku = Buku::first();
        $gambarLama = $buku->gambar;

        // tanpa mengganti gambar
        $this->put('/admin/buku/' . $buku->id_buku, $this->dataBuku(['gambar' => null, 'judul_buku' => 'Judul Baru']))
            ->assertRedirect('/admin/buku');
        $buku->refresh();
        $this->assertSame('Judul Baru', $buku->judul_buku);
        $this->assertSame($gambarLama, $buku->gambar);

        // dengan mengganti gambar: file lama dihapus
        $this->put('/admin/buku/' . $buku->id_buku, $this->dataBuku(['gambar' => UploadedFile::fake()->image('baru.png')]));
        $buku->refresh();
        $this->assertNotSame($gambarLama, $buku->gambar);
        Storage::disk('public')->assertMissing($gambarLama);
        Storage::disk('public')->assertExists($buku->gambar);
    }

    public function test_delete_buku_menghapus_data_dan_file(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());
        $this->post('/admin/buku', $this->dataBuku());
        $buku = Buku::first();

        $this->delete('/admin/buku/' . $buku->id_buku)->assertRedirect('/admin/buku');

        $this->assertDatabaseCount('books', 0);
        Storage::disk('public')->assertMissing($buku->gambar);
    }

    // -------------------------------------------------------------- validasi

    public function test_validasi_form_kosong(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/buku', [])
            ->assertSessionHasErrors(['gambar', 'judul_buku', 'penulis', 'penerbit', 'tahun_terbit', 'kategori', 'status', 'stok']);

        $this->assertDatabaseCount('books', 0);
    }

    public function test_validasi_format_input(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/buku', $this->dataBuku([
                'gambar'       => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
                'tahun_terbit' => 'abcd',
                'stok'         => -5,
                'status'       => 'Hilang',
            ]))
            ->assertSessionHasErrors(['gambar', 'tahun_terbit', 'stok', 'status']);
    }

    public function test_validasi_gambar_maksimal_2mb(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/buku', $this->dataBuku(['gambar' => UploadedFile::fake()->image('besar.jpg')->size(3000)]))
            ->assertSessionHasErrors('gambar');
    }

    // ------------------------------------------------------------ export PDF

    public function test_export_pdf_cetak_dan_unduh(): void
    {
        $this->buatBuku();
        $this->actingAs($this->admin());

        $cetak = $this->get('/admin/laporan/cetak')->assertOk();
        $this->assertStringContainsString('application/pdf', $cetak->headers->get('content-type'));
        $this->assertStringStartsWith('%PDF', $cetak->getContent());

        $unduh = $this->get('/admin/laporan/unduh')->assertOk();
        $this->assertStringContainsString('attachment', $unduh->headers->get('content-disposition'));
    }
}
