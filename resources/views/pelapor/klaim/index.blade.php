@extends('pelapor.layouts.app')

@section('title', 'Cari Barang Temuan - Lost & Found Gundar')
@section('heading', 'Cari Barang Temuan')
@section('active', 'barang')

@section('content')
<div class="pelapor-content-panel pelapor-klaim-tersedia">



    <p>
        <a href="{{ route('dashboard.pelapor') }}" class="secondary">
            Kembali ke Dashboard
        </a>

        <a href="{{ route('pelapor.klaim.riwayat') }}" class="primary">
            Riwayat Klaim Saya
        </a>
    </p>

    <style>
        /* Khusus tabel barang tersedia: cegah tombol terpotong menjadi dua baris. */
        .pelapor-klaim-tersedia table { table-layout: auto; }
        .pelapor-klaim-tersedia th:last-child,
        .pelapor-klaim-tersedia td:last-child { width: 132px; min-width: 132px; white-space: nowrap; }
        .pelapor-klaim-tersedia .detail-barang-action {
            display: inline-flex !important;
            align-items: center;
            justify-content: center;
            width: auto !important;
            min-width: 108px;
            min-height: 40px;
            padding: 10px 16px !important;
            box-sizing: border-box;
            white-space: nowrap !important;
            word-break: keep-all !important;
            overflow-wrap: normal !important;
            line-height: 1.2;
            text-align: center;
        }
        @media (max-width: 700px) {
            .pelapor-klaim-tersedia th:last-child,
            .pelapor-klaim-tersedia td:last-child { width: 132px; min-width: 132px; }
        }

        /* FIX MOBILE BARANG TERSEDIA PELAPOR */
        @media (max-width: 600px) {
            .pelapor-klaim-tersedia {
                width: 100% !important;
                max-width: 100% !important;
                min-width: 0 !important;
                padding: 12px !important;
                box-sizing: border-box !important;
                overflow: hidden !important;
            }

            .pelapor-klaim-tersedia h1 {
                font-size: 19px !important;
                overflow-wrap: anywhere !important;
            }

            .pelapor-klaim-tersedia > p {
                max-width: 100% !important;
                overflow-wrap: anywhere !important;
                line-height: 1.6 !important;
            }

            .pelapor-klaim-tersedia > p a {
                display: flex !important;
                justify-content: center !important;
                align-items: center !important;
                width: 100% !important;
                max-width: 100% !important;
                min-height: 42px !important;
                margin: 0 0 8px !important;
                padding: 10px 12px !important;
                box-sizing: border-box !important;
                text-align: center !important;
                white-space: normal !important;
            }

            .pelapor-klaim-table-wrap {
                display: block !important;
                width: 100% !important;
                max-width: 100% !important;
                min-width: 0 !important;
                overflow-x: auto !important;
                overflow-y: hidden !important;
                -webkit-overflow-scrolling: touch !important;
                overscroll-behavior-x: contain !important;
                touch-action: pan-x pan-y !important;
                border-radius: 8px !important;
            }

            .pelapor-klaim-table-wrap table {
                width: 850px !important;
                min-width: 850px !important;
                max-width: none !important;
                table-layout: auto !important;
            }

            .pelapor-klaim-table-wrap th,
            .pelapor-klaim-table-wrap td {
                padding: 9px 8px !important;
                white-space: normal !important;
                overflow-wrap: anywhere !important;
            }

            .pelapor-klaim-tersedia .detail-barang-action {
                min-width: 108px !important;
                white-space: nowrap !important;
            }

            .pelapor-klaim-tersedia > div[style*="margin-top"] {
                max-width: 100% !important;
                overflow-x: auto !important;
            }
        }

        @media (max-width: 360px) {
            .pelapor-klaim-tersedia {
                padding: 10px !important;
            }

            .pelapor-klaim-table-wrap th,
            .pelapor-klaim-table-wrap td {
                padding: 8px 6px !important;
            }
        }
</style>

    <div class="pelapor-klaim-table-wrap">
    <table>
        <thead>
            <tr>
                <th>No.</th>

                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Kampus</th>
                <th>Tanggal Ditemukan</th>
                <th>Lokasi</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($barangTemuan as $item)
                <tr>
                    <td>{{ $barangTemuan->firstItem() + $loop->index }}</td>

                    <td>{{ $item->nama_publik }}</td>
                    <td>{{ $item->kategori }}</td>
                    <td>{{ $item->kampus->nama_kampus ?? '-' }}</td>
                    <td>{{ $item->tanggal_ditemukan->translatedFormat('d M Y') }}</td>
                    <td>{{ $item->lokasi_ditemukan }}</td>
                    <td>
                        <a
                            href="{{ route('pelapor.klaim.show', $item->id_barang) }}"
                            class="primary detail-barang-action">
                            Lihat Detail
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align:center;">
                        Belum ada barang yang tersedia untuk diklaim.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    </div>

    <div style="margin-top:20px;">
        {{ $barangTemuan->links() }}
    </div>

</div>
@endsection
