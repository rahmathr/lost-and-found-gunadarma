<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class RelasiLaporanKlaimTest extends TestCase
{
    use RefreshDatabase;

    private int $kampus;
    private int $kampusLain;
    private int $pelapor;
    private int $pelaporLain;
    private int $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->kampus = DB::table('kampus')->insertGetId([
            'nama_kampus' => 'Kampus Pengujian',
            'alamat' => 'Alamat Pengujian',
        ], 'id_kampus');

        $this->kampusLain = DB::table('kampus')->insertGetId([
            'nama_kampus' => 'Kampus Pengujian Lain',
            'alamat' => 'Alamat Pengujian Lain',
        ], 'id_kampus');

        $superAdmin = DB::table('super_admin')->insertGetId([
            'nama' => 'Super Admin Test',
            'email' => 'superadmin-test@example.test',
            'password_hash' => 'test-hash',
        ], 'id_super_admin');

        $this->admin = DB::table('admin')->insertGetId([
            'id_kampus' => $this->kampus,
            'id_super_admin_pembuat' => $superAdmin,
            'nama' => 'Admin Test',
            'email' => 'admin-test@example.test',
            'password_hash' => 'test-hash',
            'status_aktif' => true,
        ], 'id_admin');

        $this->pelapor = DB::table('pelapor_kehilangan')->insertGetId([
            'nama' => 'Pelapor Test',
            'email' => 'pelapor-test@example.test',
            'password_hash' => 'test-hash',
        ], 'id_pelapor');

        $this->pelaporLain = DB::table('pelapor_kehilangan')->insertGetId([
            'nama' => 'Pelapor Lain',
            'email' => 'pelapor-lain@example.test',
            'password_hash' => 'test-hash',
        ], 'id_pelapor');
    }

    private function buatBarang(
        string $status = 'Dipublikasikan',
        ?int $kampus = null
    ): int {
        return DB::table('barang_ditemukan')->insertGetId([
            'id_kampus' => $kampus ?? $this->kampus,
            'sumber_penerimaan' => 'Admin',
            'nama_publik' => 'Laptop Pengujian',
            'kategori' => 'Elektronik',
            'tanggal_ditemukan' => '2026-12-01',
            'lokasi_ditemukan' => 'Gedung Pengujian',
            'status' => $status,
        ], 'id_barang');
    }

    private function buatLaporan(array $override = []): int
    {
        return DB::table('laporan_kehilangan')->insertGetId(array_merge([
            'id_kampus' => $this->kampus,
            'id_pelapor' => $this->pelapor,
            'nama_barang' => 'Laptop Hilang',
            'deskripsi' => 'Laptop untuk pengujian relasi.',
            'tanggal_hilang' => '2026-12-01',
            'lokasi_hilang' => 'Gedung Pengujian',
            'status' => 'Diajukan',
        ], $override), 'id_laporan');
    }

    private function buatKlaim(
        int $barang,
        ?int $laporan = null,
        string $status = 'Menunggu Verifikasi'
    ): int {
        return DB::table('klaim')->insertGetId([
            'id_barang' => $barang,
            'id_pelapor' => $this->pelapor,
            'id_laporan' => $laporan,
            'id_admin' => null,
            'tanggal_klaim' => '2026-12-07 10:00:00',
            'keterangan_privat' => 'Saya pemilik barang ini.',
            'status' => $status,
            'catatan_admin' => null,
            'bukti_tambahan' => null,
        ], 'id_klaim');
    }

    private function sesiPelapor(): array
    {
        return [
            'auth' => [
                'id' => $this->pelapor,
                'role' => 'pelapor',
            ],
        ];
    }

    private function sesiAdmin(): array
    {
        return [
            'auth' => [
                'id' => $this->admin,
                'role' => 'admin_kampus',
            ],
        ];
    }

    public function test_klaim_tanpa_laporan_kehilangan_tetap_dapat_diajukan(): void
    {
        $barang = $this->buatBarang();

        $response = $this->withSession($this->sesiPelapor())
            ->post(route('pelapor.klaim.store', $barang), [
                'keterangan_privat' => 'Saya pemilik barang ini.',
                'persetujuan' => '1',
            ]);

        $response->assertRedirect(route('pelapor.klaim.riwayat'));

        $this->assertDatabaseHas('klaim', [
            'id_barang' => $barang,
            'id_pelapor' => $this->pelapor,
            'id_laporan' => null,
        ]);
    }

    public function test_klaim_dapat_dihubungkan_dengan_laporan_milik_pelapor(): void
    {
        $barang = $this->buatBarang();
        $laporan = $this->buatLaporan();

        $response = $this->withSession($this->sesiPelapor())
            ->post(route('pelapor.klaim.store', $barang), [
                'id_laporan' => $laporan,
                'keterangan_privat' => 'Saya pemilik barang ini.',
                'persetujuan' => '1',
            ]);

        $response->assertRedirect(route('pelapor.klaim.riwayat'));

        $this->assertDatabaseHas('klaim', [
            'id_barang' => $barang,
            'id_pelapor' => $this->pelapor,
            'id_laporan' => $laporan,
        ]);
    }

    public function test_laporan_milik_pelapor_lain_ditolak(): void
    {
        $barang = $this->buatBarang();
        $laporan = $this->buatLaporan([
            'id_pelapor' => $this->pelaporLain,
        ]);

        $response = $this->withSession($this->sesiPelapor())
            ->from(route('pelapor.klaim.show', $barang))
            ->post(route('pelapor.klaim.store', $barang), [
                'id_laporan' => $laporan,
                'keterangan_privat' => 'Saya pemilik barang ini.',
                'persetujuan' => '1',
            ]);

        $response->assertRedirect(route('pelapor.klaim.show', $barang));
        $response->assertSessionHas('error');

        $this->assertDatabaseMissing('klaim', [
            'id_barang' => $barang,
            'id_laporan' => $laporan,
        ]);
    }

    public function test_laporan_dari_kampus_berbeda_ditolak(): void
    {
        $barang = $this->buatBarang('Dipublikasikan', $this->kampus);
        $laporan = $this->buatLaporan([
            'id_kampus' => $this->kampusLain,
        ]);

        $response = $this->withSession($this->sesiPelapor())
            ->from(route('pelapor.klaim.show', $barang))
            ->post(route('pelapor.klaim.store', $barang), [
                'id_laporan' => $laporan,
                'keterangan_privat' => 'Saya pemilik barang ini.',
                'persetujuan' => '1',
            ]);

        $response->assertRedirect(route('pelapor.klaim.show', $barang));
        $response->assertSessionHas('error');

        $this->assertDatabaseMissing('klaim', [
            'id_barang' => $barang,
            'id_laporan' => $laporan,
        ]);
    }

    public function test_laporan_selesai_tidak_dapat_dihubungkan(): void
    {
        $barang = $this->buatBarang();
        $laporan = $this->buatLaporan(['status' => 'Selesai']);

        $response = $this->withSession($this->sesiPelapor())
            ->from(route('pelapor.klaim.show', $barang))
            ->post(route('pelapor.klaim.store', $barang), [
                'id_laporan' => $laporan,
                'keterangan_privat' => 'Saya pemilik barang ini.',
                'persetujuan' => '1',
            ]);

        $response->assertRedirect(route('pelapor.klaim.show', $barang));
        $response->assertSessionHas('error');

        $this->assertDatabaseMissing('klaim', [
            'id_barang' => $barang,
            'id_laporan' => $laporan,
        ]);
    }

    public function test_penyerahan_berhasil_menyelesaikan_laporan_terhubung(): void
    {
        $barang = $this->buatBarang('Dalam Proses Penyerahan');
        $laporan = $this->buatLaporan();
        $klaim = $this->buatKlaim($barang, $laporan, 'Disetujui');

        $response = $this->withSession($this->sesiAdmin())
            ->post(route('admin.penyerahan.store', $klaim), [
                'tanggal_penyerahan' => '2026-12-07 11:00:00',
                'catatan' => 'Penyerahan berhasil.',
                'konfirmasi_identitas' => '1',
            ]);

        $response->assertRedirect(route('admin.penyerahan.index'));

        $this->assertDatabaseHas('penyerahan', [
            'id_klaim' => $klaim,
            'id_admin' => $this->admin,
        ]);

        $this->assertDatabaseHas('barang_ditemukan', [
            'id_barang' => $barang,
            'status' => 'Diserahkan',
        ]);

        $this->assertDatabaseHas('laporan_kehilangan', [
            'id_laporan' => $laporan,
            'status' => 'Selesai',
        ]);
    }

    public function test_admin_tidak_dapat_menyelesaikan_laporan_tanpa_bukti_penyerahan(): void
    {
        $laporan = $this->buatLaporan();

        $response = $this->withSession($this->sesiAdmin())
            ->from(route('admin.laporan-kehilangan.show', $laporan))
            ->put(route('admin.laporan-kehilangan.update', $laporan), [
                'status' => 'Selesai',
                'catatan_admin' => 'Percobaan penyelesaian manual.',
            ]);

        $response->assertRedirect(route('admin.laporan-kehilangan.show', $laporan));
        $response->assertSessionHasErrors('status');

        $this->assertDatabaseHas('laporan_kehilangan', [
            'id_laporan' => $laporan,
            'status' => 'Diajukan',
        ]);
    }
    public function test_laporan_ditolak_tidak_dapat_dihubungkan(): void
    {
        $barang = $this->buatBarang();
        $laporan = $this->buatLaporan(['status' => 'Ditolak']);

        $response = $this->withSession($this->sesiPelapor())
            ->from(route('pelapor.klaim.show', $barang))
            ->post(route('pelapor.klaim.store', $barang), [
                'id_laporan' => $laporan,
                'keterangan_privat' => 'Saya pemilik barang ini.',
                'persetujuan' => '1',
            ]);

        $response->assertRedirect(route('pelapor.klaim.show', $barang));
        $response->assertSessionHas('error');

        $this->assertDatabaseMissing('klaim', [
            'id_barang' => $barang,
            'id_laporan' => $laporan,
        ]);
    }

    public function test_penyerahan_klaim_tanpa_laporan_tetap_berhasil(): void
    {
        $barang = $this->buatBarang('Dalam Proses Penyerahan');
        $klaim = $this->buatKlaim($barang, null, 'Disetujui');

        $response = $this->withSession($this->sesiAdmin())
            ->post(route('admin.penyerahan.store', $klaim), [
                'tanggal_penyerahan' => '2026-12-07 11:30:00',
                'catatan' => 'Penyerahan tanpa laporan terkait.',
                'konfirmasi_identitas' => '1',
            ]);

        $response->assertRedirect(route('admin.penyerahan.index'));

        $this->assertDatabaseHas('penyerahan', [
            'id_klaim' => $klaim,
            'id_admin' => $this->admin,
        ]);

        $this->assertDatabaseHas('barang_ditemukan', [
            'id_barang' => $barang,
            'status' => 'Diserahkan',
        ]);

        $this->assertDatabaseHas('klaim', [
            'id_klaim' => $klaim,
            'id_laporan' => null,
        ]);
    }

    public function test_penyerahan_dibatalkan_dan_di_rollback_jika_laporan_tidak_layak(): void
    {
        $barang = $this->buatBarang('Dalam Proses Penyerahan');
        $laporan = $this->buatLaporan(['status' => 'Ditolak']);
        $klaim = $this->buatKlaim($barang, $laporan, 'Disetujui');

        $response = $this->withSession($this->sesiAdmin())
            ->post(route('admin.penyerahan.store', $klaim), [
                'tanggal_penyerahan' => '2026-12-07 12:00:00',
                'catatan' => 'Uji pembatalan transaksi.',
                'konfirmasi_identitas' => '1',
            ]);

        $response->assertStatus(422);

        $this->assertDatabaseMissing('penyerahan', [
            'id_klaim' => $klaim,
        ]);

        $this->assertDatabaseHas('barang_ditemukan', [
            'id_barang' => $barang,
            'status' => 'Dalam Proses Penyerahan',
        ]);

        $this->assertDatabaseHas('laporan_kehilangan', [
            'id_laporan' => $laporan,
            'status' => 'Ditolak',
        ]);
    }

    public function test_pelapor_dapat_mengajukan_klaim_baru_setelah_ditolak(): void
    {
        $barang = $this->buatBarang();
        $klaimLama = $this->buatKlaim($barang, null, 'Ditolak');

        $halaman = $this->withSession($this->sesiPelapor())
            ->get(route('pelapor.klaim.show', $barang));

        $halaman->assertOk();
        $halaman->assertViewIs('pelapor.klaim.show');
        $halaman->assertSee('Bukti Kepemilikan');
        $halaman->assertDontSee('Kamu sudah pernah mengajukan klaim untuk barang ini.');

        $response = $this->withSession($this->sesiPelapor())
            ->post(route('pelapor.klaim.store', $barang), [
                'keterangan_privat' => 'Saya pemilik barang ini dan dapat menjelaskan cirinya.',
                'persetujuan' => '1',
            ]);

        $response->assertRedirect(route('pelapor.klaim.riwayat'));

        $this->assertDatabaseHas('klaim', [
            'id_klaim' => $klaimLama,
            'id_barang' => $barang,
            'status' => 'Ditolak',
        ]);

        $this->assertDatabaseCount('klaim', 2);

        $klaimBaru = DB::table('klaim')
            ->where('id_barang', $barang)
            ->where('id_pelapor', $this->pelapor)
            ->where('id_klaim', '!=', $klaimLama)
            ->first();

        $this->assertNotNull($klaimBaru);
        $this->assertNotSame($klaimLama, (int) $klaimBaru->id_klaim);
        $this->assertSame('Menunggu Verifikasi', $klaimBaru->status);
    }

    public function test_klaim_yang_masih_diproses_tidak_dapat_diajukan_ulang(): void
    {
        $barang = $this->buatBarang();
        $klaimLama = $this->buatKlaim($barang, null, 'Menunggu Verifikasi');

        $response = $this->withSession($this->sesiPelapor())
            ->post(route('pelapor.klaim.store', $barang), [
                'keterangan_privat' => 'Saya pemilik barang ini dan dapat menjelaskan cirinya.',
                'persetujuan' => '1',
            ]);

        $response->assertRedirect(route('pelapor.klaim.show', $barang));
        $response->assertSessionHas('error');

        $this->assertDatabaseCount('klaim', 1);
        $this->assertDatabaseHas('klaim', [
            'id_klaim' => $klaimLama,
            'status' => 'Menunggu Verifikasi',
        ]);
    }
}