@extends('pelapor.layouts.app')

@section('title', 'Dashboard Pelapor - Lost & Found Gundar')
@section('heading', 'Dashboard Pelapor')
@section('active', 'dashboard')

@push('styles')
<style>
/* FIX SPACING AKSI CEPAT PELAPOR */
.pelapor-quick-actions {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 12px;
    width: 100%;
}

.pelapor-quick-actions > .button {
    margin: 0;
}

/* FIX MOBILE AKSI CEPAT PELAPOR */
@media (max-width: 600px) {
    .pelapor-quick-actions {
        display: flex !important;
        flex-direction: column !important;
        align-items: stretch !important;
        gap: 10px !important;
        width: 100% !important;
        min-width: 0 !important;
    }

    .pelapor-quick-actions .button {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        min-height: 42px !important;
        margin: 0 !important;
        padding: 10px 12px !important;
        box-sizing: border-box !important;
        white-space: normal !important;
        text-align: center !important;
        overflow-wrap: anywhere !important;
    }
}
</style>
@endpush
@section('content')


        {{-- Statistik --}}
        <div class="statistics">

            <div class="stat-card">
                <p>Total Laporan Kehilangan</p>
                <h2>{{ $totalLaporan }}</h2>
            </div>

            <div class="stat-card">
                <p>Laporan Diajukan</p>
                <h2>{{ $laporanDiajukan }}</h2>
            </div>

            <div class="stat-card">
                <p>Total Klaim Barang</p>
                <h2>{{ $totalKlaim }}</h2>
            </div>

            <div class="stat-card">
                <p>Klaim Menunggu Verifikasi</p>
                <h2>{{ $klaimMenunggu }}</h2>
            </div>

        </div>

        {{-- Laporan Terbaru --}}
        <section class="section">
            <h2>Laporan Kehilangan Terbaru</h2>

            @if ($laporanTerbaru->isEmpty())
                <p class="empty">Belum ada laporan kehilangan.</p>
            @else
                <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Nama Barang</th>
                            <th>Kampus</th>
                            <th>Tanggal Hilang</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($laporanTerbaru as $laporan)
                            <tr>
                                <td>{{ $laporan->nama_barang }}</td>
                                <td>{{ $laporan->kampus->nama_kampus ?? '-' }}</td>
                                <td>
                                    {{ $laporan->tanggal_hilang
                                        ? \Carbon\Carbon::parse($laporan->tanggal_hilang)->translatedFormat('d M Y')
                                        : '-' }}
                                </td>
                                <td><span class="status {{ match ($laporan->status) {
                                    'Diajukan' => 'status-pending',
                                    'Dalam Penanganan', 'Menunggu Informasi' => 'status-other',
                                    'Selesai' => 'status-approved',
                                    'Ditolak' => 'status-rejected',
                                    default => 'status-other',
                                } }}">{{ $laporan->status }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                </div>
            @endif
        </section>

        {{-- Klaim Terbaru --}}
        <section class="section">
            <h2>Klaim Barang Terbaru</h2>

            @if ($klaimTerbaru->isEmpty())
                <p class="empty">Belum ada klaim barang.</p>
            @else
                <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Nama Barang</th>
                            <th>Kampus</th>
                            <th>Tanggal Klaim</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($klaimTerbaru as $klaim)
                            <tr>
                                <td>
                                    {{ $klaim->barangDitemukan->nama_publik ?? '-' }}
                                </td>

                                <td>
                                    {{ $klaim->barangDitemukan->kampus->nama_kampus ?? '-' }}
                                </td>

                                <td>
                                    {{ $klaim->tanggal_klaim
                                        ? \Carbon\Carbon::parse($klaim->tanggal_klaim)->translatedFormat('d M Y, H:i')
                                        : '-' }}
                                </td>

                                <td><span class="status {{ $klaim->penyerahan ? 'diserahkan' : match ($klaim->status) {
                                    'Menunggu Verifikasi' => 'status-pending',
                                    'Disetujui' => 'status-approved',
                                    'Ditolak' => 'status-rejected',
                                    default => 'status-other',
                                } }}">{{ $klaim->penyerahan ? 'Diserahkan' : $klaim->status }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                </div>
            @endif
        </section>

        {{-- Aksi Cepat --}}
        <section class="section">
            <h2>Aksi Cepat</h2>

            <div class="pelapor-quick-actions">
                <a href="{{ route('pelapor.laporan-kehilangan.create') }}" class="button">
                    + Buat Laporan Kehilangan
                </a>

                <a href="{{ route('pelapor.klaim.index') }}" class="button">
                    Cari Barang Ditemukan
                </a>

                <a href="{{ route('pelapor.klaim.riwayat') }}" class="button">
                    Lihat Riwayat Klaim
                </a>
            </div>
        </section>
@endsection
