@extends('satpam.layouts.app')

@section('title', 'Riwayat Penerimaan')
@section('heading', 'Riwayat Penerimaan')

@push('styles')
<style>
.satpam-history-page {
    width: 100%;
    max-width: 100%;
    min-width: 0;
    margin: 0 auto;
    color: #30283a;
}

.satpam-history-page *,
.satpam-history-page *::before,
.satpam-history-page *::after {
    box-sizing: border-box;
}

/* FILTER */
.satpam-history-page .lf-filter {
    display: grid;
    grid-template-columns: repeat(3, minmax(150px, 1fr)) auto;
    align-items: end;
    gap: 12px;
    margin-bottom: 18px;
    padding: 16px;
    border: 1px solid #e7e0ef;
    border-radius: 9px;
    background: #fff;
}

.satpam-history-page .lf-filter__field {
    min-width: 0;
}

.satpam-history-page .lf-filter label {
    display: block;
    margin-bottom: 7px;
    color: #49365e;
    font-size: 13px;
    font-weight: 600;
}

.satpam-history-page .lf-filter input,
.satpam-history-page .lf-filter select {
    display: block;
    width: 100%;
    min-width: 0;
    min-height: 40px;
    padding: 9px 11px;
    border: 1px solid #dcd3e5;
    border-radius: 7px;
    background: #fff;
    color: #30283a;
    font-family: Arial, Helvetica, sans-serif;
    font-size: 14px;
}

.satpam-history-page .lf-filter input:focus,
.satpam-history-page .lf-filter select:focus {
    outline: none;
    border-color: #62408b;
    box-shadow: 0 0 0 3px rgba(98, 64, 139, .12);
}

.satpam-history-page .lf-filter__actions {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px;
}

/* TOMBOL */
.satpam-history-page .satpam-action {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 40px;
    padding: 9px 15px;
    border: 1px solid transparent;
    border-radius: 7px;
    font-family: Arial, Helvetica, sans-serif;
    font-size: 14px;
    font-weight: 600;
    line-height: 1.3;
    text-decoration: none;
    text-align: center;
    white-space: nowrap;
    cursor: pointer;
    transition: background-color .18s ease, border-color .18s ease, color .18s ease;
}

.satpam-history-page .satpam-action-primary {
    background: #4b2d73 !important;
    border-color: #4b2d73 !important;
    color: #fff !important;
}

.satpam-history-page .satpam-action-primary:hover {
    background: #62408b !important;
    border-color: #62408b !important;
    color: #fff !important;
}

.satpam-history-page .satpam-action-secondary {
    background: #f1edf5 !important;
    border-color: #e2d9eb !important;
    color: #49365e !important;
}

.satpam-history-page .satpam-action-secondary:hover {
    background: #e8e0ef !important;
    border-color: #d5c8e1 !important;
    color: #392451 !important;
}

.satpam-history-page .satpam-action:focus-visible {
    outline: 3px solid rgba(98, 64, 139, .25);
    outline-offset: 2px;
}

/* ALERT */
.satpam-history-page .alert {
    padding: 12px 14px;
    margin-bottom: 15px;
    border: 1px solid #fecdd3;
    border-radius: 7px;
    background: #fff1f2;
    color: #9f1239;
    font-size: 13px;
    line-height: 1.5;
}

/* TABEL */
.satpam-history-page .table-scroll {
    width: 100%;
    max-width: 100%;
    overflow-x: auto;
    overscroll-behavior-x: contain;
    border: 1px solid #e7e0ef;
    border-radius: 9px;
    background: #fff;
}

.satpam-history-page table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    font-size: 13px;
    line-height: 1.45;
}

.satpam-history-page th,
.satpam-history-page td {
    padding: 11px 12px;
    border-bottom: 1px solid #eee9f2;
    text-align: left;
    vertical-align: middle;
    overflow-wrap: anywhere;
}

.satpam-history-page th {
    background: #f0eaf6;
    color: #392451;
    font-weight: 700;
}

.satpam-history-page tbody tr:nth-child(even) {
    background: #faf8fc;
}

.satpam-history-page tbody tr:hover {
    background: #f5f0f9;
}

.satpam-history-page tbody tr:last-child td {
    border-bottom: 0;
}

.satpam-history-page .empty {
    padding: 22px;
    color: #766b80;
    text-align: center;
}

/* BADGE STATUS */
.satpam-history-page .status {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    max-width: 100%;
    padding: 5px 9px;
    border: 1px solid transparent;
    border-radius: 7px;
    font-size: 12px;
    font-weight: 600;
    line-height: 1.4;
    white-space: normal;
    overflow-wrap: anywhere;
}

.satpam-history-page .menunggu {
    background: #fff7e6;
    color: #946200;
    border-color: #f3dfad;
}

.satpam-history-page .tervalidasi {
    background: #ecfdf3;
    color: #166534;
    border-color: #bbf7d0;
}

.satpam-history-page .ditolak {
    background: #fff1f2;
    color: #b42318;
    border-color: #fecdd3;
}

.satpam-history-page .proses {
    background: #f1edf5;
    color: #49365e;
    border-color: #e2d9eb;
}

.satpam-history-page .diserahkan {
    background: #eaf1ff;
    color: #244b91;
    border-color: #c8d8fb;
}

/* AKSI DETAIL */
.satpam-history-page .satpam-action-detail {
    min-height: 36px;
    padding: 7px 12px;
    font-size: 13px;
}

/* PAGINATION */
.satpam-history-page .pagination {
    margin-top: 18px;
    overflow-x: auto;
}

@media (max-width: 1000px) {
    .satpam-history-page .lf-filter {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 760px) {
    .satpam-history-page .table-scroll table {
        min-width: 760px;
    }
}


/* FIX MOBILE RIWAYAT PENERIMAAN SATPAM FINAL */
@media (max-width: 520px) {
    .satpam-history-page {
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        padding: 0 10px !important;
        overflow: hidden !important;
    }

    .satpam-history-page form.lf-filter {
        display: grid !important;
        grid-template-columns: minmax(0, 1fr) !important;
        grid-auto-flow: row !important;
        align-items: stretch !important;
        gap: 10px !important;
        width: 100% !important;
        min-width: 0 !important;
        margin-bottom: 14px !important;
        padding: 12px !important;
        overflow: visible !important;
    }

    .satpam-history-page .lf-filter__field {
        display: flex !important;
        flex: 0 0 auto !important;
        flex-direction: column !important;
        width: 100% !important;
        min-width: 0 !important;
        max-width: 100% !important;
        margin: 0 !important;
    }

    .satpam-history-page .lf-filter__field input,
    .satpam-history-page .lf-filter__field select {
        width: 100% !important;
        min-width: 0 !important;
        max-width: 100% !important;
        min-height: 42px !important;
        box-sizing: border-box !important;
        font-size: 16px !important;
    }

    .satpam-history-page .lf-filter__actions {
        display: grid !important;
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        width: 100% !important;
        min-width: 0 !important;
        gap: 8px !important;
        margin: 0 !important;
    }

    .satpam-history-page .lf-filter__actions .satpam-action {
        width: 100% !important;
        min-width: 0 !important;
        min-height: 42px !important;
        padding: 9px 6px !important;
        box-sizing: border-box !important;
        white-space: normal !important;
    }

    .satpam-history-page .table-scroll {
        width: 100% !important;
        max-width: 100% !important;
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch;
    }

    .satpam-history-page .table-scroll table {
        width: 760px !important;
        min-width: 760px !important;
    }

    .satpam-history-page th,
    .satpam-history-page td {
        padding: 9px 8px !important;
        overflow-wrap: anywhere !important;
    }

    .satpam-history-page .pagination {
        max-width: 100% !important;
        overflow-x: auto !important;
    }
}

@media (max-width: 360px) {
    .satpam-history-page {
        padding: 0 8px !important;
    }

    .satpam-history-page form.lf-filter {
        padding: 10px !important;
    }

    .satpam-history-page th,
    .satpam-history-page td {
        padding: 8px 6px !important;
    }
}

/* FIX MOBILE TOMBOL FILTER RIWAYAT SATPAM */
@media (max-width: 520px) {
    .satpam-history-page form.lf-filter .lf-filter__actions {
        display: grid !important;
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        grid-column: 1 / -1 !important;
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        box-sizing: border-box !important;
        overflow: hidden !important;
    }

    .satpam-history-page form.lf-filter .lf-filter__actions > * {
        display: flex !important;
        justify-content: center !important;
        align-items: center !important;
        width: 100% !important;
        min-width: 0 !important;
        max-width: 100% !important;
        margin: 0 !important;
        padding: 8px 4px !important;
        box-sizing: border-box !important;
    }
}

/* PENYESUAIAN UKURAN TOMBOL AKSI RIWAYAT */
.satpam-history-page td:last-child {
    white-space: nowrap !important;
}

.satpam-history-page td:last-child .satpam-action {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    box-sizing: border-box !important;
    width: auto !important;
    min-width: 76px !important;
    min-height: 40px !important;
    height: 40px !important;
    padding: 0 16px !important;
    border-radius: 6px !important;
    font-size: 14px !important;
    font-weight: 600 !important;
    line-height: 20px !important;
    white-space: nowrap !important;
    vertical-align: middle;
}
</style>
@endpush

@section('content')
<div class="content satpam-history-page">


@if ($errors->any())
        <div class="alert">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- FILTER RIWAYAT --}}
    <form
        method="GET"
        action="{{ route('satpam.riwayat-penerimaan.index') }}"
        class="lf-filter"
    >
        <div class="lf-filter__field">
            <label for="satpam-tanggal-mulai">Dari Tanggal</label>

            <input
                id="satpam-tanggal-mulai"
                type="date"
                name="tanggal_mulai"
                value="{{ request('tanggal_mulai') }}"
            >
        </div>

        <div class="lf-filter__field">
            <label for="satpam-tanggal-selesai">Sampai Tanggal</label>

            <input
                id="satpam-tanggal-selesai"
                type="date"
                name="tanggal_selesai"
                value="{{ request('tanggal_selesai') }}"
            >
        </div>

        <div class="lf-filter__field">
            <label for="satpam-status">Status</label>

            <select id="satpam-status" name="status">
                <option value="">Semua Status</option>

                @foreach ([
                    'Diterima Satpam',
                    'Dipublikasikan',
                    'Ditolak',
                    'Dalam Proses Penyerahan',
                    'Diserahkan'
                ] as $status)
                    <option
                        value="{{ $status }}"
                        @selected(request('status') === $status)
                    >
                        {{ $status }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="lf-filter__actions">
            <button
                type="submit"
                class="satpam-action satpam-action-primary"
            >
                Terapkan
            </button>

            <a
                href="{{ route('satpam.riwayat-penerimaan.index') }}"
                class="satpam-action satpam-action-secondary"
            >
                Atur Ulang
            </a>
        </div>
    </form>

    {{-- TABEL RIWAYAT --}}
    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th>Barang</th>
                    <th>Tanggal Ditemukan</th>
                    <th>Lokasi Ditemukan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($barangTemuan as $item)
                    @php
                        $statusClass = match ($item->status) {
                            'Diterima Satpam' => 'menunggu',
                            'Dipublikasikan' => 'tervalidasi',
                            'Ditolak' => 'ditolak',
                            'Dalam Proses Penyerahan' => 'proses',
                            'Diserahkan' => 'diserahkan',
                            default => '',
                        };
                    @endphp

                    <tr>
                        <td>{{ $item->nama_publik }}</td>

                        <td>
                            {{ $item->tanggal_ditemukan->format('d M Y') }}
                        </td>

                        <td>{{ $item->lokasi_ditemukan }}</td>

                        <td>
                            <span class="status {{ $statusClass }}">
                                {{ $item->status }}
                            </span>
                        </td>

                        <td>

                            <a
                                href="{{ route('satpam.riwayat-penerimaan.show', $item->id_barang) }}"
                                class="satpam-action satpam-action-secondary satpam-action-detail"
                            >
                                Lihat Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty">
                            Belum ada riwayat penerimaan barang.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $barangTemuan->links() }}
    </div>

</div>
@endsection
