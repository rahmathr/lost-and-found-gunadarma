@extends('admin.layouts.app')

@section('title', 'Kelola Akun Satpam')
@section('heading', 'Kelola Akun Satpam')

@section('pageStyles')
<style>
    .admin-kampus-admin-satpam-index-blade-php {
        font-family: Arial, Helvetica, sans-serif;
        color: #30283a;
    }

    .admin-kampus-admin-satpam-index-blade-php .satpam-page {
        width: 100%;
    }

    /* ==============================
       TOOLBAR
    ============================== */

    .admin-kampus-admin-satpam-index-blade-php .satpam-toolbar {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        margin: 0 0 18px;
        gap: 10px;
    }

    /* ==============================
       TABLE
    ============================== */

    .admin-kampus-admin-satpam-index-blade-php .satpam-table-wrapper {
        width: 100%;
        overflow-x: auto;
        background: #fff;
        border: 1px solid #e2d9eb;
        border-radius: 9px;
        box-shadow: 0 2px 9px rgba(35, 22, 49, .05);
    }

    .admin-kampus-admin-satpam-index-blade-php .satpam-table {
        width: 100%;
        min-width: 760px;
        border-collapse: separate;
        border-spacing: 0;
        background: #fff;
    }

    .admin-kampus-admin-satpam-index-blade-php .satpam-table th,
    .admin-kampus-admin-satpam-index-blade-php .satpam-table td {
        padding: 11px 12px;
        border: 0;
        border-bottom: 1px solid #e9e3ef;
        text-align: left;
        vertical-align: middle;
        line-height: 1.45;
        font-size: 13px;
    }

    .admin-kampus-admin-satpam-index-blade-php .satpam-table th {
        background: #f1edf5;
        color: #49365e;
        font-weight: 700;
        white-space: nowrap;
    }

    .admin-kampus-admin-satpam-index-blade-php .satpam-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .admin-kampus-admin-satpam-index-blade-php .satpam-table tbody tr:nth-child(even) {
        background: #fbf9fd;
    }

    .admin-kampus-admin-satpam-index-blade-php .satpam-table tbody tr:hover {
        background: #f5f0fa;
    }

    .admin-kampus-admin-satpam-index-blade-php .satpam-table th:first-child,
    .admin-kampus-admin-satpam-index-blade-php .satpam-table td:first-child {
        width: 65px;
        white-space: nowrap;
    }

    .admin-kampus-admin-satpam-index-blade-php .satpam-table th:nth-child(2),
    .admin-kampus-admin-satpam-index-blade-php .satpam-table td:nth-child(2) {
        min-width: 180px;
    }

    .admin-kampus-admin-satpam-index-blade-php .satpam-table th:nth-child(3),
    .admin-kampus-admin-satpam-index-blade-php .satpam-table td:nth-child(3) {
        min-width: 220px;
        overflow-wrap: anywhere;
    }

    .admin-kampus-admin-satpam-index-blade-php .satpam-table th:last-child,
    .admin-kampus-admin-satpam-index-blade-php .satpam-table td:last-child {
        width: 190px;
    }

    /* ==============================
       ACTION BUTTONS
    ============================== */

    .admin-kampus-admin-satpam-index-blade-php .satpam-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 7px;
    }

    .admin-kampus-admin-satpam-index-blade-php .satpam-actions form {
        display: inline-flex;
        margin: 0;
    }

    .admin-kampus-admin-satpam-index-blade-php .satpam-btn {
        box-sizing: border-box;
        display: inline-flex;
        min-height: 36px;
        align-items: center;
        justify-content: center;
        padding: 8px 12px;
        border: 1px solid transparent;
        border-radius: 7px;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.2;
        text-decoration: none;
        white-space: nowrap;
        cursor: pointer;
        transition:
            background .15s ease,
            border-color .15s ease,
            color .15s ease;
    }

    /* Tombol Tambah Satpam */

    .admin-kampus-admin-satpam-index-blade-php .satpam-btn-primary {
        min-height: 40px;
        padding: 9px 15px;
        border: 1px solid #4b2d73;
        border-radius: 7px;
        background: #4b2d73;
        color: #fff;
        font-size: 14px;
    }

    .admin-kampus-admin-satpam-index-blade-php .satpam-btn-primary:hover {
        border-color: #62408b;
        background: #62408b;
        color: #fff;
    }

    /* Tombol Edit - Ungu Muda */

    .admin-kampus-admin-satpam-index-blade-php .satpam-actions .satpam-btn-warning {
        background: #f1edf5 !important;
        border: 1px solid #e2d9eb !important;
        color: #49365e !important;
    }

    .admin-kampus-admin-satpam-index-blade-php .satpam-actions .satpam-btn-warning:hover {
        background: #e8def1 !important;
        border-color: #d5c7e2 !important;
        color: #49365e !important;
    }

    /* Tombol Hapus - Merah */

    .admin-kampus-admin-satpam-index-blade-php .satpam-actions .satpam-btn-danger {
        background: #4b2d73 !important;
        border: 1px solid #4b2d73 !important;
        color: #fff !important;
    }

    .admin-kampus-admin-satpam-index-blade-php .satpam-actions .satpam-btn-danger:hover {
        background: #62408b !important;
        border-color: #62408b !important;
        color: #fff !important;
    }

    /* ==============================
       ALERT / NOTIFICATION
    ============================== */

    .admin-kampus-admin-satpam-index-blade-php .satpam-alert {
        padding: 12px 14px;
        margin-bottom: 16px;
        border-radius: 7px;
        font-size: 13px;
        line-height: 1.5;
    }

    .admin-kampus-admin-satpam-index-blade-php .satpam-alert-success {
        border: 1px solid #a7e7bc;
        background: #dcfce7;
        color: #166534;
    }

    .admin-kampus-admin-satpam-index-blade-php .satpam-alert-error {
        border: 1px solid #fecaca;
        background: #fff1f0;
        color: #b42318;
    }

    /* ==============================
       EMPTY STATE
    ============================== */

    .admin-kampus-admin-satpam-index-blade-php .satpam-empty {
        padding: 28px 15px !important;
        color: #746d7b;
        text-align: center !important;
    }

    /* ==============================
       PAGINATION
    ============================== */

    .admin-kampus-admin-satpam-index-blade-php .satpam-pagination {
        margin-top: 18px;
    }

    .admin-kampus-admin-satpam-index-blade-php .satpam-pagination nav {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .admin-kampus-admin-satpam-index-blade-php .satpam-pagination a,
    .admin-kampus-admin-satpam-index-blade-php .satpam-pagination span[aria-current="page"] {
        border-radius: 6px;
    }

    /* ==============================
       RESPONSIVE
    ============================== */

    @media (max-width: 650px) {
        .admin-kampus-admin-satpam-index-blade-php .satpam-toolbar {
            justify-content: stretch;
        }

        .admin-kampus-admin-satpam-index-blade-php .satpam-toolbar .satpam-btn {
            width: 100%;
        }

        .admin-kampus-admin-satpam-index-blade-php .satpam-table th,
        .admin-kampus-admin-satpam-index-blade-php .satpam-table td {
            padding: 10px;
        }
    }

/* FIX MOBILE MANAJEMEN SATPAM ADMIN */
@media (max-width: 650px) {
    .admin-kampus-admin-satpam-index-blade-php,
    .admin-kampus-admin-satpam-index-blade-php .satpam-page {
        width: 100%;
        min-width: 0;
        max-width: 100%;
        box-sizing: border-box;
    }

    .admin-kampus-admin-satpam-index-blade-php .satpam-toolbar {
        width: 100%;
        min-width: 0;
        justify-content: stretch;
    }

    .admin-kampus-admin-satpam-index-blade-php .satpam-toolbar .satpam-btn {
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
    }

    .admin-kampus-admin-satpam-index-blade-php .satpam-table-wrapper {
        width: 100%;
        max-width: 100%;
        min-width: 0;
        overflow-x: auto;
        overflow-y: hidden;
        -webkit-overflow-scrolling: touch;
        overscroll-behavior-x: contain;
    }

    .admin-kampus-admin-satpam-index-blade-php .satpam-table {
        min-width: 760px;
    }

    .admin-kampus-admin-satpam-index-blade-php .satpam-actions {
        min-width: 0;
        flex-wrap: wrap;
        gap: 7px;
    }

    .admin-kampus-admin-satpam-index-blade-php .satpam-actions form {
        max-width: 100%;
    }

    .admin-kampus-admin-satpam-index-blade-php .satpam-pagination {
        width: 100%;
        min-width: 0;
        max-width: 100%;
        overflow-x: auto;
        overflow-y: hidden;
    }

    .admin-kampus-admin-satpam-index-blade-php .satpam-alert {
        max-width: 100%;
        overflow-wrap: anywhere;
        box-sizing: border-box;
    }
}

@media (max-width: 380px) {
    .admin-kampus-admin-satpam-index-blade-php .satpam-table th,
    .admin-kampus-admin-satpam-index-blade-php .satpam-table td {
        padding: 9px 8px;
    }

    .admin-kampus-admin-satpam-index-blade-php .satpam-btn {
        padding: 8px 10px;
    }
}

/* FIX: Tata letak tombol status Kelola Akun Satpam */
.admin-kampus-admin-satpam-index-blade-php .satpam-table th:last-child,
.admin-kampus-admin-satpam-index-blade-php .satpam-table td:last-child {
    width: 190px;
    min-width: 190px;
}

.admin-kampus-admin-satpam-index-blade-php .satpam-actions {
    display: flex;
    flex-direction: column;
    align-items: stretch;
    justify-content: center;
    gap: 8px;
    width: 100%;
    min-width: 0;
}

.admin-kampus-admin-satpam-index-blade-php .satpam-actions > a,
.admin-kampus-admin-satpam-index-blade-php .satpam-actions > form {
    display: flex;
    width: 100%;
    margin: 0;
    box-sizing: border-box;
}

.admin-kampus-admin-satpam-index-blade-php .satpam-actions .satpam-btn {
    width: 100%;
    min-width: 0;
    box-sizing: border-box;
    justify-content: center;
    white-space: nowrap;
}

/* FIX FINAL: Samakan warna tombol Nonaktifkan dengan identitas aplikasi */
.admin-kampus-admin-satpam-index-blade-php button.satpam-btn-danger {
    background-color: #4b2d73 !important;
    background: #4b2d73 !important;
    border: 1px solid #4b2d73 !important;
    color: #ffffff !important;
}

.admin-kampus-admin-satpam-index-blade-php button.satpam-btn-danger:hover {
    background-color: #62408b !important;
    background: #62408b !important;
    border-color: #62408b !important;
    color: #ffffff !important;
}

/* FIX WARNA TOMBOL STATUS SATPAM */
.satpam-actions .satpam-btn-danger {
    background: #b42318 !important;
    border-color: #b42318 !important;
    color: #ffffff !important;
}

.satpam-actions .satpam-btn-warning {
    background: #15803d !important;
    border-color: #15803d !important;
    color: #ffffff !important;
}
</style>
@endsection

@section('content')
<div class="admin-kampus-page admin-kampus-admin-satpam-index-blade-php">
    <div class="satpam-page">
    {{-- BREADCRUMB --}}
    {{-- Toolbar --}}
        <div class="satpam-toolbar">
            <a
                href="{{ route('admin.satpam.create') }}"
                class="satpam-btn satpam-btn-primary"
            >
                + Tambah Satpam
            </a>
        </div>

        {{-- Pesan berhasil --}}
        @if (session('success'))
            <div class="satpam-alert satpam-alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif

        {{-- Pesan gagal --}}
        @if (session('error'))
            <div class="satpam-alert satpam-alert-error" role="alert">
                {{ session('error') }}
            </div>
        @endif

        {{-- Tabel Satpam --}}
        <div class="satpam-table-wrapper">
            <table class="satpam-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($satpam as $item)
                        <tr>
                            <td>
                                {{ $satpam->firstItem() + $loop->index }}
                            </td>

                            <td class="satpam-name-cell">
                                {{ $item->nama }}
                            </td>

                            <td class="satpam-email-cell">
                                {{ $item->email }}
                            </td>

                            <td>
                                <span style="display:inline-block;padding:5px 9px;border-radius:20px;font-size:12px;font-weight:600;background:{{ $item->status_aktif ? '#dcfce7' : '#fee2e2' }};color:{{ $item->status_aktif ? '#166534' : '#991b1b' }}">
                                    {{ $item->status_aktif ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>

                            <td>
                                <div class="satpam-actions">

                                    {{-- Tombol Edit --}}
                                    <a
                                        href="{{ route('admin.satpam.edit', ['satpam' => $item->id_satpam]) }}"
                                        class="satpam-btn satpam-btn-warning"
                                    >
                                        Ubah
                                    </a>

                                    {{-- Aktifkan / Nonaktifkan tanpa menghapus riwayat --}}
                                    <form
                                        action="{{ route('admin.satpam.status', ['satpam' => $item->id_satpam]) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin {{ $item->status_aktif ? 'menonaktifkan' : 'mengaktifkan kembali' }} akun Satpam ini?')"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="satpam-btn {{ $item->status_aktif ? 'satpam-btn-danger' : 'satpam-btn-warning' }}" style="background-color:{{ $item->status_aktif ? '#b42318' : '#15803d' }} !important;border-color:{{ $item->status_aktif ? '#b42318' : '#15803d' }} !important;color:#ffffff !important"
                                        >
                                            {{ $item->status_aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="satpam-empty">
                                Belum ada data Satpam.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="satpam-pagination">
            {{ $satpam->links() }}
        </div>

    </div>
</div>
@endsection
