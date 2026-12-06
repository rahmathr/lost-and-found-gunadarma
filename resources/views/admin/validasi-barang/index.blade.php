@extends('admin.layouts.app')

@section('title', 'Antrean Validasi Barang')
@section('heading', 'Antrean Validasi Barang')

@section('pageStyles')
<style>
    .admin-validasi-barang-index {
        font-family: Arial, Helvetica, sans-serif;
        color: #30283a;
    }

    .admin-validasi-barang-index .validasi-alert {
        padding: 12px 14px;
        margin-bottom: 16px;
        border-radius: 7px;
        font-size: 13px;
        line-height: 1.5;
    }

    .admin-validasi-barang-index .validasi-alert-success {
        border: 1px solid #a7e7bc;
        background: #dcfce7;
        color: #166534;
    }

    .admin-validasi-barang-index .validasi-alert-error {
        border: 1px solid #fecaca;
        background: #fff1f0;
        color: #b42318;
    }

    /* Filter */
    .admin-validasi-barang-index .validasi-filter {
        display: grid;
        grid-template-columns: minmax(200px, 2fr) minmax(160px, 1fr) minmax(150px, 1fr);
        align-items: end;
        gap: 12px;
        margin-bottom: 18px;
        padding: 16px;
        border: 1px solid #e2d9eb;
        border-radius: 9px;
        background: #fff;
        box-shadow: 0 2px 8px rgba(35, 22, 49, .04);
    }

    .admin-validasi-barang-index .validasi-filter-field {
        min-width: 0;
    }

    .admin-validasi-barang-index .validasi-filter-field label {
        display: block;
        margin-bottom: 7px;
        color: #49365e;
        font-size: 13px;
        font-weight: 600;
    }

    .admin-validasi-barang-index .validasi-filter-field input,
    .admin-validasi-barang-index .validasi-filter-field select {
        box-sizing: border-box;
        width: 100%;
        height: 42px;
        min-height: 42px;
        margin: 0;
        padding: 9px 12px;
        border: 1px solid #d8cfe2;
        border-radius: 7px;
        background: #fff;
        color: #30283a;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 13px;
    }

    .admin-validasi-barang-index .validasi-filter-field input:focus,
    .admin-validasi-barang-index .validasi-filter-field select:focus {
        outline: none;
        border-color: #4b2d73;
        box-shadow: 0 0 0 3px rgba(75, 45, 115, .10);
    }

    .admin-validasi-barang-index .validasi-filter-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        grid-column: 1 / -1;
    }

    .admin-validasi-barang-index .validasi-btn {
        box-sizing: border-box;
        display: inline-flex;
        min-height: 40px;
        align-items: center;
        justify-content: center;
        padding: 9px 15px;
        border: 1px solid transparent;
        border-radius: 7px;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.2;
        text-decoration: none;
        white-space: nowrap;
        cursor: pointer;
        transition: background .15s ease, border-color .15s ease;
    }

    .admin-validasi-barang-index .validasi-btn-primary {
        border-color: #4b2d73;
        background: #4b2d73;
        color: #fff;
    }

    .admin-validasi-barang-index .validasi-btn-primary:hover {
        border-color: #62408b;
        background: #62408b;
        color: #fff;
    }

    .admin-validasi-barang-index .validasi-btn-secondary {
        border-color: #e2d9eb;
        background: #f1edf5;
        color: #49365e;
    }

    .admin-validasi-barang-index .validasi-btn-secondary:hover {
        border-color: #d5c7e2;
        background: #e8def1;
        color: #49365e;
    }

    /* Tabel */
    .admin-validasi-barang-index .validasi-table-wrapper {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #e2d9eb;
        border-radius: 9px;
        background: #fff;
        box-shadow: 0 2px 8px rgba(35, 22, 49, .04);
    }

    .admin-validasi-barang-index .validasi-table {
        width: 100%;
        min-width: 760px;
        border-collapse: collapse;
        background: #fff;
    }

    .admin-validasi-barang-index .validasi-table th,
    .admin-validasi-barang-index .validasi-table td {
        padding: 11px 12px;
        border-bottom: 1px solid #e9e3ef;
        text-align: left;
        vertical-align: middle;
        font-size: 13px;
        line-height: 1.45;
    }

    .admin-validasi-barang-index .validasi-table th {
        background: #f1edf5;
        color: #49365e;
        font-weight: 700;
        white-space: nowrap;
    }

    .admin-validasi-barang-index .validasi-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .admin-validasi-barang-index .validasi-table tbody tr:nth-child(even) {
        background: #fbf9fd;
    }

    .admin-validasi-barang-index .validasi-table tbody tr:hover {
        background: #f5f0fa;
    }

    .admin-validasi-barang-index .validasi-table td:first-child {
        min-width: 150px;
        font-weight: 600;
        color: #49365e;
    }

    .admin-validasi-barang-index .validasi-table td:nth-child(2) {
        min-width: 150px;
        white-space: normal;
    }

    .admin-validasi-barang-index .validasi-table td:nth-child(4) {
        min-width: 140px;
        white-space: normal;
    }

    .admin-validasi-barang-index .validasi-status-cell {
        text-align: center;
        vertical-align: middle;
    }

    .admin-validasi-barang-index .validasi-status-cell .status {
        display: inline-flex;
        width: max-content;
        max-width: 150px;
        min-width: 0;
        min-height: 30px;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        padding: 5px 10px;
        border: 1px solid transparent;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.3;
        text-align: center;
        white-space: normal;
        overflow-wrap: anywhere;
    }

    .admin-validasi-barang-index .status.waiting {
        border-color: #f2d98d;
        background: #fff7df;
        color: #805b12;
    }

    .admin-validasi-barang-index .status.checking {
        border-color: #ddc6ef;
        background: #f2eafa;
        color: #63368b;
    }

    .admin-validasi-barang-index .status.ready {
        border-color: #b7e4c7;
        background: #eaf8ef;
        color: #166534;
    }

    .admin-validasi-barang-index .status.published {
        border-color: #b7e4c7;
        background: #eaf8ef;
        color: #166534;
    }

    .admin-validasi-barang-index .status.rejected {
        border-color: #f2c0c0;
        background: #fff0f0;
        color: #991b1b;
    }

    .admin-validasi-barang-index .status.handed {
        border-color: #c8d8fb;
        background: #eaf1ff;
        color: #244b91;
    }

    /* Tombol detail */
    .admin-validasi-barang-index .validasi-btn-detail {
        min-height: 36px;
        padding: 8px 12px;
        border-color: #e2d9eb;
        background: #f1edf5;
        color: #49365e;
    }

    .admin-validasi-barang-index .validasi-btn-detail:hover {
        border-color: #d5c7e2;
        background: #e8def1;
        color: #49365e;
    }

    /* Empty state */
    .admin-validasi-barang-index .validasi-empty {
        padding: 28px 15px !important;
        color: #746d7b;
        text-align: center !important;
    }

    /* Informasi jumlah data */
    .admin-validasi-barang-index .validasi-summary {
        margin: 12px 0 0;
        color: #746d7b;
        font-size: 12px;
        line-height: 1.5;
    }

    /* Pagination */
    .admin-validasi-barang-index .validasi-pagination {
        margin-top: 16px;
    }

    .admin-validasi-barang-index .validasi-pagination nav {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }

    .admin-validasi-barang-index .validasi-pagination a,
    .admin-validasi-barang-index .validasi-pagination span[aria-current="page"] {
        border-radius: 6px;
    }

    @media (max-width: 850px) {
        .admin-validasi-barang-index .validasi-filter {
            grid-template-columns: 1fr 1fr;
        }

        .admin-validasi-barang-index .validasi-filter-field:first-child {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 560px) {
        .admin-validasi-barang-index .validasi-filter {
            grid-template-columns: 1fr;
            padding: 12px;
        }

        .admin-validasi-barang-index .validasi-filter-field:first-child {
            grid-column: auto;
        }

        .admin-validasi-barang-index .validasi-filter-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        .admin-validasi-barang-index .validasi-filter-actions .validasi-btn:last-child {
            grid-column: 1 / -1;
        }
    }

/* FIX MOBILE VALIDASI BARANG ADMIN */
@media (max-width: 560px) {
    .admin-validasi-barang-index {
        width: 100%;
        min-width: 0;
        max-width: 100%;
        box-sizing: border-box;
    }

    .admin-validasi-barang-index .validasi-alert {
        max-width: 100%;
        overflow-wrap: anywhere;
        box-sizing: border-box;
    }

    .admin-validasi-barang-index .validasi-filter {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        width: 100%;
        min-width: 0;
        max-width: 100%;
        gap: 12px;
        padding: 12px;
        box-sizing: border-box;
    }

    .admin-validasi-barang-index .validasi-filter-field {
        width: 100%;
        min-width: 0;
        grid-column: auto;
        box-sizing: border-box;
    }

    .admin-validasi-barang-index .validasi-filter-field input,
    .admin-validasi-barang-index .validasi-filter-field select {
        width: 100%;
        min-width: 0;
        max-width: 100%;
        box-sizing: border-box;
        font-size: 16px;
    }

    .admin-validasi-barang-index .validasi-filter-actions {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        width: 100%;
        min-width: 0;
        grid-column: auto;
        gap: 8px;
    }

    .admin-validasi-barang-index .validasi-filter-actions .validasi-btn {
        width: 100%;
        min-width: 0;
        max-width: 100%;
        white-space: normal;
        text-align: center;
        box-sizing: border-box;
    }

    .admin-validasi-barang-index .validasi-table-wrapper {
        width: 100%;
        min-width: 0;
        max-width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        box-sizing: border-box;
    }

    .admin-validasi-barang-index .validasi-table {
        min-width: 760px;
    }

    .admin-validasi-barang-index .validasi-table td {
        overflow-wrap: anywhere;
    }

    .admin-validasi-barang-index .validasi-status-cell .status {
        max-width: 130px;
        white-space: normal;
        overflow-wrap: anywhere;
    }

    .admin-validasi-barang-index .validasi-btn-detail {
        min-width: 76px;
        white-space: normal;
        text-align: center;
    }

    .admin-validasi-barang-index .validasi-pagination {
        width: 100%;
        min-width: 0;
        max-width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .admin-validasi-barang-index .validasi-pagination nav {
        justify-content: flex-start;
        flex-wrap: wrap;
        min-width: 0;
        gap: 5px;
    }

    .admin-validasi-barang-index .validasi-summary {
        max-width: 100%;
        overflow-wrap: anywhere;
    }
}

@media (max-width: 380px) {
    .admin-validasi-barang-index .validasi-filter {
        padding: 10px;
        gap: 10px;
    }

    .admin-validasi-barang-index .validasi-btn {
        padding: 9px 10px;
    }

    .admin-validasi-barang-index .validasi-table th,
    .admin-validasi-barang-index .validasi-table td {
        padding: 9px 10px;
    }
}
</style>
@endsection

@section('content')
<div class="admin-validasi-barang-index">
    {{-- BREADCRUMB --}}
    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="validasi-alert validasi-alert-success" role="alert">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="validasi-alert validasi-alert-error" role="alert">
            {{ session('error') }}
        </div>
    @endif

    {{-- Form pencarian dan filter --}}
    <form
        action="{{ route('admin.validasi-barang.index') }}"
        method="GET"
        class="validasi-filter"
    >
        <div class="validasi-filter-field">
            <label for="validasi-cari">Cari Barang</label>
            <input
                id="validasi-cari"
                type="text"
                name="cari"
                placeholder="Cari nama barang..."
                value="{{ request('cari') }}"
            >
        </div>

        <div class="validasi-filter-field">
            <label for="validasi-status">Status</label>
            <select id="validasi-status" name="status">
                <option value="">Semua Status</option>

                @foreach ($statusPilihan as $status)
                    <option
                        value="{{ $status }}"
                        @selected(request('status') === $status)
                    >
                        {{ $status }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="validasi-filter-field">
            <label for="validasi-sumber">Sumber</label>
            <select id="validasi-sumber" name="sumber">
                <option value="">Semua Sumber</option>
                <option
                    value="Satpam"
                    @selected(request('sumber') === 'Satpam')
                >
                    Satpam
                </option>
                <option
                    value="Langsung"
                    @selected(request('sumber') === 'Langsung')
                >
                    Langsung
                </option>
            </select>
        </div>

        <div class="validasi-filter-actions">
            <button type="submit" class="validasi-btn validasi-btn-primary">
                Terapkan
            </button>

            <a
                href="{{ route('admin.validasi-barang.index') }}"
                class="validasi-btn validasi-btn-secondary"
            >
                Atur Ulang
            </a>

            <a
                href="{{ route('admin.barang-diterima.create') }}"
                class="validasi-btn validasi-btn-secondary"
            >
                + Catat Barang Langsung
            </a>
        </div>
    </form>

    {{-- Tabel antrean barang --}}
    <div class="validasi-table-wrapper">
        <table class="validasi-table">
            <thead>
                <tr>
                    <th>Barang</th>
                    <th>Sumber</th>
                    <th>Tgl Diterima</th>
                    <th>Lokasi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($barangTemuan as $item)
                    <tr>
                        <td>
                            {{ $item->nama_publik }}
                        </td>

                        <td>
                            @if ($item->sumber_penerimaan === 'Satpam')
                                Satpam
                                ({{ $item->satpam->nama ?? '-' }})
                            @else
                                Langsung
                                ({{ $item->adminPenerima->nama ?? '-' }})
                            @endif
                        </td>

                        <td>
                            {{ $item->tanggal_ditemukan
                                ? $item->tanggal_ditemukan->format('d M Y')
                                : '-' }}
                        </td>

                        <td>
                            {{ $item->lokasi_ditemukan }}
                        </td>

                        <td class="validasi-status-cell">
                            @php
                                $statusClass = match ($item->status) {
                                    'Diterima Satpam',
                                    'Diterima Admin' => 'waiting',

                                    'Dalam Pemeriksaan' => 'checking',

                                    'Siap Dipublikasikan' => 'ready',

                                    'Dipublikasikan' => 'published',

                                    'Dalam Proses Penyerahan',
                                    'Diserahkan' => 'handed',

                                    'Ditolak' => 'rejected',

                                    default => '',
                                };
                            @endphp

                            <span class="status {{ $statusClass }}">
                                {{ $item->status }}
                            </span>
                        </td>

                        <td>
                            <a
                                href="{{ route('admin.validasi-barang.show', $item->id_barang) }}"
                                class="validasi-btn validasi-btn-detail"
                            >
                                @if ($item->status === 'Diterima Satpam' || $item->status === 'Diterima Admin')
                                    Periksa
                                @elseif ($item->status === 'Dalam Pemeriksaan')
                                    Lanjutkan
                                @elseif ($item->status === 'Siap Dipublikasikan')
                                    Publikasikan
                                @else
                                    Lihat Detail
                                @endif
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="validasi-empty">
                            Tidak ada barang yang sesuai dengan pencarian.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="validasi-pagination">
        {{ $barangTemuan->links() }}
    </div>

    {{-- Informasi jumlah data --}}
    <p class="validasi-summary">
        Menampilkan {{ $barangTemuan->count() }}
        dari {{ $barangTemuan->total() }} data barang.
    </p>

</div>
@endsection
