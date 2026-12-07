<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\BarangDitemukan;
use App\Services\FileStorageService;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

class BarangDiterimaController extends Controller
{
    protected FileStorageService $fileStorage;

    public function __construct(FileStorageService $fileStorage)
    {
        $this->fileStorage = $fileStorage;
    }

    /**
     * Menghapus file publik dengan penanganan kegagalan.
     *
     * @param string $path
     * @return void
     */
    private function hapusFilePublik(string $path): void
    {
        try {
            $deleted = $this->fileStorage->delete($path, 'public');

            if (!$deleted) {
                report(new \RuntimeException(
                    "Gagal menghapus foto barang: {$path}"
                ));
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }

    /**
     * Membersihkan file yang sempat diunggah
     * ketika transaksi database gagal.
     *
     * @param array $paths
     * @return void
     */
    private function bersihkanFilePublik(array $paths): void
    {
        foreach ($paths as $path) {
            $this->hapusFilePublik($path);
        }
    }

    /**
     * Memastikan Admin sudah login.
     *
     * @param Request $request
     * @return Admin
     */
    private function adminLogin(Request $request): Admin
    {
        $auth = $request->session()->get('auth');

        if (!$auth || $auth['role'] !== 'admin_kampus') {
            abort(403, 'Akses tidak diizinkan.');
        }

        return Admin::findOrFail($auth['id']);
    }

    /**
     * Mencari barang berdasarkan ID dan kepemilikan admin.
     *
     * @param Request $request
     * @param int|string $id
     * @return BarangDitemukan
     */
    private function cariBarang(Request $request, $id): BarangDitemukan
    {
        $admin = $this->adminLogin($request);

        return BarangDitemukan::where('id_barang', $id)
            ->where('id_kampus', $admin->id_kampus)
            ->where('sumber_penerimaan', 'Langsung')
            ->firstOrFail();
    }

    /**
     * Menampilkan daftar barang yang diterima langsung oleh admin.
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */

    /**
     * Memastikan barang penerimaan langsung hanya dapat diubah oleh Admin pembuatnya.
     * Admin lain dalam kampus yang sama tetap dapat melihat barang melalui daftar.
     */
    private function cariBarangMilikAdmin(Request $request, $id): BarangDitemukan
    {
        $admin = $this->adminLogin($request);

        return BarangDitemukan::where('id_barang', $id)
            ->where('id_kampus', $admin->id_kampus)
            ->where('sumber_penerimaan', 'Langsung')
            ->where('id_admin_penerima', $admin->id_admin)
            ->firstOrFail();
    }
    public function index(Request $request)
    {
        $admin = $this->adminLogin($request);

        $barangTemuan = BarangDitemukan::with(['adminPenerima', 'foto'])
            ->where('id_kampus', $admin->id_kampus)
            ->where('sumber_penerimaan', 'Langsung')
            ->orderBy('id_barang', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.barang-diterima.index', compact('barangTemuan'));
    }

    /**
     * Menampilkan form pencatatan barang.
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function create(Request $request)
    {
        $this->adminLogin($request);

        return view('admin.barang-diterima.create');
    }

    /**
     * Menyimpan barang yang diterima langsung oleh admin.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $admin = $this->adminLogin($request);

        $validated = $request->validate([
            'nama_publik' => 'required|string|max:150',
            'kategori' => ['required', 'string', 'max:80', \Illuminate\Validation\Rule::in(config('kategori_barang'))],
            'deskripsi_publik' => 'nullable|string',
            'tanggal_ditemukan' => 'required|date',
            'lokasi_ditemukan' => 'required|string|max:180',

            // Ketiga checklist wajib disetujui.
            'check_data' => 'required|accepted',
            'check_fisik' => 'required|accepted',
            'check_deskripsi' => 'required|accepted',

            'foto' => 'nullable|array|max:4',
            'foto.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $uploadedPaths = [];

        try {
            DB::transaction(function () use (
                $admin,
                $validated,
                $request,
                &$uploadedPaths
            ) {
                $barangTemuan = BarangDitemukan::create([
                    'id_kampus' => $admin->id_kampus,
                    'sumber_penerimaan' => 'Langsung',
                    'id_admin_validator' => null,
                    'id_satpam' => null,
                    'id_admin_penerima' => $admin->id_admin,
                    'nama_publik' => $validated['nama_publik'],
                    'kategori' => $validated['kategori'],
                    'deskripsi_publik' => $validated['deskripsi_publik'] ?? null,
                    'tanggal_ditemukan' => $validated['tanggal_ditemukan'],
                    'lokasi_ditemukan' => $validated['lokasi_ditemukan'],
                    'status' => 'Diterima Admin',
                ]);

                if ($request->hasFile('foto')) {
                    foreach ($request->file('foto') as $index => $file) {
                        $path = $this->fileStorage->store(
                            $file,
                            'foto-barang',
                            'public'
                        );

                        if ($path === false) {
                            throw new \RuntimeException(
                                'Foto barang gagal disimpan.'
                            );
                        }

                        $uploadedPaths[] = $path;

                        $barangTemuan->foto()->create([
                            'path_foto' => $path,
                            'is_utama' => $index === 0,
                            'urutan' => $index,
                        ]);
                    }
                }
            });
        } catch (\Throwable $e) {
            $this->bersihkanFilePublik($uploadedPaths);

            throw $e;
        }

        return redirect()
            ->route('admin.barang-diterima.index')
            ->with('success', 'Barang berhasil dicatat.');
    }

    /**
     * Menampilkan halaman edit barang.
     *
     * @param Request $request
     * @param int|string $id
     * @return \Illuminate\View\View
     */
    public function edit(Request $request, $id)
    {
        $barangTemuan = $this->cariBarangMilikAdmin($request, $id);

        return view('admin.barang-diterima.edit', compact('barangTemuan'));
    }

    /**
     * Memperbarui data barang.
     *
     * @param Request $request
     * @param int|string $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        $barangTemuan = $this->cariBarangMilikAdmin($request, $id);

        $kategoriDiizinkan = config('kategori_barang', []);

        if (
            $barangTemuan->kategori &&
            !in_array($barangTemuan->kategori, $kategoriDiizinkan, true)
        ) {
            $kategoriDiizinkan[] = $barangTemuan->kategori;
        }
        $validated = $request->validate([
            'nama_publik' => 'required|string|max:150',
            'kategori' => ['required', 'string', 'max:80', \Illuminate\Validation\Rule::in($kategoriDiizinkan)],
            'deskripsi_publik' => 'nullable|string',
            'tanggal_ditemukan' => 'required|date',
            'lokasi_ditemukan' => 'required|string|max:180',
            'foto' => 'nullable|array|max:4',
            'foto.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        if (
            $request->hasFile('foto') &&
            $barangTemuan->foto()->count() + count($request->file('foto')) > 4
        ) {
            return back()->withInput()->withErrors([
                'foto' => 'Maksimal 4 foto per barang. Foto lama tetap dipertahankan.',
            ]);
        }

        unset($validated['foto']);

        $uploadedPaths = [];

        try {
            DB::transaction(function () use (
                $barangTemuan,
                $validated,
                $request,
                &$uploadedPaths
            ) {
                $barangTemuan->update($validated);

                if ($request->hasFile('foto')) {
                    $jumlahFoto = $barangTemuan->foto()->count();

                    foreach ($request->file('foto') as $file) {
                        $path = $this->fileStorage->store(
                            $file,
                            'foto-barang',
                            'public'
                        );

                        if ($path === false) {
                            throw new \RuntimeException(
                                'Foto barang gagal disimpan.'
                            );
                        }

                        $uploadedPaths[] = $path;

                        $barangTemuan->foto()->create([
                            'path_foto' => $path,
                            'is_utama' => $jumlahFoto === 0,
                            'urutan' => $jumlahFoto++,
                        ]);
                    }
                }
            });
        } catch (\Throwable $e) {
            $this->bersihkanFilePublik($uploadedPaths);

            throw $e;
        }

        return redirect()
            ->route('admin.barang-diterima.index')
            ->with('success', 'Data barang berhasil diperbarui.');
    }

    /**
     * Menghapus foto barang tertentu.
     *
     * @param Request $request
     * @param int|string $id
     * @param int|string $foto
     * @return \Illuminate\Http\RedirectResponse
     */
    public function hapusFoto(Request $request, $id, $foto)
    {
        $barang = $this->cariBarangMilikAdmin($request, $id);

        $gambar = $barang->foto()
            ->where('id_foto', $foto)
            ->firstOrFail();

        $path = $gambar->path_foto;

        DB::transaction(function () use ($gambar, $barang) {
            $gambar->delete();

            $sisa = $barang->foto()
                ->orderBy('urutan')
                ->get();

            foreach ($sisa as $i => $item) {
                $item->update([
                    'urutan' => $i,
                    'is_utama' => $i === 0,
                ]);
            }
        });

        $this->hapusFilePublik($path);

        return back()->with('success', 'Foto barang berhasil dihapus.');
    }

    /**
     * Menjadikan foto tertentu sebagai foto utama.
     *
     * @param Request $request
     * @param int|string $id
     * @param int|string $foto
     * @return \Illuminate\Http\RedirectResponse
     */
    public function fotoUtama(Request $request, $id, $foto)
    {
        $barang = $this->cariBarangMilikAdmin($request, $id);

        $barang->foto()
            ->where('id_foto', $foto)
            ->firstOrFail();

        $barang->foto()->update(['is_utama' => false]);

        $barang->foto()
            ->where('id_foto', $foto)
            ->update(['is_utama' => true]);

        return back()->with('success', 'Foto utama berhasil diperbarui.');
    }

    /**
     * Menghapus data barang yang diterima.
     *
     * @param Request $request
     * @param int|string $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Request $request, $id)
    {
        $barangTemuan = $this->cariBarangMilikAdmin($request, $id);

        $pathsFoto = $barangTemuan->foto()
            ->pluck('path_foto')
            ->filter()
            ->values();

        try {
            $berhasilDihapus = $barangTemuan->delete();

            if (!$berhasilDihapus) {
                return redirect()
                    ->route('admin.barang-diterima.index')
                    ->with('error', 'Data barang tidak dapat dihapus.');
            }

            foreach ($pathsFoto as $path) {
                $this->hapusFilePublik($path);
            }

            return redirect()
                ->route('admin.barang-diterima.index')
                ->with('success', 'Data barang berhasil dihapus.');

        } catch (QueryException $e) {
            return redirect()
                ->route('admin.barang-diterima.index')
                ->with('error', 'Barang tidak dapat dihapus karena sudah memiliki data terkait.');
        }
    }
}
