@extends('admin.layouts.app')

@section('title', 'Riwayat Penyerahan')
@section('heading', 'Riwayat Penyerahan')

@section('pageStyles')
<style>
    /* =========================================
       RIWAYAT PENYERAHAN
    ========================================= */

    .admin-kampus-admin-penyerahan-riwayat-blade-php .riwayat-penyerahan-page {
        width: 100%;
        min-width: 0;
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php .page-description {
        margin: 0 0 18px;
        color: #756d7d;
        font-size: 14px;
        line-height: 1.6;
    }

    /* =========================================
       NOTIFIKASI
    ========================================= */

    .admin-kampus-admin-penyerahan-riwayat-blade-php .alert-success {
        padding: 12px 15px;
        margin-bottom: 18px;
        background: #dcfce7;
        color: #166534;
        border: 1px solid #a7e7bc;
        border-radius: 7px;
        font-size: 14px;
        line-height: 1.5;
    }

    /* =========================================
       FILTER PENCARIAN
    ========================================= */

    .admin-kampus-admin-penyerahan-riwayat-blade-php .lf-filter {
        display: flex;
        align-items: end;
        flex-wrap: wrap;
        gap: 12px;
        padding: 15px;
        margin: 0 0 18px;
        border: 1px solid #eee8f2;
        border-radius: 9px;
        background: #fff;
        box-shadow: 0 2px 7px rgba(35, 22, 49, .04);
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php .lf-filter > div {
        display: flex;
        flex: 1 1 170px;
        flex-direction: column;
        min-width: 0;
        gap: 6px;
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php .lf-filter label {
        color: #49365e;
        font-size: 13px;
        font-weight: 600;
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php .lf-filter input {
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
        box-sizing: border-box;
        transition: border-color .18s ease, box-shadow .18s ease;
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php .lf-filter input:focus {
        outline: none;
        border-color: #62408b;
        box-shadow: 0 0 0 3px rgba(98, 64, 139, .12);
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php .lf-filter input::placeholder {
        color: #93899b;
    }

    /* Tombol filter */
    .admin-kampus-admin-penyerahan-riwayat-blade-php .lf-filter button,
    .admin-kampus-admin-penyerahan-riwayat-blade-php .lf-filter a {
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
        text-align: center;
        text-decoration: none;
        white-space: nowrap;
        cursor: pointer;
        transition: background-color .18s ease, border-color .18s ease;
    }

    /* Terapkan */
    .admin-kampus-admin-penyerahan-riwayat-blade-php .lf-filter button.primary {
        background: #4b2d73 !important;
        border-color: #4b2d73 !important;
        color: #fff !important;
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php .lf-filter button.primary:hover {
        background: #62408b !important;
        border-color: #62408b !important;
    }

    /* Reset */
    .admin-kampus-admin-penyerahan-riwayat-blade-php .lf-filter a.secondary {
        background: #f1edf5 !important;
        border-color: #e2d9eb !important;
        color: #49365e !important;
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php .lf-filter a.secondary:hover {
        background: #e8e0ef !important;
        border-color: #d5c8e1 !important;
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php .lf-filter button:focus-visible,
    .admin-kampus-admin-penyerahan-riwayat-blade-php .lf-filter a:focus-visible {
        outline: 3px solid rgba(98, 64, 139, .25);
        outline-offset: 2px;
    }

    /* =========================================
       TABEL RIWAYAT
    ========================================= */

    .admin-kampus-admin-penyerahan-riwayat-blade-php .table-wrapper {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #eee8f2;
        border-radius: 9px;
        background: #fff;
        box-shadow: 0 2px 8px rgba(35, 22, 49, .04);
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php table {
        width: 100%;
        min-width: 760px;
        border-collapse: collapse;
        background: #fff;
        color: #30283a;
        font-size: 13px;
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php th,
    .admin-kampus-admin-penyerahan-riwayat-blade-php td {
        padding: 12px;
        border-bottom: 1px solid #eee9f2;
        text-align: left;
        vertical-align: middle;
        line-height: 1.5;
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php th {
        background: #f0eaf6;
        color: #392451;
        font-size: 13px;
        font-weight: 700;
        white-space: nowrap;
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php tbody tr {
        transition: background-color .15s ease;
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php tbody tr:nth-child(even) {
        background: #faf8fc;
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php tbody tr:hover {
        background: #f5f0f9;
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php tbody tr:last-child td {
        border-bottom: 0;
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php .empty-row {
        padding: 25px;
        text-align: center;
        color: #756d7d;
        font-size: 14px;
    }

    /* =========================================
       PAGINATION
    ========================================= */

    .admin-kampus-admin-penyerahan-riwayat-blade-php .pagination-wrapper {
        display: flex;
        justify-content: flex-end;
        margin-top: 18px;
        overflow-x: auto;
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php .pagination-wrapper nav {
        max-width: 100%;
    }

    /* =========================================
       RESPONSIVE
    ========================================= */

    @media (max-width: 768px) {
        .admin-kampus-admin-penyerahan-riwayat-blade-php .lf-filter {
            align-items: stretch;
        }

        .admin-kampus-admin-penyerahan-riwayat-blade-php .lf-filter > div {
            flex: 1 1 100%;
        }

        .admin-kampus-admin-penyerahan-riwayat-blade-php .lf-filter button,
        .admin-kampus-admin-penyerahan-riwayat-blade-php .lf-filter a {
            flex: 1 1 calc(50% - 6px);
        }
    }

    @media (max-width: 480px) {
        .admin-kampus-admin-penyerahan-riwayat-blade-php .lf-filter {
            padding: 12px;
        }

        .admin-kampus-admin-penyerahan-riwayat-blade-php .lf-filter button,
        .admin-kampus-admin-penyerahan-riwayat-blade-php .lf-filter a {
            flex: 1 1 100%;
            width: 100%;
        }

        .admin-kampus-admin-penyerahan-riwayat-blade-php .pagination-wrapper {
            justify-content: flex-start;
        }
    }

/* FIX MOBILE RIWAYAT PENYERAHAN ADMIN */
@media (max-width: 600px) {
    .admin-kampus-admin-penyerahan-riwayat-blade-php,
    .admin-kampus-admin-penyerahan-riwayat-blade-php .riwayat-penyerahan-page {
        width: 100%;
        min-width: 0;
        max-width: 100%;
        box-sizing: border-box;
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php .page-description,
    .admin-kampus-admin-penyerahan-riwayat-blade-php .alert-success {
        overflow-wrap: anywhere;
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php .lf-filter {
        display: flex !important;
        flex-direction: column !important;
        align-items: stretch !important;
        width: 100%;
        min-width: 0;
        max-width: 100%;
        box-sizing: border-box;
        gap: 10px;
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php .lf-filter > div {
        flex: 1 1 auto !important;
        width: 100%;
        min-width: 0;
        box-sizing: border-box;
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php .lf-filter input {
        width: 100%;
        min-width: 0;
        max-width: 100%;
        box-sizing: border-box;
        font-size: 16px;
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php .lf-filter button,
    .admin-kampus-admin-penyerahan-riwayat-blade-php .lf-filter a {
        width: 100%;
        min-width: 0;
        max-width: 100%;
        box-sizing: border-box;
        white-space: normal;
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php .table-wrapper {
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        box-sizing: border-box;
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php table {
        min-width: 760px;
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php .pagination-wrapper {
        width: 100%;
        max-width: 100%;
        justify-content: flex-start;
        overflow-x: auto;
        box-sizing: border-box;
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php .pagination-wrapper nav {
        min-width: max-content;
        max-width: 100%;
    }
}

@media (max-width: 380px) {
    .admin-kampus-admin-penyerahan-riwayat-blade-php .lf-filter {
        padding: 10px;
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php th,
    .admin-kampus-admin-penyerahan-riwayat-blade-php td {
        padding: 10px;
    }
}
</style>
@endsection

@section('content')
<div class="admin-kampus-page admin-kampus-admin-penyerahan-riwayat-blade-php">

    <div class="riwayat-penyerahan-page">
        {{-- BREADCRUMB --}}

        {{-- NOTIFIKASI BERHASIL --}}
        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- FILTER RIWAYAT PENYERAHAN --}}
        <form
            method="GET"
            action="{{ route('admin.penyerahan.riwayat') }}"
            class="lf-filter"
        >
            <div>
                <label for="q">
                    Cari barang / nama Pelapor
                </label>

                <input
                    id="q"
                    name="q"
                    type="search"
                    value="{{ request('q') }}"
                    placeholder="Masukkan kata kunci"
                >
            </div>

            <div>
                <label for="tanggal_mulai">
                    Dari tanggal
                </label>

                <input
                    id="tanggal_mulai"
                    name="tanggal_mulai"
                    type="date"
                    value="{{ request('tanggal_mulai') }}"
                >
            </div>

            <div>
                <label for="tanggal_selesai">
                    Sampai tanggal
                </label>

                <input
                    id="tanggal_selesai"
                    name="tanggal_selesai"
                    type="date"
                    value="{{ request('tanggal_selesai') }}"
                >
            </div>

            <button type="submit" class="primary">
                Terapkan
            </button>

            <a
                href="{{ route('admin.penyerahan.riwayat') }}"
                class="secondary"
            >
                Atur Ulang
            </a>
        </form>

        {{-- TABEL RIWAYAT --}}
        <div class="table-wrapper">

            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Barang</th>
                        <th>Nama Pelapor</th>
                        <th>Tanggal Penyerahan</th>
                        <th>Catatan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($penyerahan as $item)
                        <tr>
                            <td>
                                {{ $penyerahan->firstItem() + $loop->index }}
                            </td>

                            <td>
                                {{ $item->klaim->barangDitemukan->nama_publik ?? '-' }}
                            </td>

                            <td>
                                {{ $item->klaim->pelaporKehilangan->nama ?? '-' }}
                            </td>

                            <td>
                                {{ $item->tanggal_penyerahan->translatedFormat('d M Y, H:i') }}
                            </td>

                            <td>
                                {{ $item->catatan ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-row">
                                Belum ada riwayat penyerahan barang.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>

        {{-- PAGINATION --}}
        <div class="pagination-wrapper">
            {{ $penyerahan->links() }}
        </div>

    </div>

</div>
@endsection
