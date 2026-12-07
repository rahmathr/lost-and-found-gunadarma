@extends('admin.layouts.app')

@section('title', 'Dashboard Admin')
@section('heading', 'Dashboard Admin')

@section('pageStyles')
<style>
.dashboard-page {
    width: 100%;
    min-width: 0;
    font-family: Arial, Helvetica, sans-serif;
    font-size: 14px;
    color: #30283a;
}

.dashboard-page * {
    box-sizing: border-box;
}

/* Statistik */
.dashboard-page .stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 14px;
    margin: 0 0 20px;
}

.dashboard-page .stat-card {
    min-width: 0;
    padding: 18px;
    border: 1px solid #eee8f2;
    border-radius: 10px;
    background: #fff;
    box-shadow: 0 2px 8px rgba(35, 22, 49, .05);
}

.dashboard-page .stat-number {
    margin: 0 0 8px;
    color: #4b2d73;
    font-size: 27px;
    line-height: 1.2;
    font-weight: 700;
}

.dashboard-page .stat-label {
    color: #62596b;
    font-size: 13px;
    line-height: 1.45;
}

/* Kolom dashboard */
.dashboard-page .columns {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
    align-items: start;
}

/* Panel */
.dashboard-page .panel {
    min-width: 0;
    margin: 0 0 18px;
    overflow: hidden;
    border: 1px solid #eee8f2;
    border-radius: 10px;
    background: #fff;
    box-shadow: 0 2px 8px rgba(35, 22, 49, .05);
}

.dashboard-page .panel-title {
    padding: 14px 16px;
    background: #f2edf7;
    border-bottom: 1px solid #e5e1e9;
    color: #392451;
    font-size: 15px;
    font-weight: 700;
}

.dashboard-page .panel-body {
    min-width: 0;
    padding: 16px;
}

/* Tabel */
.dashboard-page .table-responsive {
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

.dashboard-page .panel-body table {
    width: 100%;
    min-width: 580px;
    border-collapse: collapse;
    font-size: 13px;
}

.dashboard-page .panel-body th,
.dashboard-page .panel-body td {
    padding: 7px 12px;
    border: 1px solid #e5e0ea;
    text-align: left;
    vertical-align: middle;
    line-height: 1.45;
}

.dashboard-page .panel-body th {
    background: #f7f4fa;
    color: #392451;
    font-weight: 700;
}

.dashboard-page .panel-body tbody tr:nth-child(even) {
    background: #fbf9fd;
}

.dashboard-page .panel-body tbody tr:hover {
    background: #f5f0fa;
}

/* Status */
.dashboard-page .status {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 5px 9px;
    border: 1px solid #ddd;
    border-radius: 20px;
    font-size: 12px;
    line-height: 1.3;
    white-space: nowrap;
}

/* Tombol */
.dashboard-page .action-link,
.dashboard-page .quick-actions a {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 40px;
    padding: 9px 15px;
    border: 1px solid #e2d9eb;
    border-radius: 7px;
    background: #f1edf5;
    color: #49365e;
    font-family: Arial, Helvetica, sans-serif;
    font-size: 14px;
    font-weight: 600;
    line-height: 1.3;
    text-align: center;
    text-decoration: none;
    cursor: pointer;
    transition: background-color .18s ease,
                border-color .18s ease,
                color .18s ease;
}

.dashboard-page .action-link:hover,
.dashboard-page .quick-actions a:hover {
    background: #e8e0ef;
    border-color: #d5c8e1;
    color: #392451;
}

.dashboard-page .action-link.primary,
.dashboard-page .quick-actions a.primary {
    background: #4b2d73;
    border-color: #4b2d73;
    color: #fff;
}

.dashboard-page .action-link.primary:hover,
.dashboard-page .quick-actions a.primary:hover {
    background: #62408b;
    border-color: #62408b;
    color: #fff;
}

/* Tombol aksi pada tabel */
.dashboard-page .table-actions .action-link {
    min-height: 36px;
    padding: 7px 12px;
    font-size: 13px;
}

/* Fokus keyboard */
.dashboard-page .action-link:focus-visible,
.dashboard-page .quick-actions a:focus-visible {
    outline: 3px solid rgba(98, 64, 139, .25);
    outline-offset: 2px;
}

/* Kartu klaim */
.dashboard-page .claim-card {
    padding: 12px;
    margin-bottom: 10px;
    border: 1px solid #eee8f2;
    border-radius: 8px;
    background: #fff;
    font-size: 13px;
}

.dashboard-page .claim-card:last-child {
    margin-bottom: 0;
}

.dashboard-page .claim-card strong {
    color: #392451;
    line-height: 1.5;
}

.dashboard-page .claim-card .claim-meta {
    margin-top: 5px;
    color: #62596b;
    line-height: 1.5;
}

/* Data kosong */
.dashboard-page .empty {
    padding: 22px 12px;
    color: #756d7d;
    text-align: center;
}

/* Notifikasi */
.dashboard-page .alert-success {
    padding: 12px 15px;
    margin-bottom: 15px;
    border: 1px solid #bbdfc5;
    border-radius: 7px;
    background: #dcfce7;
    color: #166534;
    font-size: 14px;
}

/* Aksi cepat */
.dashboard-page .quick-actions {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
}

.dashboard-page .quick-actions a {
    width: 100%;
    min-width: 0;
}

/* Responsif */
@media (max-width: 1050px) {
    .dashboard-page .stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .dashboard-page .columns {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 600px) {
    .dashboard-page .stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 9px;
    }

    .dashboard-page .stat-card {
        padding: 13px;
    }

    .dashboard-page .stat-number {
        font-size: 23px;
    }

    .dashboard-page .panel-body {
        padding: 13px;
    }

    .dashboard-page .quick-actions {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 380px) {
    .dashboard-page .stats {
        grid-template-columns: 1fr;
    }
}

/* FIX MOBILE DASHBOARD Admin */
@media (max-width: 600px) {
    .dashboard-page {
        width: 100%;
        max-width: 100%;
        min-width: 0;
    }

    .dashboard-page .stats,
    .dashboard-page .columns,
    .dashboard-page .panel,
    .dashboard-page .panel-body {
        min-width: 0;
        max-width: 100%;
    }

    .dashboard-page .stat-card {
        min-width: 0;
        overflow-wrap: anywhere;
    }

    .dashboard-page .stat-label,
    .dashboard-page .claim-card strong,
    .dashboard-page .claim-meta,
    .dashboard-page .panel-title {
        overflow-wrap: anywhere;
    }

    .dashboard-page .table-responsive {
        display: block;
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
        overflow-y: hidden;
        overscroll-behavior-x: contain;
        -webkit-overflow-scrolling: touch;
    }

    .dashboard-page .table-responsive table {
        min-width: 580px;
        width: 100%;
    }

    .dashboard-page .quick-actions {
        width: 100%;
        min-width: 0;
        grid-template-columns: 1fr;
    }

    .dashboard-page .quick-actions a,
    .dashboard-page .action-link {
        max-width: 100%;
        overflow-wrap: anywhere;
    }
}
/* Panel laporan kehilangan terbaru */
.dashboard-page .report-card {
    padding: 12px;
    margin-bottom: 10px;
    border: 1px solid #eee8f2;
    border-radius: 8px;
    background: #fff;
    font-size: 13px;
}

.dashboard-page .report-card:last-child {
    margin-bottom: 0;
}

.dashboard-page .report-card strong {
    color: #392451;
    line-height: 1.5;
    overflow-wrap: anywhere;
}

.dashboard-page .report-meta {
    margin-top: 5px;
    color: #62596b;
    line-height: 1.5;
}

.dashboard-page .report-status {
    display: inline-flex;
    align-items: center;
    max-width: 100%;
    padding: 5px 10px;
    border: 1px solid transparent;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
    line-height: 1.4;
    overflow-wrap: anywhere;
}

.dashboard-page .report-pending {
    background: #fff4db;
    border-color: #edcf91;
    color: #80520b;
}

.dashboard-page .report-progress {
    background: #f1edf5;
    border-color: #cbb9dc;
    color: #62408b;
}

.dashboard-page .report-done {
    background: #e8f5e9;
    border-color: #a5d6a7;
    color: #256b35;
}

.dashboard-page .report-rejected {
    background: #fdecea;
    border-color: #e8b4af;
    color: #b42318;
}

.dashboard-page .report-neutral {
    background: #f3f4f6;
    border-color: #d1d5db;
    color: #4b5563;
}
</style>
@endsection

@section('content')
<section class="dashboard-page">

    {{-- Notifikasi berhasil --}}
    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Statistik --}}
    <div class="stats">

        <div class="stat-card">
            <div class="stat-number">
                {{ $barangDalamAntrean }}
            </div>
            <div class="stat-label">
                Barang dalam Antrean
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-number">
                {{ $barangSiapDipublikasikan }}
            </div>
            <div class="stat-label">
                Siap Dipublikasikan
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-number">
                {{ $klaimMenunggu }}
            </div>
            <div class="stat-label">
                Klaim Menunggu Verifikasi
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-number">
                {{ $laporanAktif }}
            </div>
            <div class="stat-label">
                Laporan Kehilangan Aktif
            </div>
        </div>

    </div>

    {{-- Kolom utama --}}
    <div class="columns">

    {{-- Laporan kehilangan terbaru --}}
    <div class="panel">
        <div class="panel-title">
            Laporan Kehilangan Terbaru
        </div>

        <div class="panel-body">
            @forelse ($laporanTerbaru as $laporan)
                @php
                    $reportStatusClass = match ($laporan->status) {
                        'Diajukan' => 'report-pending',
                        'Dalam Penanganan', 'Menunggu Informasi' => 'report-progress',
                        'Selesai' => 'report-done',
                        'Ditolak' => 'report-rejected',
                        default => 'report-neutral',
                    };
                @endphp

                <div class="report-card">
                    <strong>
                        {{ $laporan->nama_barang ?? 'Nama barang tidak tersedia' }}
                    </strong>

                    <div class="report-meta">
                        Pelapor: {{ optional($laporan->pelapor)->nama ?? '-' }}
                    </div>

                    <div class="report-meta">
                        Tanggal kehilangan:
                        {{ $laporan->tanggal_hilang ? \Carbon\Carbon::parse($laporan->tanggal_hilang)->format('d-m-Y') : '-' }}
                    </div>

                    <div style="margin: 8px 0;">
                        <span class="report-status {{ $reportStatusClass }}">
                            {{ $laporan->status }}
                        </span>
                    </div>

                    <a
                        href="{{ route('admin.laporan-kehilangan.show', $laporan->id_laporan) }}"
                        class="action-link">
                        Lihat Detail
                    </a>
                </div>
            @empty
                <div class="empty">
                    Belum ada laporan kehilangan.
                </div>
            @endforelse

            <div style="margin-top: 14px;">
                <a href="{{ route('admin.laporan-kehilangan.index') }}" class="action-link">
                    Lihat Semua Laporan
                </a>
            </div>
        </div>
    </div>
        {{-- Klaim perlu tindakan --}}
        <div class="panel">

            <div class="panel-title">
                Klaim Perlu Tindakan
            </div>

            <div class="panel-body">

                @forelse ($klaimPerluTindakan as $klaim)

                    <div class="claim-card">

                        <strong>
                            {{ $klaim->barangDitemukan->nama_publik ?? 'Barang tidak tersedia' }}
                        </strong>

                        <div class="claim-meta">
                            Pengajuan klaim
                        </div>

                        <div class="claim-meta">
                            Pelapor:
                            {{ $klaim->pelaporKehilangan->nama ?? '-' }}
                        </div>

                        <div style="margin: 8px 0;">
                            <span class="status waiting">
                                {{ $klaim->status }}
                            </span>
                        </div>

                        <a
                            href="{{ route('admin.manajemen-klaim.show', $klaim->id_klaim) }}"
                            class="action-link">
                            Periksa Klaim
                        </a>

                    </div>

                @empty

                    <div class="empty">
                        Tidak ada klaim yang menunggu verifikasi.
                    </div>

                @endforelse

            </div>
        </div>

    </div>

        {{-- Antrean barang terbaru --}}
        <div class="panel">

            <div class="panel-title">
                Antrean Barang Terbaru
            </div>

            <div class="panel-body">

                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Barang</th>
                                <th>Sumber</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($antreanTerbaru as $barang)

                                @php
                                    $statusClass = match ($barang->status) {
                                        'Diterima Satpam' => 'waiting',
                                        'Dalam Pemeriksaan' => 'checking',
                                        'Siap Dipublikasikan' => 'ready',
                                        default => '',
                                    };

                                    $sumber = $barang->sumber_penerimaan === 'Satpam'
                                        ? 'Satpam'
                                        : 'Langsung';
                                @endphp

                                <tr>
                                    <td>{{ $barang->nama_publik }}</td>

                                    <td>{{ $sumber }}</td>

                                    <td>
                                        <span class="status {{ $statusClass }}">
                                            {{ $barang->status }}
                                        </span>
                                    </td>

                                    <td class="table-actions">
                                        <a
                                            href="{{ route('admin.validasi-barang.show', $barang->id_barang) }}"
                                            class="action-link">
                                            Periksa
                                        </a>
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="4" class="empty">
                                        Tidak ada barang dalam antrean.
                                    </td>
                                </tr>

                            @endforelse
                        </tbody>
                    </table>
                </div>

                <p style="margin: 15px 0 0;">
                    <a
                        href="{{ route('admin.validasi-barang.index') }}"
                        class="action-link">
                        Lihat Semua Antrean
                    </a>
                </p>

            </div>
        </div>

    {{-- Aksi cepat --}}
    <div class="panel">

        <div class="panel-title">
            Aksi Cepat
        </div>

        <div class="panel-body">

            <div class="quick-actions">

                <a
                    href="{{ route('admin.barang-diterima.create') }}"
                    class="primary">
                    + Catat Barang Langsung
                </a>

                <a href="{{ route('admin.validasi-barang.index') }}">
                    Proses Antrean Barang
                </a>

                <a href="{{ route('admin.laporan-kehilangan.index') }}">
                    Kelola Laporan Kehilangan
                </a>

                <a href="{{ route('admin.manajemen-klaim.index') }}">
                    Verifikasi Klaim
                </a>

                <a href="{{ route('admin.penyerahan.index') }}">
                    Catat Penyerahan
                </a>

                {{-- Aksi Cepat W-16 --}}
                <a href="{{ route('admin.riwayat-pengelolaan.index') }}">
                    Riwayat Pengelolaan
                </a>

            </div>

        </div>
    </div>

</section>
@endsection
