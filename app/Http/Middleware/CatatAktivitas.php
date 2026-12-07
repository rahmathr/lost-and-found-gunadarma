<?php

namespace App\Http\Middleware;

use App\Models\RiwayatAktivitas;
use App\Models\Penyerahan;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class CatatAktivitas
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        // Perubahan status akun dicatat oleh controller dalam transaksi.
        $routeNameForSkip = $request->route()?->getName();

        if (in_array($routeNameForSkip, [
            'super-admin.admin-kampus.status',
            'admin.satpam.status',
        ], true)) {
            return $response;
        }

        // Hanya mencatat request yang berhasil mengubah data.
        if (
            !in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])
            || $response->getStatusCode() >= 400
            || ($response->isRedirection() && ($request->session()->has('errors') || $request->session()->has('error')))
        ) {
            return $response;
        }

        $auth = $request->session()->get('auth');

        if (!$auth || empty($auth['id']) || empty($auth['role'])) {
            return $response;
        }

        // Menentukan identitas pelaku berdasarkan role.
        $aktor = [
            'id_super_admin' => null,
            'id_admin' => null,
            'id_satpam' => null,
        ];

        switch ($auth['role']) {
            case 'super_admin':
                $aktor['id_super_admin'] = $auth['id'];
                break;

            case 'admin_kampus':
                $aktor['id_admin'] = $auth['id'];
                break;

            case 'satpam':
                $aktor['id_satpam'] = $auth['id'];
                break;

            default:
                // Aktivitas Pelapor tidak dicatat pada tabel ini.
                return $response;
        }

        $route = $request->route();
        $routeName = $route?->getName() ?? 'aktivitas-tidak-diketahui';
        $routeParts = explode('.', $routeName);

        $namaAksi = match ($request->method()) {
            'POST' => 'Menambahkan',
            'PUT', 'PATCH' => 'Mengubah',
            'DELETE' => 'Menghapus',
            default => 'Melakukan',
        };

        $namaModul = count($routeParts) >= 2
            ? $routeParts[count($routeParts) - 2]
            : $routeName;

        $namaModul = Str::headline(str_replace('-', ' ', $namaModul));

        $tindakan = $namaAksi . ' data ' . $namaModul;
        $referensiId = null;
        $referensiJenis = count($routeParts) >= 2
            ? Str::limit($routeParts[count($routeParts) - 2], 50, '')
            : null;
        $referensiKhusus = $request->attributes->get('catat_aktivitas_referensi');
        if (
            is_array($referensiKhusus)
            && in_array($referensiKhusus['jenis'] ?? null, ['satpam', 'admin_kampus'], true)
            && is_numeric($referensiKhusus['id'] ?? null)
            && (int) $referensiKhusus['id'] > 0
        ) {
            $referensiJenis = $referensiKhusus['jenis'];
            $referensiId = (int) $referensiKhusus['id'];
        }

        // Login dicatat dengan istilah yang lebih jelas.
        if ($routeName === 'login.process' && $request->isMethod('POST')) {
            $tindakan = 'Masuk ke Sistem';
            $referensiJenis = 'login';
        }

        // Pencatatan khusus perubahan status Admin.
        if ($routeName === 'super-admin.admin-kampus.status') {
            $target = $route?->parameter('adminKampus');

            if (is_object($target) && method_exists($target, 'getKey')) {
                $referensiId = $target->getKey();
                $referensiJenis = 'admin_kampus';

                $tindakan = (bool) $target->status_aktif
                    ? 'Mengaktifkan Kembali Akun Admin'
                    : 'Menonaktifkan Akun Admin';
            }
        }

        // Pencatatan khusus perubahan status Satpam.
        if ($routeName === 'admin.satpam.status') {
            $target = $route?->parameter('satpam');

            if (is_object($target) && method_exists($target, 'getKey')) {
                $referensiId = $target->getKey();
                $referensiJenis = 'satpam';

                $tindakan = (bool) $target->status_aktif
                    ? 'Mengaktifkan Kembali Akun Satpam'
                    : 'Menonaktifkan Akun Satpam';
            }
        }

        // Mengambil ID dari parameter route untuk aktivitas lainnya.
        if ($referensiId === null) {
            foreach ($route?->parameters() ?? [] as $parameter) {
                if (is_object($parameter) && method_exists($parameter, 'getKey')) {
                    $referensiId = $parameter->getKey();
                    break;
                }

                if (is_numeric($parameter)) {
                    $referensiId = (int) $parameter;
                    break;
                }
            }
        }

        // Istilah khusus untuk beberapa tindakan.
        $aksiKhusus = [
            'validasi' => 'Memvalidasi',
            'setujui' => 'Menyetujui',
            'minta-bukti' => 'Meminta Bukti Tambahan',
            'tolak' => 'Menolak',
            'store' => 'Menyimpan',
        ];

        $routeAction = end($routeParts);

        // Pencatatan khusus seluruh keputusan klaim.
        if (
            str_contains($routeName, 'manajemen-klaim')
            && isset($aksiKhusus[$routeAction])
        ) {
            $tindakan = $aksiKhusus[$routeAction] . ' Klaim';
            $referensiJenis = 'klaim';
        } elseif (
            !in_array($routeName, [
                'login.process',
                'super-admin.admin-kampus.status',
                'admin.satpam.status',
            ], true)
            && isset($aksiKhusus[$routeAction])
        ) {
            $tindakan = $aksiKhusus[$routeAction] . ' data ' . $namaModul;
        }

        // Referensi khusus penyerahan: parameter route adalah id_klaim,
        // sedangkan riwayat aktivitas harus menunjuk id_penyerahan.
        if ($routeName === 'admin.penyerahan.store') {
            try {
                $idKlaim = $route?->parameter('id');

                $penyerahan = is_numeric($idKlaim)
                    ? Penyerahan::where('id_klaim', (int) $idKlaim)->first()
                    : null;
            } catch (Throwable $e) {
                report($e);
                return $response;
            }

            // Jangan mencatat aktivitas jika transaksi tidak menghasilkan penyerahan.
            if (!$penyerahan) {
                return $response;
            }

            $tindakan = 'Mencatat Penyerahan Barang';
            $referensiJenis = 'penyerahan';
            $referensiId = $penyerahan->id_penyerahan;
        }
        try {
            RiwayatAktivitas::create(array_merge($aktor, [
                'tindakan' => Str::limit($tindakan, 160, ''),
                'waktu' => now(),
                'referensi_jenis' => $referensiJenis,
                'referensi_id' => $referensiId,
            ]));
        } catch (Throwable $e) {
            // Kegagalan pencatatan log tidak menggagalkan proses utama.
            report($e);
        }

        return $response;
    }
}
