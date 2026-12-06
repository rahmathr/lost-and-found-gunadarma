@extends('pelapor.layouts.app')

@section('title', 'Riwayat Klaim Saya - Lost & Found Gundar')
@section('heading', 'Riwayat Klaim Saya')
@section('active', 'riwayat')

@push('styles')
<style>
.pelapor-content-panel .claim-status-badge{display:inline-flex;align-items:center;justify-content:center;min-width:94px;max-width:100%;padding:6px 11px;border:1px solid transparent;border-radius:999px;font-size:12px;font-weight:700;line-height:1.25;text-align:center;white-space:normal;overflow-wrap:anywhere}
.pelapor-content-panel .claim-status-badge.is-done{background:#eaf8ef;border-color:#b7e4c7;color:#166534}
.pelapor-content-panel .claim-status-badge.is-rejected{background:#fff0f0;border-color:#f2c0c0;color:#991b1b}
.pelapor-content-panel .claim-status-badge.is-pending{background:#fff7df;border-color:#f2d98d;color:#8a6200}
.pelapor-content-panel .claim-status-badge.is-progress{background:#f2eafa;border-color:#ddc6ef;color:#63368b}

/* FIX MOBILE RIWAYAT KLAIM PELAPOR */
@media (max-width: 600px) {
    .pelapor-page-surface > .pelapor-content-panel {
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        padding: 12px !important;
        box-sizing: border-box !important;
        overflow: hidden !important;
    }

    .pelapor-content-panel > p {
        display: flex !important;
        flex-direction: column !important;
        gap: 8px !important;
        width: 100% !important;
    }

    .pelapor-content-panel > p a {
        display: flex !important;
        justify-content: center !important;
        align-items: center !important;
        width: 100% !important;
        min-height: 42px !important;
        margin: 0 !important;
        box-sizing: border-box !important;
        text-align: center !important;
    }

    .pelapor-riwayat-table-wrap {
        display: block !important;
        width: 100% !important;
        max-width: 100% !important;
        overflow-x: auto !important;
        overflow-y: hidden !important;
        -webkit-overflow-scrolling: touch !important;
        overscroll-behavior-x: contain !important;
        touch-action: pan-x pan-y !important;
    }

    .pelapor-riwayat-table-wrap table {
        width: 760px !important;
        min-width: 760px !important;
        max-width: none !important;
        table-layout: auto !important;
    }

    .pelapor-riwayat-table-wrap th,
    .pelapor-riwayat-table-wrap td {
        padding: 9px 8px !important;
        white-space: normal !important;
        overflow-wrap: anywhere !important;
        vertical-align: middle !important;
    }

    .pelapor-content-panel .claim-status-badge {
        min-width: 90px !important;
        max-width: 130px !important;
    }

    .pelapor-riwayat-table-wrap .action-button {
        display: inline-flex !important;
        min-width: 65px !important;
        min-height: 38px !important;
        white-space: nowrap !important;
    }

    .pelapor-content-panel > div[style*="margin-top"] {
        max-width: 100% !important;
        overflow-x: auto !important;
    }
}

@media (max-width: 360px) {
    .pelapor-page-surface > .pelapor-content-panel {
        padding: 10px !important;
    }
}

/* FIX MOBILE PESAN KOSONG RIWAYAT KLAIM */
.pelapor-riwayat-empty {
    width: 100%;
    padding: 22px 14px;
    box-sizing: border-box;
    border: 1px solid #e8e1ef;
    border-radius: 10px;
    background: #faf8fc;
    color: #6b6175;
    font-size: 13px;
    line-height: 1.6;
    text-align: center;
}
</style>
@endpush

@section('content')
<div class="pelapor-content-panel">

<p>
        <a href="{{ route('dashboard.pelapor') }}" class="secondary">
            Kembali ke Dashboard
        </a>

        <a href="{{ route('pelapor.klaim.index') }}" class="secondary">
            Lihat Barang Tersedia
        </a>
    </p>

    @if (session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

@if ($klaim->count() > 0)
    <div class="pelapor-riwayat-table-wrap">
    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Barang</th>
                <th>Tanggal Klaim</th>
                <th>Status</th>
                <th>Catatan Admin</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($klaim as $item)
                <tr>
                    <td>{{ $klaim->firstItem() + $loop->index }}</td>
                    <td>{{ $item->barangDitemukan->nama_publik ?? '-' }}</td>
                    <td>{{ $item->tanggal_klaim->format('d-m-Y H:i') }}</td>
                    @php
                        $statusRiwayat = $item->penyerahan ? 'Diserahkan' : $item->status;
                        $kelasStatus = match ($statusRiwayat) {
                            'Diserahkan', 'Disetujui' => 'is-done',
                            'Ditolak' => 'is-rejected',
                            'Menunggu Verifikasi', 'Diajukan' => 'is-pending',
                            default => 'is-progress',
                        };
                    @endphp
                    <td style="text-align:center;vertical-align:middle;">
                        <span class="claim-status-badge {{ $kelasStatus }}">{{ $statusRiwayat }}</span>
                    </td>
                    <td>{{ $item->catatan_admin ?? '-' }}</td>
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
                    <td colspan="6" style="text-align:center;">
                        Kamu belum pernah mengajukan klaim.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    </div>

    @else
    <div class="pelapor-riwayat-empty">
        Belum ada riwayat klaim yang dapat ditampilkan.
    </div>
@endif
<div style="margin-top:20px;">
        {{ $klaim->links() }}
    </div>

</div>
@endsection
