@extends('pelapor.layouts.app')

@section('title', 'Laporan & Klaim Saya - Lost & Found Gundar')
@section('heading', 'Laporan & Klaim Saya')
@section('active', 'laporan')

@push('styles')
<style>
    /* Jarak antarbagian tabel pada halaman Laporan & Klaim Saya saja */
    .pelapor-page-surface .pelapor-content-panel > .claim-table-section {
        margin-top: 18px;
    }

    /* Perbaikan jarak teks ketika tabel tidak memiliki data */
    .pelapor-page-surface .pelapor-content-panel td.empty {
        padding: 16px 14px !important;
        text-align: left !important;
        vertical-align: middle !important;
        line-height: 1.5 !important;
    }

/* FIX MOBILE LAPORAN DAN KLAIM PELAPOR */
@media (max-width: 600px) {
    .pelapor-page-surface > .pelapor-content-panel {
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        padding: 12px !important;
        box-sizing: border-box !important;
        overflow: hidden !important;
    }

    .pelapor-content-panel .page-heading {
        display: flex !important;
        flex-direction: column !important;
        align-items: stretch !important;
        gap: 12px !important;
        width: 100% !important;
    }

    .pelapor-content-panel .page-heading h1 {
        font-size: 19px !important;
        overflow-wrap: anywhere !important;
    }

    .pelapor-content-panel .page-heading .primary-button {
        display: flex !important;
        width: 100% !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
        text-align: center !important;
    }

    .pelapor-content-panel .summary-grid {
        display: grid !important;
        grid-template-columns: minmax(0, 1fr) !important;
        gap: 10px !important;
        width: 100% !important;
    }

    .pelapor-content-panel .summary-card {
        width: 100% !important;
        min-width: 0 !important;
        box-sizing: border-box !important;
        padding: 13px !important;
    }

    .pelapor-content-panel .table-wrapper {
        display: block !important;
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        overflow-x: auto !important;
        overflow-y: hidden !important;
        -webkit-overflow-scrolling: touch !important;
        overscroll-behavior-x: contain !important;
        touch-action: pan-x pan-y !important;
    }

    .pelapor-content-panel .table-wrapper table {
        width: 680px !important;
        min-width: 680px !important;
        max-width: none !important;
        table-layout: auto !important;
    }

    .pelapor-content-panel .table-wrapper th,
    .pelapor-content-panel .table-wrapper td {
        white-space: normal !important;
        overflow-wrap: anywhere !important;
        padding: 9px 8px !important;
    }

    .pelapor-content-panel .status,
    .pelapor-content-panel .action-button {
        max-width: 100% !important;
        white-space: normal !important;
        overflow-wrap: anywhere !important;
    }

    .pelapor-content-panel .pagination {
        display: flex !important;
        flex-wrap: wrap !important;
        gap: 5px !important;
        max-width: 100% !important;
        overflow-x: auto !important;
    }

    .pelapor-content-panel .notification,
    .pelapor-content-panel .alert {
        max-width: 100% !important;
        box-sizing: border-box !important;
        overflow-wrap: anywhere !important;
    }
}

@media (max-width: 360px) {
    .pelapor-page-surface > .pelapor-content-panel {
        padding: 10px !important;
    }

    .pelapor-content-panel .summary-card {
        padding: 11px !important;
    }

    .pelapor-content-panel .table-wrapper th,
    .pelapor-content-panel .table-wrapper td {
        padding: 8px 6px !important;
    }
}
</style>
@endpush

@section('content')
<div class="pelapor-content-panel">

<div class="page-heading">



        <a
            href="{{ route('pelapor.laporan-kehilangan.create') }}"
            class="primary-button"
        >
            + Buat Laporan Kehilangan
        </a>

    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    <!-- Ringkasan -->
    <section class="summary-grid">

        <div class="summary-card">
            <div class="summary-number">
                {{ $jumlahLaporanAktif }}
            </div>

            <div class="summary-label">
                Laporan Kehilangan Aktif
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-number">
                {{ $jumlahKlaimMenunggu }}
            </div>

            <div class="summary-label">
                Klaim Menunggu Verifikasi
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-number">
                {{ $jumlahKlaimDisetujui }}
            </div>

            <div class="summary-label">
                Klaim Disetujui
            </div>
        </div>

    </section>

    <!-- Tabel Laporan Kehilangan -->
    <section>

        <h2 class="section-title">Laporan Kehilangan</h2>

        <div class="table-wrapper">

            <table>
                <thead>
                    <tr>

                        <th>Nama Barang</th>
                        <th>Tanggal Hilang</th>
                        <th>Lokasi Hilang</th>
                        <th>Kampus</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($laporan as $item)

                        <tr>
                            <td>{{ $item->nama_barang }}</td>

                            <td>
                                {{ $item->tanggal_hilang->translatedFormat('d M Y') }}
                            </td>

                            <td>{{ $item->lokasi_hilang }}</td>

                            <td>
                                {{ $item->kampus->nama_kampus ?? '-' }}
                            </td>

                            <td>
                                @php
                                    $statusLaporanClass = match ($item->status) {
                                        'Diajukan' => 'status-pending',
                                        'Dalam Penanganan', 'Menunggu Informasi' => 'status-other',
                                        'Selesai' => 'status-approved',
                                        'Ditolak' => 'status-rejected',
                                        default => 'status-other',
                                    };
                                @endphp

                                <span class="status {{ $statusLaporanClass }}">
                                    {{ $item->status }}
                                </span>
                            </td>

                            <td>
                                @if ($item->status === 'Diajukan')

                                    <a
                                        href="{{ route('pelapor.laporan-kehilangan.edit', ['laporan' => $item->id_laporan]) }}"
                                        class="action-button"
                                    >
                                        Ubah
                                    </a>

                                @endif

                                @if ($item->status === 'Menunggu Informasi' || $item->pesan_count > 0)

                                    <a
                                        href="{{ route('pelapor.laporan-kehilangan.percakapan', $item->id_laporan) }}"
                                        class="action-button"
                                    >
                                        Lihat Percakapan
                                    </a>

                                @endif
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="empty">
                                Belum ada laporan kehilangan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>

        </div>

        <div class="pagination">
            {{ $laporan->links() }}
        </div>

    </section>

    <!-- Tabel Klaim -->
    <section class="claim-table-section">

        <h2 class="section-title">Klaim Saya</h2>

        <div class="table-wrapper">

            <table>
                <thead>
                    <tr>

                        <th>Barang</th>
                        <th>Tanggal Klaim</th>
                        <th>Status</th>
                        <th>Catatan Admin</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($klaim as $item)

                        <tr>
                            <td>
                                {{ $item->barangDitemukan->nama_publik ?? '-' }}
                            </td>

                            <td>
                                {{ $item->tanggal_klaim->translatedFormat('d M Y') }}
                            </td>

                            <td>
                                @php
                                    $statusKlaim = $item->penyerahan ? 'Diserahkan' : $item->status;
                                    $statusClass = match ($statusKlaim) {
                                        'Menunggu Verifikasi' => 'status-pending',
                                        'Disetujui', 'Diserahkan' => 'status-approved',
                                        'Ditolak' => 'status-rejected',
                                        default => 'status-other',
                                    };
                                @endphp

                                <span class="status {{ $statusClass }}">
                                    {{ $statusKlaim }}
                                </span>
                            </td>

                            <td>
                                {{ $item->catatan_admin ?: '-' }}
                            </td>

                            <td>
                                <a
                                    href="{{ route('pelapor.klaim.detail', $item->id_klaim) }}"
                                    class="action-button"
                                >
                                    Lihat Detail
                                </a>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="empty">
                                Belum ada klaim barang.
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>

        </div>

    </section>

    @if ($klaim->contains(fn ($item) => $item->status === 'Disetujui' && !$item->penyerahan))
        <div class="notification">
            &#10003; Kamu memiliki klaim yang disetujui dan masih menunggu proses penyerahan barang. Silakan periksa catatan Admin pada tabel Klaim Saya untuk informasi lebih lanjut.
        </div>
    @endif

    @if ($klaim->contains(fn ($item) => $item->penyerahan !== null))
        <div class="notification">
            &#10003; Barang dari klaim yang disetujui telah diserahkan. Silakan periksa detail klaim untuk melihat informasi penyerahan.
        </div>
    @endif

</div>
@endsection
