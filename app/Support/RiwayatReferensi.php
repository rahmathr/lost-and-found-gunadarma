<?php

namespace App\Support;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RiwayatReferensi
{
    public static function isiLabel(Collection $aktivitas, ?int $idKampus = null): void
    {
        $referensi = $aktivitas
            ->filter(fn ($item) => $item->referensi_jenis !== null)
            ->groupBy(fn ($item) => str_replace('-', '_', $item->referensi_jenis));

        $namaReferensi = [];

        $ambilId = function (string $jenis) use ($referensi): array {
            return $referensi
                ->get($jenis, collect())
                ->pluck('referensi_id')
                ->filter(fn ($id) => is_numeric($id) && (int) $id > 0)
                ->map(fn ($id) => (int) $id)
                ->unique()
                ->values()
                ->all();
        };

        $simpanNama = function (string $jenis, $hasil, string $kolomId, string $kolomNama) use (&$namaReferensi): void {
            foreach ($hasil as $baris) {
                $namaReferensi[$jenis . ':' . $baris->{$kolomId}] = $baris->{$kolomNama};
            }
        };

        $ids = $ambilId('admin_kampus');
        if ($ids) {
            $query = DB::table('admin')
                ->select('id_admin', 'nama')
                ->whereIn('id_admin', $ids);

            if ($idKampus !== null) {
                $query->where('id_kampus', $idKampus);
            }

            $simpanNama('admin_kampus', $query->get(), 'id_admin', 'nama');
        }

        $ids = $ambilId('satpam');
        if ($ids) {
            $query = DB::table('satpam')
                ->select('id_satpam', 'nama')
                ->whereIn('id_satpam', $ids);

            if ($idKampus !== null) {
                $query->where('id_kampus', $idKampus);
            }

            $simpanNama('satpam', $query->get(), 'id_satpam', 'nama');
        }

        $ids = $ambilId('barang_ditemukan');
        if ($ids) {
            $query = DB::table('barang_ditemukan')
                ->select('id_barang', 'nama_publik')
                ->whereIn('id_barang', $ids);

            if ($idKampus !== null) {
                $query->where('id_kampus', $idKampus);
            }

            $simpanNama('barang_ditemukan', $query->get(), 'id_barang', 'nama_publik');
        }

        $ids = $ambilId('klaim');
        if ($ids) {
            $query = DB::table('klaim')
                ->join('barang_ditemukan', 'barang_ditemukan.id_barang', '=', 'klaim.id_barang')
                ->whereIn('klaim.id_klaim', $ids)
                ->select('klaim.id_klaim', 'barang_ditemukan.nama_publik');

            if ($idKampus !== null) {
                $query->where('barang_ditemukan.id_kampus', $idKampus);
            }

            $simpanNama('klaim', $query->get(), 'id_klaim', 'nama_publik');
        }

        $ids = $ambilId('penyerahan');
        if ($ids) {
            $query = DB::table('penyerahan')
                ->join('klaim', 'klaim.id_klaim', '=', 'penyerahan.id_klaim')
                ->join('barang_ditemukan', 'barang_ditemukan.id_barang', '=', 'klaim.id_barang')
                ->whereIn('penyerahan.id_penyerahan', $ids)
                ->select('penyerahan.id_penyerahan', 'barang_ditemukan.nama_publik');

            if ($idKampus !== null) {
                $query->where('barang_ditemukan.id_kampus', $idKampus);
            }

            $simpanNama('penyerahan', $query->get(), 'id_penyerahan', 'nama_publik');
        }

        $labelJenis = [
            'admin_kampus' => 'Admin',
            'satpam' => 'Satpam',
            'barang_ditemukan' => 'Barang ditemukan',
            'klaim' => 'Klaim barang',
            'penyerahan' => 'Penyerahan barang',
            'login' => '—',
        ];

        foreach ($aktivitas as $item) {
            $jenisAsli = $item->referensi_jenis;
            $jenis = $jenisAsli !== null
                ? str_replace('-', '_', $jenisAsli)
                : null;

            if ($jenis === null || $jenis === 'login') {
                $item->referensi_tampilan = '—';
                continue;
            }

            $key = is_numeric($item->referensi_id)
                ? $jenis . ':' . (int) $item->referensi_id
                : null;

            $nama = $key !== null
                ? ($namaReferensi[$key] ?? null)
                : null;

            $item->referensi_tampilan = filled($nama)
                ? $nama
                : ($labelJenis[$jenis] ?? Str::headline(str_replace('_', ' ', $jenis)));
        }
    }
}