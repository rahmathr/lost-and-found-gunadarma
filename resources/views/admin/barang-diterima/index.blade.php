@extends('admin.layouts.app')

@section('title', 'Daftar Barang Diterima')
@section('heading', 'Daftar Barang Diterima')

@section('pageStyles')
<style>
    .admin-kampus-admin-barang-diterima-index-blade-php {
        font-family: Arial, Helvetica, sans-serif;
        color: #333;
    }

    .admin-kampus-admin-barang-diterima-index-blade-php .container {
        width: 100%;
        max-width: 1100px;
        margin: 0 auto;
        padding: 20px;
        background: #fff;
        border: 1px solid #eee8f2;
        border-radius: 8px;
        box-sizing: border-box;
    }

    .admin-kampus-admin-barang-diterima-index-blade-php .page-title {
        margin: 0 0 18px;
        color: #49365e;
        font-size: 20px;
        font-weight: 700;
    }

    .admin-kampus-admin-barang-diterima-index-blade-php .page-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 16px;
    }

    .admin-kampus-admin-barang-diterima-index-blade-php .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 40px;
        padding: 9px 15px;
        border: 1px solid transparent;
        border-radius: 7px;
        text-decoration: none;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 14px;
        font-weight: 600;
        line-height: 1.4;
        cursor: pointer;
        box-sizing: border-box;
        white-space: nowrap;
    }

    .admin-kampus-admin-barang-diterima-index-blade-php .primary {
        background: #4b2d73;
        border-color: #4b2d73;
        color: #fff;
    }

    .admin-kampus-admin-barang-diterima-index-blade-php .primary:hover {
        background: #62408b;
        border-color: #62408b;
        color: #fff;
    }

    .admin-kampus-admin-barang-diterima-index-blade-php .secondary {
        background: #f1edf5;
        border-color: #e2d9eb;
        color: #49365e;
    }

    .admin-kampus-admin-barang-diterima-index-blade-php .secondary:hover {
        background: #e7dfef;
        border-color: #cbb9dc;
        color: #49365e;
    }

    .admin-kampus-admin-barang-diterima-index-blade-php .warning {
        background: #f1edf5;
        border-color: #e2d9eb;
        color: #49365e;
    }

    .admin-kampus-admin-barang-diterima-index-blade-php .warning:hover {
        background: #e7dfef;
        border-color: #cbb9dc;
        color: #49365e;
    }

    .admin-kampus-admin-barang-diterima-index-blade-php .danger {
        background: #b42318;
        border-color: #b42318;
        color: #fff;
    }

    .admin-kampus-admin-barang-diterima-index-blade-php .danger:hover {
        background: #941f16;
        border-color: #941f16;
        color: #fff;
    }

    .admin-kampus-admin-barang-diterima-index-blade-php .alert {
        padding: 12px 14px;
        margin: 0 0 15px;
        border: 1px solid transparent;
        border-radius: 7px;
        font-size: 14px;
        line-height: 1.5;
    }

    .admin-kampus-admin-barang-diterima-index-blade-php .success {
        background: #e8f5e9;
        border-color: #a5d6a7;
        color: #256b35;
    }

    .admin-kampus-admin-barang-diterima-index-blade-php .error {
        background: #fdecea;
        border-color: #e8b4af;
        color: #b42318;
    }

    .admin-kampus-admin-barang-diterima-index-blade-php .table-wrapper {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #e2d9eb;
        border-radius: 8px;
    }

    .admin-kampus-admin-barang-diterima-index-blade-php table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
    }

    .admin-kampus-admin-barang-diterima-index-blade-php th,
    .admin-kampus-admin-barang-diterima-index-blade-php td {
        padding: 10px 12px;
        border-bottom: 1px solid #eee;
        text-align: left;
        font-size: 13px;
        line-height: 1.5;
        vertical-align: middle;
    }

    .admin-kampus-admin-barang-diterima-index-blade-php th {
        background: #f1edf5;
        color: #49365e;
        font-weight: 700;
        white-space: nowrap;
    }

    .admin-kampus-admin-barang-diterima-index-blade-php tbody tr:nth-child(even) {
        background: #faf9fc;
    }

    .admin-kampus-admin-barang-diterima-index-blade-php tbody tr:hover {
        background: #f5f1f8;
    }

    .admin-kampus-admin-barang-diterima-index-blade-php .status {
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

    .admin-kampus-admin-barang-diterima-index-blade-php .status-pending {
        background: #fff4db;
        border-color: #edcf91;
        color: #80520b;
    }

    .admin-kampus-admin-barang-diterima-index-blade-php .status-other {
        background: #f1edf5;
        border-color: #cbb9dc;
        color: #62408b;
    }

    .admin-kampus-admin-barang-diterima-index-blade-php .status-approved {
        background: #e8f5e9;
        border-color: #a5d6a7;
        color: #256b35;
    }

    .admin-kampus-admin-barang-diterima-index-blade-php .status-rejected {
        background: #fdecea;
        border-color: #e8b4af;
        color: #b42318;
    }

    .admin-kampus-admin-barang-diterima-index-blade-php .action-group {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 7px;
    }

    .admin-kampus-admin-barang-diterima-index-blade-php .action-group .btn {
        min-height: 36px;
        padding: 7px 12px;
        font-size: 13px;
    }

    .admin-kampus-admin-barang-diterima-index-blade-php .empty-state {
        padding: 24px 12px;
        text-align: center;
        color: #777;
    }

    .admin-kampus-admin-barang-diterima-index-blade-php .pagination {
        padding: 16px 0 0;
    }

    @media (max-width: 600px) {
        .admin-kampus-admin-barang-diterima-index-blade-php .container {
            padding: 13px;
        }

        .admin-kampus-admin-barang-diterima-index-blade-php .page-actions {
            flex-direction: column;
        }

        .admin-kampus-admin-barang-diterima-index-blade-php .page-actions .btn {
            width: 100%;
        }
    }

/* FIX MOBILE BARANG DITERIMA ADMIN */
@media (max-width: 600px) {
    .admin-kampus-admin-barang-diterima-index-blade-php {
        width: 100%;
        min-width: 0;
        max-width: 100%;
    }

    .admin-kampus-admin-barang-diterima-index-blade-php .container {
        width: 100%;
        min-width: 0;
        max-width: 100%;
        padding: 12px;
    }

    .admin-kampus-admin-barang-diterima-index-blade-php .page-title {
        overflow-wrap: anywhere;
        line-height: 1.4;
    }

    .admin-kampus-admin-barang-diterima-index-blade-php .page-actions {
        width: 100%;
        min-width: 0;
        align-items: stretch;
    }

    .admin-kampus-admin-barang-diterima-index-blade-php .page-actions .btn {
        width: 100%;
        min-width: 0;
        max-width: 100%;
        white-space: normal;
        overflow-wrap: anywhere;
    }

    .admin-kampus-admin-barang-diterima-index-blade-php .table-wrapper {
        display: block;
        width: 100%;
        min-width: 0;
        max-width: 100%;
        overflow-x: auto;
        overflow-y: hidden;
        overscroll-behavior-x: contain;
        -webkit-overflow-scrolling: touch;
    }

    .admin-kampus-admin-barang-diterima-index-blade-php table {
        width: 100%;
        min-width: 850px;
    }

    .admin-kampus-admin-barang-diterima-index-blade-php .action-group {
        min-width: 0;
        flex-wrap: wrap;
    }

    .admin-kampus-admin-barang-diterima-index-blade-php .action-group form {
        margin: 0;
    }

    .admin-kampus-admin-barang-diterima-index-blade-php .pagination {
        width: 100%;
        min-width: 0;
        max-width: 100%;
        overflow-x: auto;
        overflow-y: hidden;
    }

    .admin-kampus-admin-barang-diterima-index-blade-php .pagination nav,
    .admin-kampus-admin-barang-diterima-index-blade-php .pagination nav div {
        max-width: 100%;
        flex-wrap: wrap;
    }
}

@media (max-width: 380px) {
    .admin-kampus-admin-barang-diterima-index-blade-php .container {
        padding: 10px;
    }
}
</style>
@endsection

@section('content')
<div class="admin-kampus-page admin-kampus-admin-barang-diterima-index-blade-php">
    <div class="container">
    {{-- BREADCRUMB --}}


        <div class="page-actions">
            <a href="{{ route('dashboard.admin') }}" class="btn secondary">
                Kembali ke Dashboard
            </a>

            <a href="{{ route('admin.barang-diterima.create') }}" class="btn primary">
                + Catat Barang Baru
            </a>
        </div>

        @if (session('success'))
            <div class="alert success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert error">
                {{ session('error') }}
            </div>
        @endif

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Tanggal Ditemukan</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($barangTemuan as $item)
                        <tr>
                            <td>
                                {{ $barangTemuan->firstItem() + $loop->index }}
                            </td>

                            <td>{{ $item->nama_publik }}</td>

                            <td>{{ $item->kategori }}</td>

                            <td>
                                {{ $item->tanggal_ditemukan
                                    ? \Carbon\Carbon::parse($item->tanggal_ditemukan)->translatedFormat('d M Y')
                                    : '-' }}
                            </td>

                            <td>{{ $item->lokasi_ditemukan }}</td>

                            <td>
                                <span class="status {{ match ($item->status) {
                                    'Ditolak' => 'status-rejected',
                                    'Dipublikasikan', 'Diserahkan' => 'status-approved',
                                    'Dalam Proses Penyerahan' => 'status-other',
                                    default => 'status-pending',
                                } }}">
                                    {{ $item->status }}
                                </span>
                            </td>

                            <td class="action-cell">
                                <div class="action-group">
                                    <a
                                        href="{{ route('admin.barang-diterima.edit', $item->id_barang) }}"
                                        class="btn warning">
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.barang-diterima.destroy', $item->id_barang) }}"
                                        method="POST"
                                        data-confirm="Yakin ingin menghapus barang ini?">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn danger btn-delete">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-state">
                                Belum ada barang yang diterima langsung.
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
</div>
@endsection
