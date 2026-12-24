@extends('pelapor.layouts.app')

@section('title', 'Detail Klaim Barang - Lost & Found Gundar')
@section('heading', 'Detail Klaim Barang')
@section('active', 'laporan')

@section('content')
<div class="pelapor-content-panel pelapor-klaim-detail">

    @if (session('success'))
        <div class="success" role="alert" style="margin-bottom:16px;">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger" role="alert" style="margin-bottom:16px;">
            {{ session('error') }}
        </div>
    @endif

<div class="page-heading">

        <a href="{{ route('dashboard.pelapor') }}" class="secondary">Kembali ke Dashboard</a>
    </div>

    @php
        $statusKlaim = $item->penyerahan ? 'Diserahkan' : $item->status;
        $statusClass = match ($statusKlaim) {
            'Menunggu Verifikasi' => 'status-pending',
            'Perlu Bukti Tambahan' => 'status-other',
            'Disetujui', 'Diserahkan' => 'status-approved',
            'Ditolak' => 'status-rejected',
            default => 'status-other',
        };
    @endphp

    <section class="summary-grid" style="grid-template-columns:repeat(2,minmax(0,1fr));margin-bottom:22px;">
        <div class="summary-card">
            <div class="summary-label">Status Klaim</div>
            <div style="margin-top:12px;">
                <span class="status {{ $statusClass }}">{{ $statusKlaim }}</span>
            </div>
        </div>
        <div class="summary-card">
            <div class="summary-label">Tanggal Pengajuan</div>
            <strong style="display:block;margin-top:12px;">
                {{ $item->tanggal_klaim?->translatedFormat('d M Y, H:i') ?? '-' }}
            </strong>
        </div>
    </section>

    <h2 class="section-title">Informasi Barang</h2>
    <div class="table-wrapper">
        <table>
            <tbody>
                <tr>
                    <th style="width:30%;">Nama Barang</th>
                    <td>{{ $item->barangDitemukan->nama_publik ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Kategori</th>
                    <td>{{ $item->barangDitemukan->kategori ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Kampus</th>
                    <td>{{ $item->barangDitemukan->kampus->nama_kampus ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Tanggal Ditemukan</th>
                    <td>{{ $item->barangDitemukan?->tanggal_ditemukan?->translatedFormat('d M Y') ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Lokasi Ditemukan</th>
                    <td>{{ $item->barangDitemukan->lokasi_ditemukan ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Deskripsi Kepemilikan yang Dikirim</th>
                    <td>{{ $item->keterangan_privat ?: '-' }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <h2 class="section-title">Hasil Verifikasi Admin</h2>
    <div class="table-wrapper">
        <table>
            <tbody>
                <tr>
                    <th style="width:30%;">Admin Pemeriksa</th>
                    <td>{{ $item->admin->nama ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Catatan Admin</th>
                    <td>{{ $item->catatan_admin ?: 'Belum ada catatan dari Admin.' }}</td>
                </tr>
                <tr>
                    <th>Bukti Tambahan</th>
                    <td>
                        @if ($item->bukti_tambahan)
                            Bukti tambahan telah dikirim dan diterima untuk pemeriksaan.
                        @else
                            Tidak ada bukti tambahan.
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    @if ($item->status === 'Perlu Bukti Tambahan' && !$item->penyerahan)
        <h2 class="section-title">Kirim Bukti Tambahan</h2>
        <div class="alert alert-info" style="margin-bottom:14px;">
            Admin meminta bukti tambahan untuk memverifikasi klaim ini.
            Silakan unggah bukti yang diminta agar pemeriksaan dapat dilanjutkan.
        </div>

        <form
            action="{{ route('pelapor.klaim.upload-bukti', $item->id_klaim) }}"
            method="POST"
            enctype="multipart/form-data"
            class="table-wrapper"
            style="padding:18px;"
        >
            @csrf
            <input type="hidden" name="dari_detail" value="1">

            <div style="margin-bottom:14px;">
                <label for="bukti_tambahan" style="display:block;margin-bottom:8px;font-weight:600;">
                    Pilih File Bukti Tambahan
                </label>
                <input
                    type="file"
                    id="bukti_tambahan"
                    name="bukti_tambahan"
                    accept=".jpg,.jpeg,.png,.pdf"
                    required
                    style="width:100%;"
                >
                <small style="display:block;margin-top:8px;color:#6b7280;">
                    Format JPG, JPEG, PNG, atau PDF. Ukuran maksimal 5 MB.
                </small>
                @error('bukti_tambahan')
                    <small style="display:block;color:#b91c1c;margin-top:6px;">
                        {{ $message }}
                    </small>
                @enderror
            </div>

            <button type="submit" class="primary">
                Kirim Bukti Tambahan
            </button>
        </form>
    @endif
    @if ($item->penyerahan)
        <h2 class="section-title">Informasi Penyerahan Barang</h2>
        <div class="table-wrapper">
            <table>
                <tbody>
                    <tr>
                        <th style="width:30%;">Status Penyerahan</th>
                        <td><span class="status status-approved">Diserahkan</span></td>
                    </tr>
                    <tr>
                        <th>Tanggal dan Waktu</th>
                        <td>{{ $item->penyerahan->tanggal_penyerahan?->translatedFormat('d M Y, H:i') ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Dicatat oleh Admin</th>
                        <td>{{ $item->penyerahan->admin->nama ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Catatan Penyerahan</th>
                        <td>{{ $item->penyerahan->catatan ?: '-' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    @else
        <div class="alert alert-info" style="margin-top:18px;">
            Belum ada data penyerahan barang untuk klaim ini.
        </div>
    @endif

    <p style="margin-top:22px;">
        <a href="{{ route('pelapor.laporan-kehilangan.index') }}" class="secondary">
            Kembali ke Laporan &amp; Klaim Saya
        </a>
        <a href="{{ route('pelapor.klaim.riwayat') }}" class="secondary">
            Lihat Riwayat Klaim
        </a>
    </p>

</div>

@endsection

@push('styles')
<style>
/* FIX MOBILE DETAIL KLAIM PELAPOR */
@media (max-width: 600px) {
    .pelapor-klaim-detail {
        min-width: 0;
        width: 100%;
        padding: 14px;
        box-sizing: border-box;
    }

    .pelapor-klaim-detail .page-heading {
        align-items: flex-start;
        flex-direction: column;
        gap: 12px;
    }

    .pelapor-klaim-detail .page-heading h1 {
        font-size: 20px;
        line-height: 1.35;
        overflow-wrap: anywhere;
    }

    .pelapor-klaim-detail .page-heading a {
        width: 100%;
        box-sizing: border-box;
        text-align: center;
    }

    .pelapor-klaim-detail .summary-grid {
        grid-template-columns: minmax(0, 1fr) !important;
        gap: 12px;
    }

    .pelapor-klaim-detail .summary-card {
        min-width: 0;
        padding: 14px;
        box-sizing: border-box;
    }

    .pelapor-klaim-detail .section-title {
        font-size: 17px;
        line-height: 1.4;
        overflow-wrap: anywhere;
    }

    .pelapor-klaim-detail .table-wrapper {
        width: 100%;
        min-width: 0;
        overflow: visible;
    }

    .pelapor-klaim-detail .table-wrapper table,
    .pelapor-klaim-detail .table-wrapper tbody {
        display: block;
        width: 100%;
    }

    .pelapor-klaim-detail .table-wrapper tr {
        display: block;
        width: 100%;
        padding: 10px 0;
        border-bottom: 1px solid #e5e7eb;
        box-sizing: border-box;
    }

    .pelapor-klaim-detail .table-wrapper th,
    .pelapor-klaim-detail .table-wrapper td {
        display: block;
        width: 100% !important;
        max-width: 100%;
        padding: 5px 0;
        text-align: left;
        white-space: normal;
        overflow-wrap: anywhere;
        box-sizing: border-box;
    }

    .pelapor-klaim-detail .table-wrapper th {
        font-size: 12px;
    }

    .pelapor-klaim-detail .table-wrapper td {
        font-size: 13px;
        line-height: 1.6;
    }

    .pelapor-klaim-detail > p:last-child {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .pelapor-klaim-detail > p:last-child a {
        display: block;
        width: 100%;
        margin: 0;
        padding: 11px 14px;
        box-sizing: border-box;
        text-align: center;
    }

    .pelapor-klaim-detail .alert {
        overflow-wrap: anywhere;
        line-height: 1.6;
    }
}
</style>
@endpush