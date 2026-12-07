<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class IsolasiAksesAdminSatpamTest extends TestCase
{
    use RefreshDatabase;

    private int $kampusA;
    private int $kampusB;
    private int $superAdmin;
    private int $adminA;
    private int $adminB;
    private int $adminLainKampus;
    private int $satpamA;
    private int $satpamB;
    private int $satpamLainKampus;

    protected function setUp(): void
    {
        parent::setUp();

        $this->kampusA = $this->buatKampus('Kampus A');
        $this->kampusB = $this->buatKampus('Kampus B');

        $this->superAdmin = DB::table('super_admin')->insertGetId([
            'nama' => 'Super Admin Tes',
            'email' => 'super-admin-isolasi@test.local',
            'password_hash' => 'test-hash',
        ], 'id_super_admin');

        $this->adminA = $this->buatAdmin(
            $this->kampusA,
            'Admin A',
            'admin-a-isolasi@test.local'
        );

        $this->adminB = $this->buatAdmin(
            $this->kampusA,
            'Admin B',
            'admin-b-isolasi@test.local'
        );

        $this->adminLainKampus = $this->buatAdmin(
            $this->kampusB,
            'Admin Kampus B',
            'admin-kampus-b-isolasi@test.local'
        );

        $this->satpamA = $this->buatSatpam(
            $this->kampusA,
            'Satpam A',
            'satpam-a-isolasi@test.local'
        );

        $this->satpamB = $this->buatSatpam(
            $this->kampusA,
            'Satpam B',
            'satpam-b-isolasi@test.local'
        );

        $this->satpamLainKampus = $this->buatSatpam(
            $this->kampusB,
            'Satpam Kampus B',
            'satpam-kampus-b-isolasi@test.local'
        );
    }

    private function buatKampus(string $nama): int
    {
        return DB::table('kampus')->insertGetId([
            'nama_kampus' => $nama,
            'alamat' => 'Alamat ' . $nama,
        ], 'id_kampus');
    }

    private function buatAdmin(int $kampus, string $nama, string $email): int
    {
        return DB::table('admin')->insertGetId([
            'id_kampus' => $kampus,
            'id_super_admin_pembuat' => $this->superAdmin,
            'nama' => $nama,
            'email' => $email,
            'password_hash' => 'test-hash',
            'status_aktif' => true,
        ], 'id_admin');
    }

    private function buatSatpam(int $kampus, string $nama, string $email): int
    {
        return DB::table('satpam')->insertGetId([
            'id_kampus' => $kampus,
            'nama' => $nama,
            'email' => $email,
            'password_hash' => 'test-hash',
            'status_aktif' => true,
        ], 'id_satpam');
    }

    private function sesiAdmin(int $id): array
    {
        return ['auth' => [
            'id' => $id,
            'role' => 'admin_kampus',
        ]];
    }

    private function sesiSatpam(int $id): array
    {
        return ['auth' => [
            'id' => $id,
            'role' => 'satpam',
        ]];
    }

    private function buatBarangAdmin(int $admin, int $kampus, string $nama = 'Barang Admin Tes'): int
    {
        return DB::table('barang_ditemukan')->insertGetId([
            'id_kampus' => $kampus,
            'sumber_penerimaan' => 'Langsung',
            'id_admin_validator' => null,
            'id_satpam' => null,
            'id_admin_penerima' => $admin,
            'nama_publik' => $nama,
            'kategori' => 'Elektronik',
            'deskripsi_publik' => 'Barang untuk pengujian akses.',
            'tanggal_ditemukan' => '2026-12-01',
            'lokasi_ditemukan' => 'Gedung A',
            'status' => 'Diterima Admin',
        ], 'id_barang');
    }

    private function buatBarangSatpam(int $satpam, int $kampus, string $nama = 'Barang Satpam Tes'): int
    {
        return DB::table('barang_ditemukan')->insertGetId([
            'id_kampus' => $kampus,
            'sumber_penerimaan' => 'Satpam',
            'id_admin_validator' => null,
            'id_satpam' => $satpam,
            'id_admin_penerima' => null,
            'nama_publik' => $nama,
            'kategori' => 'Elektronik',
            'deskripsi_publik' => 'Barang untuk pengujian akses.',
            'tanggal_ditemukan' => '2026-12-01',
            'lokasi_ditemukan' => 'Gedung A',
            'status' => 'Diterima Satpam',
        ], 'id_barang');
    }

    public function test_admin_satu_kampus_dapat_melihat_barang_penerimaan_langsung_bersama(): void
    {
        $barangA = $this->buatBarangAdmin(
            $this->adminA,
            $this->kampusA,
            'Barang Milik Admin A'
        );

        $barangB = $this->buatBarangAdmin(
            $this->adminB,
            $this->kampusA,
            'Barang Milik Admin B'
        );

        $this->buatBarangAdmin(
            $this->adminLainKampus,
            $this->kampusB,
            'Barang Rahasia Kampus B'
        );

        $response = $this->withSession($this->sesiAdmin($this->adminA))
            ->get(route('admin.barang-diterima.index'));

        $response->assertOk();
        $response->assertSee('Barang Milik Admin A');
        $response->assertSee('Barang Milik Admin B');
        $response->assertDontSee('Barang Rahasia Kampus B');

        $this->assertDatabaseHas('barang_ditemukan', [
            'id_barang' => $barangA,
            'id_kampus' => $this->kampusA,
        ]);

        $this->assertDatabaseHas('barang_ditemukan', [
            'id_barang' => $barangB,
            'id_kampus' => $this->kampusA,
        ]);
    }

    public function test_admin_satu_kampus_tidak_dapat_mengedit_barang_milik_admin_lain(): void
    {
        $barang = $this->buatBarangAdmin($this->adminA, $this->kampusA);

        $this->withSession($this->sesiAdmin($this->adminB))
            ->get(route('admin.barang-diterima.edit', $barang))
            ->assertNotFound();
    }

    public function test_admin_satu_kampus_tidak_dapat_memperbarui_barang_milik_admin_lain(): void
    {
        $nama = 'Barang Admin Tes';
        $barang = $this->buatBarangAdmin($this->adminA, $this->kampusA, $nama);

        $this->withSession($this->sesiAdmin($this->adminB))
            ->put(route('admin.barang-diterima.update', $barang), [
                'nama_publik' => 'Nama Diubah Tanpa Izin',
                'kategori' => 'Elektronik',
                'tanggal_ditemukan' => '2026-12-01',
                'lokasi_ditemukan' => 'Gedung A',
            ])
            ->assertNotFound();

        $this->assertDatabaseHas('barang_ditemukan', [
            'id_barang' => $barang,
            'nama_publik' => $nama,
        ]);
    }

    public function test_admin_kampus_lain_tidak_dapat_melihat_barang_penerimaan_langsung(): void
    {
        $barang = $this->buatBarangAdmin($this->adminA, $this->kampusA);

        $this->withSession($this->sesiAdmin($this->adminLainKampus))
            ->get(route('admin.barang-diterima.edit', $barang))
            ->assertNotFound();
    }

    public function test_admin_hanya_melihat_daftar_satpam_kampusnya(): void
    {
        $response = $this->withSession($this->sesiAdmin($this->adminA))
            ->get(route('admin.satpam.index'));

        $response->assertOk();
        $response->assertSee('Satpam A');
        $response->assertSee('Satpam B');
        $response->assertDontSee('Satpam Kampus B');
    }

    public function test_admin_tidak_dapat_mengakses_satpam_kampus_lain(): void
    {
        $this->withSession($this->sesiAdmin($this->adminA))
            ->get(route('admin.satpam.edit', $this->satpamLainKampus))
            ->assertNotFound();
    }

    public function test_satpam_hanya_melihat_barang_miliknya_sendiri(): void
    {
        $barangA = $this->buatBarangSatpam(
            $this->satpamA,
            $this->kampusA,
            'Barang Milik Satpam A'
        );

        $barangB = $this->buatBarangSatpam(
            $this->satpamB,
            $this->kampusA,
            'Barang Milik Satpam B'
        );

        $this->buatBarangSatpam(
            $this->satpamLainKampus,
            $this->kampusB,
            'Barang Milik Satpam Kampus B'
        );

        $response = $this->withSession($this->sesiSatpam($this->satpamA))
            ->get(route('satpam.barang-temuan.index'));

        $response->assertOk();
        $response->assertSee('Barang Milik Satpam A');
        $response->assertDontSee('Barang Milik Satpam B');
        $response->assertDontSee('Barang Milik Satpam Kampus B');

        $this->assertDatabaseHas('barang_ditemukan', [
            'id_barang' => $barangA,
            'id_satpam' => $this->satpamA,
        ]);

        $this->assertDatabaseHas('barang_ditemukan', [
            'id_barang' => $barangB,
            'id_satpam' => $this->satpamB,
        ]);
    }

    public function test_satpam_tidak_dapat_mengedit_barang_satpam_lain(): void
    {
        $barang = $this->buatBarangSatpam($this->satpamB, $this->kampusA);

        $this->withSession($this->sesiSatpam($this->satpamA))
            ->get(route('satpam.barang-temuan.edit', $barang))
            ->assertNotFound();
    }

    public function test_satpam_tidak_dapat_membuka_riwayat_satpam_lain(): void
    {
        $barang = $this->buatBarangSatpam($this->satpamB, $this->kampusA);

        $this->withSession($this->sesiSatpam($this->satpamA))
            ->get(route('satpam.riwayat-penerimaan.show', $barang))
            ->assertNotFound();
    }

    public function test_satpam_tidak_dapat_mengakses_pengelolaan_akun_satpam(): void
    {
        $this->withSession($this->sesiSatpam($this->satpamA))
            ->get(route('admin.satpam.index'))
            ->assertForbidden();
    }

    public function test_admin_tidak_dapat_mengakses_pengelolaan_akun_admin_lintas_kampus_super_admin(): void
    {
        $this->withSession($this->sesiAdmin($this->adminA))
            ->get(route('super-admin.admin-kampus.index'))
            ->assertForbidden();
    }

    public function test_satpam_kampus_lain_tidak_dapat_mengakses_barang_satpam(): void
    {
        $barang = $this->buatBarangSatpam($this->satpamA, $this->kampusA);

        $this->withSession($this->sesiSatpam($this->satpamLainKampus))
            ->get(route('satpam.barang-temuan.edit', $barang))
            ->assertNotFound();
    }


    private function buatFotoBarang(int $barang, string $path, bool $utama = false): int
    {
        return DB::table('foto_barang_ditemukan')->insertGetId([
            'id_barang' => $barang,
            'path_foto' => $path,
            'is_utama' => $utama,
            'urutan' => 0,
        ], 'id_foto');
    }

    public function test_admin_tidak_dapat_menghapus_barang_milik_admin_lain(): void
    {
        $barang = $this->buatBarangAdmin($this->adminB, $this->kampusA);

        $this->withSession($this->sesiAdmin($this->adminA))
            ->delete(route('admin.barang-diterima.destroy', $barang))
            ->assertNotFound();

        $this->assertDatabaseHas('barang_ditemukan', [
            'id_barang' => $barang,
            'id_admin_penerima' => $this->adminB,
        ]);
    }

    public function test_admin_tidak_dapat_menghapus_foto_barang_milik_admin_lain(): void
    {
        $barang = $this->buatBarangAdmin($this->adminB, $this->kampusA);
        $foto = $this->buatFotoBarang($barang, 'pengujian/admin-lain.jpg', true);

        $this->withSession($this->sesiAdmin($this->adminA))
            ->delete(route('admin.barang-diterima.foto.hapus', [
                'id' => $barang,
                'foto' => $foto,
            ]))
            ->assertNotFound();

        $this->assertDatabaseHas('foto_barang_ditemukan', [
            'id_foto' => $foto,
            'id_barang' => $barang,
            'is_utama' => true,
        ]);
    }

    public function test_admin_tidak_dapat_mengubah_foto_utama_barang_milik_admin_lain(): void
    {
        $barangMilikA = $this->buatBarangAdmin($this->adminA, $this->kampusA);
        $barangMilikB = $this->buatBarangAdmin($this->adminB, $this->kampusA);

        $fotoA = $this->buatFotoBarang($barangMilikA, 'pengujian/admin-a.jpg', true);
        $fotoB = $this->buatFotoBarang($barangMilikB, 'pengujian/admin-b.jpg', false);

        $this->withSession($this->sesiAdmin($this->adminA))
            ->post(route('admin.barang-diterima.foto.utama', [
                'id' => $barangMilikB,
                'foto' => $fotoB,
            ]))
            ->assertNotFound();

        $this->assertDatabaseHas('foto_barang_ditemukan', [
            'id_foto' => $fotoA,
            'is_utama' => true,
        ]);

        $this->assertDatabaseHas('foto_barang_ditemukan', [
            'id_foto' => $fotoB,
            'is_utama' => false,
        ]);
    }

    public function test_satpam_tidak_dapat_menghapus_barang_milik_satpam_lain(): void
    {
        $barang = $this->buatBarangSatpam($this->satpamB, $this->kampusA);

        $this->withSession($this->sesiSatpam($this->satpamA))
            ->delete(route('satpam.barang-temuan.destroy', $barang))
            ->assertNotFound();

        $this->assertDatabaseHas('barang_ditemukan', [
            'id_barang' => $barang,
            'id_satpam' => $this->satpamB,
        ]);
    }

    public function test_satpam_tidak_dapat_menghapus_foto_barang_milik_satpam_lain(): void
    {
        $barang = $this->buatBarangSatpam($this->satpamB, $this->kampusA);
        $foto = $this->buatFotoBarang($barang, 'pengujian/satpam-lain.jpg', true);

        $this->withSession($this->sesiSatpam($this->satpamA))
            ->delete(route('satpam.barang-temuan.foto.hapus', [
                'id' => $barang,
                'foto' => $foto,
            ]))
            ->assertNotFound();

        $this->assertDatabaseHas('foto_barang_ditemukan', [
            'id_foto' => $foto,
            'id_barang' => $barang,
            'is_utama' => true,
        ]);
    }

    public function test_satpam_tidak_dapat_mengubah_foto_utama_barang_milik_satpam_lain(): void
    {
        $barangMilikA = $this->buatBarangSatpam($this->satpamA, $this->kampusA);
        $barangMilikB = $this->buatBarangSatpam($this->satpamB, $this->kampusA);

        $fotoA = $this->buatFotoBarang($barangMilikA, 'pengujian/satpam-a.jpg', true);
        $fotoB = $this->buatFotoBarang($barangMilikB, 'pengujian/satpam-b.jpg', false);

        $this->withSession($this->sesiSatpam($this->satpamA))
            ->post(route('satpam.barang-temuan.foto.utama', [
                'id' => $barangMilikB,
                'foto' => $fotoB,
            ]))
            ->assertNotFound();

        $this->assertDatabaseHas('foto_barang_ditemukan', [
            'id_foto' => $fotoA,
            'is_utama' => true,
        ]);

        $this->assertDatabaseHas('foto_barang_ditemukan', [
            'id_foto' => $fotoB,
            'is_utama' => false,
        ]);
    }

    public function test_admin_nonaktif_tidak_dapat_mengakses_dashboard(): void
    {
        DB::table('admin')
            ->where('id_admin', $this->adminA)
            ->update(['status_aktif' => false]);

        $this->withSession($this->sesiAdmin($this->adminA))
            ->get(route('dashboard.admin'))
            ->assertRedirect(route('login'));

        $this->assertDatabaseHas('admin', [
            'id_admin' => $this->adminA,
            'status_aktif' => false,
        ]);
    }

    public function test_satpam_nonaktif_tidak_dapat_mengakses_dashboard(): void
    {
        DB::table('satpam')
            ->where('id_satpam', $this->satpamA)
            ->update(['status_aktif' => false]);

        $this->withSession($this->sesiSatpam($this->satpamA))
            ->get(route('dashboard.satpam'))
            ->assertRedirect(route('login'));

        $this->assertDatabaseHas('satpam', [
            'id_satpam' => $this->satpamA,
            'status_aktif' => false,
        ]);
    }
}
