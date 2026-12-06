<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminKampus;
use App\Models\BarangDitemukan;
use App\Models\Klaim;
use App\Models\RiwayatAktivitas;
use App\Services\FileStorageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ManajemenKlaimController extends Controller
{
    public function __construct(private FileStorageService $fileStorage)
    {
    }

    private function adminLogin(Request $request)
    {
        $auth = $request->session()->get('auth');

        if (!$auth || $auth['role'] !== 'admin_kampus') {
            abort(403, 'Akses tidak diizinkan.');
        }

        return AdminKampus::findOrFail($auth['id']);
    }

    private function cariKlaim(Request $request, $id)
    {
        $admin = $this->adminLogin($request);

        return Klaim::with([
            'barangDitemukan.kampus',
            'pelaporKehilangan',
            'admin',
        ])
            ->where('id_klaim', $id)
            ->whereHas('barangDitemukan', function ($query) use ($admin) {
                $query->where('id_kampus', $admin->id_kampus);
            })
            ->firstOrFail();
    }

    /**
     * Mengunci barang terlebih dahulu, kemudian klaim.
     */
    private function kunciBarangDanKlaim(AdminKampus $admin, $id): array
    {
        $klaimAwal = Klaim::where('id_klaim', $id)
            ->firstOrFail();

        $barang = BarangDitemukan::where('id_barang', $klaimAwal->id_barang)
            ->where('id_kampus', $admin->id_kampus)
            ->lockForUpdate()
            ->firstOrFail();

        $klaim = Klaim::where('id_klaim', $id)
            ->lockForUpdate()
            ->firstOrFail();

        if ((int) $klaim->id_barang !== (int) $barang->id_barang) {
            throw new \DomainException('Data klaim berubah. Silakan muat ulang halaman.');
        }

        return [$barang, $klaim];
    }

    public function index(Request $request)
    {
        $admin = $this->adminLogin($request);

        $klaim = Klaim::with([
            'barangDitemukan',
            'pelaporKehilangan',
        ])
            ->whereHas('barangDitemukan', function ($query) use ($admin) {
                $query->where('id_kampus', $admin->id_kampus);
            })
            ->orderByDesc('id_klaim')
            ->paginate(10)
            ->withQueryString();

        return view('admin.manajemen-klaim.index', compact('klaim'));
    }

    public function show(Request $request, $id)
    {
        $klaim = $this->cariKlaim($request, $id);

        return view('admin.manajemen-klaim.show', compact('klaim'));
    }


    /**
     * Mengunduh bukti tambahan secara privat setelah memeriksa kampus admin.
     */
    public function unduhBukti(Request $request, $id)
    {
        $klaim = $this->cariKlaim($request, $id);

        abort_unless($klaim->bukti_tambahan, 404);
        abort_unless($this->fileStorage->exists($klaim->bukti_tambahan, 'private'), 404);

        return $this->fileStorage->download($klaim->bukti_tambahan, 'private');
    }

    /**
     * Menyetujui klaim.
     */
    public function setujui(Request $request, $id)
    {
        $admin = $this->adminLogin($request);

        $validated = $request->validate([
            'catatan_admin' => 'nullable|string|max:2000',
        ]);

        try {
            DB::transaction(function () use ($admin, $id, $validated) {

            [$barang, $klaim] = $this->kunciBarangDanKlaim($admin, $id);

            if (!in_array($klaim->status, [
                'Menunggu Verifikasi',
                'Perlu Bukti Tambahan',
            ], true)) {
                throw new \DomainException('Klaim ini sudah diproses sebelumnya.');
            }

            if ($barang->status !== 'Dipublikasikan') {
                throw new \DomainException('Barang tidak tersedia untuk disetujui.');
            }

            $klaim->update([
                'id_admin' => $admin->id_admin,
                'status' => 'Disetujui',
                'catatan_admin' => $validated['catatan_admin'] ?? null,
            ]);

            $barang->update([
                'status' => 'Dalam Proses Penyerahan',
            ]);

            // Ambil dan kunci seluruh klaim lain yang masih menunggu.
            $klaimOtomatisDitolak = Klaim::where('id_barang', $barang->id_barang)
                ->where('id_klaim', '!=', $klaim->id_klaim)
                ->whereIn('status', [
                    'Menunggu Verifikasi',
                    'Perlu Bukti Tambahan',
                ])
                ->orderBy('id_klaim')
                ->lockForUpdate()
                ->pluck('id_klaim');

            if ($klaimOtomatisDitolak->isNotEmpty()) {
                Klaim::whereIn('id_klaim', $klaimOtomatisDitolak)
                    ->update([
                        'id_admin' => $admin->id_admin,
                        'status' => 'Ditolak',
                        'catatan_admin' => 'Barang telah disetujui untuk klaim lain dan sedang dalam proses penyerahan.',
                    ]);

                // Catat setiap klaim yang ditolak secara otomatis.
                foreach ($klaimOtomatisDitolak as $idKlaimDitolak) {
                    RiwayatAktivitas::create([
                        'id_super_admin' => null,
                        'id_admin' => $admin->id_admin,
                        'id_satpam' => null,
                        'tindakan' => 'Klaim Ditolak Otomatis karena Klaim Lain Disetujui',
                        'waktu' => now(),
                        'referensi_jenis' => 'klaim',
                        'referensi_id' => $idKlaimDitolak,
                    ]);
                }
            }
            });
        } catch (\DomainException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return redirect()
            ->route('admin.manajemen-klaim.index')
            ->with('success', 'Klaim berhasil disetujui.');
    }

    /**
     * Meminta bukti tambahan dari Pelapor.
     */
    public function mintaBukti(Request $request, $id)
    {
        $admin = $this->adminLogin($request);

        $validated = $request->validate([
            'catatan_admin' => 'required|string|min:5|max:2000',
        ], [
            'catatan_admin.required' => 'Jelaskan bukti tambahan yang diperlukan.',
            'catatan_admin.min' => 'Catatan minimal 5 karakter.',
        ]);

        try {
        DB::transaction(function () use ($admin, $id, $validated) {
            [$barang, $klaim] = $this->kunciBarangDanKlaim($admin, $id);

            if (!in_array($klaim->status, [
                'Menunggu Verifikasi',
                'Perlu Bukti Tambahan',
            ], true)) {
                throw new \DomainException('Klaim ini sudah diproses dan tidak dapat diminta bukti tambahan.');
            }

            $klaim->update([
                'id_admin' => $admin->id_admin,
                'status' => 'Perlu Bukti Tambahan',
                'catatan_admin' => $validated['catatan_admin'],
            ]);
        });
        } catch (\DomainException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return redirect()
            ->route('admin.manajemen-klaim.show', $id)
            ->with('success', 'Permintaan bukti tambahan berhasil disimpan.');
    }

    /**
     * Menolak klaim.
     */
    public function tolak(Request $request, $id)
    {
        $admin = $this->adminLogin($request);

        $validated = $request->validate([
            'catatan_admin' => 'required|string|min:5|max:2000',
        ], [
            'catatan_admin.required' => 'Alasan penolakan wajib diisi.',
            'catatan_admin.min' => 'Alasan penolakan minimal 5 karakter.',
        ]);

        try {
        DB::transaction(function () use ($admin, $id, $validated) {
            [$barang, $klaim] = $this->kunciBarangDanKlaim($admin, $id);

            if (!in_array($klaim->status, [
                'Menunggu Verifikasi',
                'Perlu Bukti Tambahan',
            ], true)) {
                throw new \DomainException('Klaim ini sudah diproses sebelumnya.');
            }

            $klaim->update([
                'id_admin' => $admin->id_admin,
                'status' => 'Ditolak',
                'catatan_admin' => $validated['catatan_admin'],
            ]);
        });
        } catch (\DomainException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return redirect()
            ->route('admin.manajemen-klaim.index')
            ->with('success', 'Klaim berhasil ditolak.');
    }
}
