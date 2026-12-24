@extends('admin.layouts.app')

@section('title', 'Kelola Laporan Kehilangan')
@section('heading', 'Kelola Laporan Kehilangan')

@section('pageStyles')
<style>
    .admin-laporan-kehilangan-index {
        font-family: Arial, Helvetica, sans-serif;
        color: #333;
    }

    .admin-laporan-kehilangan-index .content {
        padding: 20px;
    }

    .admin-laporan-kehilangan-index .panel {
        width: 100%;
        overflow-x: auto;
        background: #fff;
        border: 1px solid #e2d9eb;
        border-radius: 8px;
    }

    .admin-laporan-kehilangan-index table {
        width: 100%;
        min-width: 750px;
        border-collapse: collapse;
    }

    .admin-laporan-kehilangan-index th,
    .admin-laporan-kehilangan-index td {
        padding: 11px 12px;
        border-bottom: 1px solid #eee;
        text-align: left;
        font-size: 13px;
        line-height: 1.5;
        vertical-align: middle;
    }

    .admin-laporan-kehilangan-index th {
        background: #f1edf5;
        color: #49365e;
        font-weight: 700;
        white-space: nowrap;
    }

    .admin-laporan-kehilangan-index tbody tr:nth-child(even) {
        background: #faf9fc;
    }

    .admin-laporan-kehilangan-index tbody tr:hover {
        background: #f5f1f8;
    }

    .admin-laporan-kehilangan-index .status {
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

    .admin-laporan-kehilangan-index .status-pending {
        background: #fff4db;
        border-color: #edcf91;
        color: #80520b;
    }

    .admin-laporan-kehilangan-index .status-other {
        background: #f1edf5;
        border-color: #cbb9dc;
        color: #62408b;
    }

    .admin-laporan-kehilangan-index .status-approved {
        background: #e8f5e9;
        border-color: #a5d6a7;
        color: #256b35;
    }

    .admin-laporan-kehilangan-index .status-rejected {
        background: #fdecea;
        border-color: #e8b4af;
        color: #b42318;
    }

    .admin-laporan-kehilangan-index .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 36px;
        padding: 8px 13px;
        border: 1px solid transparent;
        border-radius: 7px;
        text-decoration: none;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.4;
        cursor: pointer;
        white-space: nowrap;
    }

    .admin-laporan-kehilangan-index .btn-primary {
        background: #4b2d73;
        border-color: #4b2d73;
        color: #fff;
    }

    .admin-laporan-kehilangan-index .btn-primary:hover {
        background: #62408b;
        border-color: #62408b;
        color: #fff;
    }

    .admin-laporan-kehilangan-index .alert {
        padding: 12px 14px;
        margin-bottom: 16px;
        border: 1px solid #a5d6a7;
        border-radius: 7px;
        background: #e8f5e9;
        color: #256b35;
        font-size: 14px;
    }

    .admin-laporan-kehilangan-index .empty-state {
        padding: 25px 15px;
        text-align: center;
        color: #777;
    }

    .admin-laporan-kehilangan-index .pagination {
        padding: 15px;
    }

    @media (max-width: 700px) {
        .admin-laporan-kehilangan-index .content {
            padding: 12px;
        }
    }

/* FIX MOBILE LAPORAN KEHILANGAN ADMIN */
@media (max-width: 600px) {
    .admin-laporan-kehilangan-index {
        width: 100%;
        min-width: 0;
        max-width: 100%;
    }

    .admin-laporan-kehilangan-index .content {
        width: 100%;
        min-width: 0;
        max-width: 100%;
        padding: 12px;
    }

    .admin-laporan-kehilangan-index form.lf-filter {
        display: flex !important;
        flex-direction: column !important;
        align-items: stretch !important;
        width: 100% !important;
        min-width: 0 !important;
        max-width: 100% !important;
        gap: 12px !important;
        padding: 12px !important;
        overflow: visible !important;
    }

    .admin-laporan-kehilangan-index form.lf-filter .lf-filter__field {
        width: 100% !important;
        min-width: 0 !important;
        max-width: 100% !important;
        flex: 1 1 auto !important;
    }

    .admin-laporan-kehilangan-index form.lf-filter input,
    .admin-laporan-kehilangan-index form.lf-filter select {
        width: 100% !important;
        min-width: 0 !important;
        max-width: 100% !important;
    }

    .admin-laporan-kehilangan-index form.lf-filter .lf-filter__actions {
        display: flex !important;
        flex-direction: row !important;
        flex-wrap: wrap !important;
        width: 100% !important;
        min-width: 0 !important;
        gap: 8px !important;
    }

    .admin-laporan-kehilangan-index form.lf-filter .lf-filter__actions button,
    .admin-laporan-kehilangan-index form.lf-filter .lf-filter__actions a {
        flex: 1 1 0 !important;
        min-width: 0 !important;
        text-align: center;
    }

    .admin-laporan-kehilangan-index .panel {
        display: block;
        width: 100%;
        min-width: 0;
        max-width: 100%;
        overflow-x: auto;
        overflow-y: hidden;
        overscroll-behavior-x: contain;
        -webkit-overflow-scrolling: touch;
    }

    .admin-laporan-kehilangan-index table {
        width: 100%;
        min-width: 750px;
    }

    .admin-laporan-kehilangan-index .pagination {
        min-width: 0;
        max-width: 100%;
        overflow-x: auto;
    }

    .admin-laporan-kehilangan-index .pagination nav,
    .admin-laporan-kehilangan-index .pagination nav div {
        max-width: 100%;
        flex-wrap: wrap;
    }
}

@media (max-width: 380px) {
    .admin-laporan-kehilangan-index .content {
        padding: 10px;
    }
}
</style>
@endsection

@section('content')
<div class="admin-kampus-page admin-laporan-kehilangan-index">
    <section class="content">
    {{-- BREADCRUMB --}}
    @if(session('success'))
            <div class="alert">
                {{ session('success') }}
            </div>
        @endif

        <form
            method="GET"
            action="{{ route('admin.laporan-kehilangan.index') }}"
            class="lf-filter">

            <div class="lf-filter__field lf-filter__field--search">
                <label for="laporan-search">Cari laporan</label>
                <input
                    id="laporan-search"
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nama barang / pelapor...">
            </div>

            <div class="lf-filter__field">
                <label for="laporan-status">Status</label>
                <select id="laporan-status" name="status">
                    <option value="">Semua Status</option>

                    @foreach($daftarStatus as $status)
                        <option
                            value="{{ $status }}"
                            @selected(request('status') === $status)>
                            {{ $status }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="lf-filter__actions">
                <button type="submit">Terapkan</button>

                <a href="{{ route('admin.laporan-kehilangan.index') }}">
                    Atur Ulang
                </a>
            </div>
        </form>

        <div class="panel">
            <table>
                <thead>
                    <tr>
                        <th>Pelapor</th>
                        <th>Barang</th>
                        <th>Tgl Hilang</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($laporan as $item)
                        <tr>
                            <td>{{ $item->pelapor->nama ?? '-' }}</td>

                            <td>{{ $item->nama_barang }}</td>

                            <td>
                                {{ $item->tanggal_hilang
                                    ? \Carbon\Carbon::parse($item->tanggal_hilang)->translatedFormat('d M Y')
                                    : '-' }}
                            </td>

                            <td>{{ $item->lokasi_hilang }}</td>

                            <td>
                                <span class="status {{ match ($item->status) {
                                    'Diajukan' => 'status-pending',
                                    'Dalam Penanganan', 'Menunggu Informasi' => 'status-other',
                                    'Selesai' => 'status-approved',
                                    'Ditolak' => 'status-rejected',
                                    default => 'status-other',
                                } }}">
                                    {{ $item->status }}
                                </span>
                            </td>

                            <td>
                                <a
                                    class="btn btn-primary"
                                    href="{{ route('admin.laporan-kehilangan.show', $item->id_laporan) }}">
                                    Proses
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">
                                Belum ada laporan kehilangan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            @if($laporan->hasPages())
                <div class="pagination">
                    {{ $laporan->withQueryString()->links() }}
                </div>
            @endif
        </div>

    </section>
</div>
@endsection
