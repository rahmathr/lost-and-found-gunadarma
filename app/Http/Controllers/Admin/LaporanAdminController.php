<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Klaim;
use App\Models\LaporanKehilangan;
use App\Models\PesanLaporanKehilangan;
use App\Services\FileStorageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class LaporanAdminController extends Controller
{
    public function __construct(private FileStorageService $fileStorage)
    {
    }

    private function adminLogin(Request $request)
    {
        $auth = $request->session()->get('auth');

        abort_unless(
            $auth && $auth['role'] === 'admin_kampus',
            403
        );

        return Admin::findOrFail($auth['id']);
    }

    private function laporanKampus(Request $request, $id)
    {
        $admin = $this->adminLogin($request);

        return LaporanKehilangan::with([
            'kampus',
            'pelapor',
            'foto',
            'pesan',
        ])
            ->where('id_laporan', $id)
            ->where('id_kampus', $admin->id_kampus)
            ->firstOrFail();
    }

    public function index(Request $request)
    {
        $admin = $this->adminLogin($request);

        $query = LaporanKehilangan::with('pelapor')
            ->where('id_kampus', $admin->id_kampus);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                    ->orWhereHas('pelapor', function ($pelapor) use ($search) {
                        $pelapor->where('nama', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $laporan = $query
            ->orderByDesc('id_laporan')
            ->paginate(10)
            ->withQueryString();

        $daftarStatus = [
            'Diajukan',
            'Dalam Penanganan',
            'Menunggu Informasi',
            'Selesai',
            'Ditolak',
        ];

        return view('admin.laporan-kehilangan.index', compact(
            'laporan',
            'daftarStatus'
        ));
    }

    public function show(Request $request, $id)
    {
        $laporan = $this->laporanKampus($request, $id);

        $daftarStatus = [
            'Diajukan',
            'Dalam Penanganan',
            'Menunggu Informasi',
            'Selesai',
            'Ditolak',
        ];

        return view('admin.laporan-kehilangan.show', compact(
            'laporan',
            'daftarStatus'
        ));
    }

    /** Foto laporan hanya dapat diakses Admin dari kampus laporan tersebut. */
    public function lihatFoto(Request $request, $id, $foto)
    {
        $laporan = $this->laporanKampus($request, $id);
        $gambar = $laporan->foto()->where('id_foto_laporan', $foto)->firstOrFail();
        abort_unless($this->fileStorage->exists($gambar->path_foto, 'private'), 404);

        return $this->fileStorage->response($gambar->path_foto, 'private');
    }

    public function update(Request $request, $id)
    {
        $laporan = $this->laporanKampus($request, $id);

        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'Diajukan',
                    'Dalam Penanganan',
                    'Menunggu Informasi',
                    'Selesai',
                    'Ditolak',
                ]),
            ],
            'catatan_admin' => 'nullable|string|max:2000',
        ]);

        DB::transaction(function () use ($laporan, $validated) {
            $laporanTerkunci = LaporanKehilangan::where(
                'id_laporan',
                $laporan->id_laporan
            )
                ->lockForUpdate()
                ->firstOrFail();

            if ($validated['status'] === 'Selesai') {
                $adaBuktiPenyerahan = Klaim::where(
                    'id_laporan',
                    $laporanTerkunci->id_laporan
                )
                    ->where('id_pelapor', $laporanTerkunci->id_pelapor)
                    ->whereHas('penyerahan')
                    ->whereHas('barangDitemukan', function ($query) use ($laporanTerkunci) {
                        $query->where('id_kampus', $laporanTerkunci->id_kampus)
                            ->where('status', 'Diserahkan');
                    })
                    ->exists();

                if (!$adaBuktiPenyerahan) {
                    throw ValidationException::withMessages([
                        'status' => 'Laporan hanya dapat diselesaikan setelah penyerahan barang berhasil dicatat.',
                    ]);
                }
            }

            $laporanTerkunci->status = $validated['status'];
            $laporanTerkunci->catatan_admin = $validated['catatan_admin'] ?? null;
            $laporanTerkunci->save();
        });

        return redirect()
            ->route('admin.laporan-kehilangan.show', $laporan->id_laporan)
            ->with('success', 'Laporan kehilangan berhasil diperbarui.');
    }

    /** Mengirim pesan lanjutan kepada Pelapor selama laporan menunggu informasi. */
    public function kirimPesan(Request $request, $id)
    {
        $laporan = $this->laporanKampus($request, $id);

        abort_unless(
            $laporan->status === 'Menunggu Informasi',
            403,
            'Percakapan hanya dapat dilanjutkan saat status Menunggu Informasi.'
        );

        $validated = $request->validate([
            'pesan' => ['required', 'string', 'max:2000'],
        ]);

        $auth = $request->session()->get('auth');

        PesanLaporanKehilangan::create([
            'id_laporan' => $laporan->id_laporan,
            'pengirim_role' => 'admin_kampus',
            'id_pengirim' => $auth['id'],
            'pesan' => trim($validated['pesan']),
        ]);

        return redirect()
            ->route('admin.laporan-kehilangan.show', $laporan->id_laporan)
            ->with('success', 'Pesan berhasil dikirim kepada Pelapor.');
    }

}
