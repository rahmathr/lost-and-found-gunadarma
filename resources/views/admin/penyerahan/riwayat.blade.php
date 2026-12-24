@extends('admin.layouts.app')

@section('title', 'Riwayat Penyerahan')
@section('heading', 'Riwayat Penyerahan')


@section('pageStyles')
<style>
    .admin-kampus-admin-penyerahan-riwayat-blade-php .riwayat-penyerahan-page {
        width: 100%;
        min-width: 0;
        color: #30283a;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 14px;
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php .page-description {
        margin: 0 0 18px;
        color: #62596b;
        font-size: 14px;
        line-height: 1.6;
    }

    /* Notifikasi */
    .admin-kampus-admin-penyerahan-riwayat-blade-php .alert-success {
        padding: 12px 15px;
        margin-bottom: 16px;
        border: 1px solid #a7e7bc;
        border-radius: 7px;
        background: #dcfce7;
        color: #166534;
        line-height: 1.5;
    }

    /* Filter */
    .admin-kampus-admin-penyerahan-riwayat-blade-php .lf-filter {
        margin-bottom: 18px;
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php .lf-filter__field label {
        display: block;
        margin-bottom: 6px;
        color: #49365e;
        font-size: 13px;
        font-weight: 600;
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php .lf-filter__field input {
        min-height: 40px;
        border: 1px solid #d9d0e2;
        border-radius: 7px;
        background: #fff;
        color: #30283a;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 14px;
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php .lf-filter__field input:focus {
        outline: none;
        border-color: #7040a5;
        box-shadow: 0 0 0 3px rgba(112, 64, 165, .12);
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php .lf-filter__actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php .lf-filter__actions button,
    .admin-kampus-admin-penyerahan-riwayat-blade-php .lf-filter__actions a {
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
        text-decoration: none;
        cursor: pointer;
        transition: background-color .18s ease;
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php .lf-filter__actions button {
        border-color: #4b2d73;
        background: #4b2d73;
        color: #fff;
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php .lf-filter__actions button:hover {
        border-color: #62408b;
        background: #62408b;
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php .lf-filter__actions a:hover {
        background: #e8e0ef;
    }

    /* Tabel */
    .admin-kampus-admin-penyerahan-riwayat-blade-php .table-wrapper {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #e2d9eb;
        border-radius: 9px;
        background: #fff;
        box-shadow: 0 2px 9px rgba(35, 22, 49, .05);
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php .table-wrapper table {
        width: 100%;
        min-width: 760px;
        border-collapse: separate;
        border-spacing: 0;
        background: #fff;
        font-size: 13px;
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php .table-wrapper th,
    .admin-kampus-admin-penyerahan-riwayat-blade-php .table-wrapper td {
        padding: 9px 12px;
        border: 0;
        border-bottom: 1px solid #e9e3ef;
        text-align: left;
        vertical-align: middle;
        line-height: 1.45;
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php .table-wrapper th {
        padding-top: 11px;
        padding-bottom: 11px;
        background: #f0eaf6;
        color: #392451;
        font-weight: 700;
        white-space: nowrap;
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php .table-wrapper tbody tr:last-child td {
        border-bottom: 0;
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php .table-wrapper tbody tr:nth-child(even) {
        background: #fbf9fd;
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php .table-wrapper tbody tr:hover {
        background: #f5f0fa;
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php .empty-row {
        padding: 28px 16px !important;
        color: #756d7d;
        text-align: center !important;
    }

    /* Pagination */
    .admin-kampus-admin-penyerahan-riwayat-blade-php .pagination-wrapper {
        margin-top: 16px;
    }



/* FIX MOBILE RIWAYAT PENYERAHAN ADMIN AKTIF */
@media (max-width: 650px) {
    .admin-kampus-admin-penyerahan-riwayat-blade-php,
    .admin-kampus-admin-penyerahan-riwayat-blade-php .riwayat-penyerahan-page {
        width: 100%;
        min-width: 0;
        max-width: 100%;
        box-sizing: border-box;
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php .page-description,
    .admin-kampus-admin-penyerahan-riwayat-blade-php .alert-success {
        max-width: 100%;
        overflow-wrap: anywhere;
        box-sizing: border-box;
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php .lf-filter {
        display: flex !important;
        flex-direction: column !important;
        align-items: stretch !important;
        width: 100%;
        min-width: 0;
        max-width: 100%;
        gap: 12px;
        box-sizing: border-box;
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php .lf-filter__field {
        width: 100%;
        min-width: 0;
        max-width: 100%;
        box-sizing: border-box;
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php .lf-filter__field input {
        display: block;
        width: 100%;
        min-width: 0;
        max-width: 100%;
        min-height: 42px;
        box-sizing: border-box;
        font-size: 16px;
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php .lf-filter__actions {
        display: flex;
        flex-wrap: wrap;
        width: 100%;
        min-width: 0;
        gap: 8px;
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php .lf-filter__actions button,
    .admin-kampus-admin-penyerahan-riwayat-blade-php .lf-filter__actions a {
        flex: 1 1 0;
        min-width: 0;
        max-width: 100%;
        min-height: 42px;
        padding: 9px 12px;
        box-sizing: border-box;
        white-space: normal;
        text-align: center;
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php .table-wrapper {
        width: 100%;
        min-width: 0;
        max-width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        box-sizing: border-box;
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php .table-wrapper table {
        min-width: 760px;
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php .table-wrapper td {
        overflow-wrap: anywhere;
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php .pagination-wrapper {
        width: 100%;
        min-width: 0;
        max-width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php .pagination-wrapper nav {
        min-width: 0;
        flex-wrap: wrap;
        gap: 5px;
    }
}

@media (max-width: 380px) {
    .admin-kampus-admin-penyerahan-riwayat-blade-php .table-wrapper th,
    .admin-kampus-admin-penyerahan-riwayat-blade-php .table-wrapper td {
        padding: 9px 10px;
    }

    .admin-kampus-admin-penyerahan-riwayat-blade-php .lf-filter__actions button,
    .admin-kampus-admin-penyerahan-riwayat-blade-php .lf-filter__actions a {
        padding: 9px 10px;
    }
}

    /* FIX MOBILE FILTER RIWAYAT PENYERAHAN FINAL */
    @media (max-width: 650px) {
        .admin-kampus-admin-penyerahan-riwayat-blade-php form.lf-filter {
            display: flex !important;
            flex-direction: column !important;
            flex-wrap: nowrap !important;
            align-items: stretch !important;
            gap: 10px !important;
            width: 100% !important;
            min-width: 0 !important;
            overflow: visible !important;
            padding: 12px !important;
            box-sizing: border-box !important;
        }

        .admin-kampus-admin-penyerahan-riwayat-blade-php form.lf-filter .lf-filter__field {
            display: flex !important;
            flex: 0 0 auto !important;
            flex-direction: column !important;
            gap: 6px !important;
            width: 100% !important;
            min-width: 0 !important;
            max-width: 100% !important;
            margin: 0 !important;
            box-sizing: border-box !important;
        }

        .admin-kampus-admin-penyerahan-riwayat-blade-php form.lf-filter .lf-filter__field input {
            width: 100% !important;
            min-width: 0 !important;
            max-width: 100% !important;
            height: 42px !important;
            min-height: 42px !important;
            box-sizing: border-box !important;
            font-size: 16px !important;
        }

        .admin-kampus-admin-penyerahan-riwayat-blade-php form.lf-filter .lf-filter__actions {
            display: flex !important;
            flex: 0 0 auto !important;
            flex-flow: row wrap !important;
            align-items: center !important;
            justify-content: flex-start !important;
            gap: 8px !important;
            width: 100% !important;
            min-width: 0 !important;
            margin: 0 !important;
        }

        .admin-kampus-admin-penyerahan-riwayat-blade-php form.lf-filter .lf-filter__actions button,
        .admin-kampus-admin-penyerahan-riwayat-blade-php form.lf-filter .lf-filter__actions a {
            flex: 1 1 0 !important;
            width: auto !important;
            min-width: 0 !important;
            max-width: 100% !important;
            min-height: 42px !important;
            box-sizing: border-box !important;
        }
    }
</style>
@endsection

@section('content')
<div class="admin-kampus-page admin-kampus-admin-penyerahan-riwayat-blade-php">

<div class="riwayat-penyerahan-page">
    {{-- BREADCRUMB --}}

    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form method="GET" action="{{ route('admin.penyerahan.riwayat') }}" class="lf-filter">
        <div class="lf-filter__field lf-filter__field--search">
            <label for="penyerahan-q">Cari barang / nama Pelapor</label>
            <input id="penyerahan-q" name="q" type="search" value="{{ request('q') }}" placeholder="Masukkan kata kunci">
        </div>
        <div class="lf-filter__field">
            <label for="tanggal_mulai">Dari tanggal</label>
            <input id="tanggal_mulai" name="tanggal_mulai" type="date" value="{{ request('tanggal_mulai') }}">
        </div>
        <div class="lf-filter__field">
            <label for="tanggal_selesai">Sampai tanggal</label>
            <input id="tanggal_selesai" name="tanggal_selesai" type="date" value="{{ request('tanggal_selesai') }}">
        </div>
        <div class="lf-filter__actions">
            <button type="submit">Terapkan</button>
            <a href="{{ route('admin.penyerahan.riwayat') }}">Atur Ulang</a>
        </div>
    </form>

    <div class="table-wrapper">

        <table>
            <thead>
                <tr>
                    <th>No.</th>


                    <th>Nama Barang</th>
                    <th>Nama Pelapor</th>
                    <th>Admin Pelaksana</th>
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
                            {{ $item->admin->nama ?? '-' }}
                        </td>

                        <td>
                            {{ $item->tanggal_penyerahan->translatedFormat('d M Y, H:i') }}
                        </td>

                        <td>{{ $item->catatan ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty-row">
                            Belum ada riwayat penyerahan barang.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

    <div class="pagination-wrapper">
        {{ $penyerahan->links() }}
    </div>

</div>


</div>
@endsection
