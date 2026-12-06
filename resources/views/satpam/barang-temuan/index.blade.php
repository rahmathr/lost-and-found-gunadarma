@extends('satpam.layouts.app')

@section('title', 'Daftar Barang Diterima')
@section('heading', 'Daftar Barang Diterima')

@push('styles')
<style>
.satpam-received-page {
    width: 100%;
    color: #30283a;
}

.satpam-received-page .received-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 20px;
}

.satpam-received-page .received-title {
    margin: 0;
    color: #392451;
    font-size: 21px;
    font-weight: 700;
}

.satpam-received-page .received-description {
    margin: 6px 0 0;
    color: #6c6177;
    font-size: 13px;
    line-height: 1.5;
}

.satpam-received-page .received-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 36px;
    padding: 8px 13px;
    border: 1px solid #4b2d73;
    border-radius: 7px;
    background: #4b2d73;
    color: #fff;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    white-space: nowrap;
}

.satpam-received-page .received-button:hover {
    background: #62408b;
    border-color: #62408b;
}

.satpam-received-page .received-card {
    width: 100%;
    overflow: hidden;
    border: 1px solid #e7e0ef;
    border-radius: 9px;
    background: #fff;
    box-shadow: 0 2px 8px rgba(57, 36, 81, .04);
}

.satpam-received-page .received-table-wrap {
    width: 100%;
    overflow-x: auto;
}

.satpam-received-page table {
    width: 100%;
    min-width: 760px;
    border-collapse: collapse;
}

.satpam-received-page th,
.satpam-received-page td {
    padding: 13px 14px;
    border-bottom: 1px solid #eee9f3;
    text-align: left;
    vertical-align: middle;
    font-size: 13px;
}

.satpam-received-page th {
    background: #f8f6fa;
    color: #49365e;
    font-weight: 700;
    white-space: nowrap;
}

.satpam-received-page td {
    color: #403649;
}

.satpam-received-page tbody tr:last-child td {
    border-bottom: 0;
}

.satpam-received-page .received-status {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    max-width: 100%;
    padding: 5px 9px;
    border: 1px solid #e2d9eb;
    border-radius: 20px;
    background: #f1edf5;
    color: #49365e;
    font-size: 11px;
    font-weight: 600;
    line-height: 1.35;
}

.satpam-received-page .status-pending {
    background: #fff4db;
    border-color: #edcf91;
    color: #80520b;
}

.satpam-received-page .status-approved {
    background: #e8f5e9;
    border-color: #a5d6a7;
    color: #256b35;
}

.satpam-received-page .status-rejected {
    background: #fdecea;
    border-color: #e8b4af;
    color: #b42318;
}

.satpam-received-page .status-other {
    background: #f1edf5;
    border-color: #cbb9dc;
    color: #62408b;
}

.satpam-received-page .received-actions {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 6px;
    white-space: nowrap;
}

.satpam-received-page .received-action {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 30px;
    padding: 5px 10px;
    border: 1px solid #e2d9eb;
    border-radius: 6px;
    background: #f1edf5;
    color: #49365e;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
}

.satpam-received-page .received-action:hover {
    background: #e8e0ef;
    border-color: #d5c8e1;
}

.satpam-received-page .received-delete-form {
    display: inline-flex;
    margin: 0;
}

.satpam-received-page .received-delete-button {
    min-height: 30px;
    padding: 5px 10px;
    border: 1px solid #b42318;
    border-radius: 6px;
    background: #b42318;
    color: #fff;
    font-family: inherit;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
}

.satpam-received-page .received-delete-button:hover {
    border-color: #991b1b;
    background: #991b1b;
    color: #fff;
}
.satpam-received-page .received-empty {
    padding: 28px 16px;
    color: #786d82;
    text-align: center;
}

.satpam-received-page .received-pagination {
    padding: 14px;
    border-top: 1px solid #eee9f3;
}

.satpam-received-page .received-alert {
    padding: 12px 14px;
    margin-bottom: 16px;
    border: 1px solid #e2d9eb;
    border-radius: 7px;
    background: #f8f6fa;
    color: #49365e;
    font-size: 13px;
}

.satpam-received-page .received-alert.error {
    border-color: #fecdd3;
    background: #fff1f2;
    color: #9f1239;
}

@media (max-width: 600px) {
    .satpam-received-page .received-header {
        align-items: stretch;
    }

    .satpam-received-page .received-header .received-button {
        width: 100%;
    }
}

/* PENYESUAIAN TOMBOL AKSI SATPAM */
.satpam-received-page .received-actions {
    align-items: center;
    flex-wrap: nowrap;
    gap: 8px;
}

.satpam-received-page .received-actions .received-action,
.satpam-received-page .received-actions button.received-delete-button {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    box-sizing: border-box !important;
    min-height: 34px !important;
    height: 34px !important;
    padding: 0 12px !important;
    border-radius: 6px !important;
    font-family: inherit !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    line-height: 18px !important;
}

.satpam-received-page th:last-child,
.satpam-received-page td:last-child {
    min-width: 155px;
}

.satpam-received-page button.received-action.received-delete-button {
    border: 1px solid #b42318 !important;
    background: #b42318 !important;
    color: #ffffff !important;
    cursor: pointer;
}

.satpam-received-page button.received-action.received-delete-button:hover {
    border-color: #991b1b !important;
    background: #991b1b !important;
    color: #ffffff !important;
}

/* PERTAHANKAN WARNA TOMBOL HAPUS */
.satpam-received-page .received-actions button.received-delete-button {
    background-color: #b42318 !important;
    border-color: #b42318 !important;
    color: #ffffff !important;
}

.satpam-received-page .received-actions button.received-delete-button:hover {
    background-color: #991b1b !important;
    border-color: #991b1b !important;
    color: #ffffff !important;
}
</style>
@endpush

@section('content')
<div class="content satpam-received-page">

    @if (session('success'))
        <div class="received-alert">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="received-alert error">
            {{ session('error') }}
        </div>
    @endif

    <div class="received-header">


        <a
            href="{{ route('satpam.barang-temuan.create') }}"
            class="received-button"
        >
            + Catat Barang Baru
        </a>
    </div>

    <div class="received-card">
        <div class="received-table-wrap">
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
                            <td>{{ $barangTemuan->firstItem() + $loop->index }}</td>
                            <td>{{ $item->nama_publik }}</td>
                            <td>{{ $item->kategori }}</td>
                            <td>
                                {{ $item->tanggal_ditemukan
                                    ? \Carbon\Carbon::parse($item->tanggal_ditemukan)->format('d-m-Y')
                                    : '-' }}
                            </td>
                            <td>{{ $item->lokasi_ditemukan }}</td>
                            <td>
                                <span class="received-status {{ match ($item->status) {
                                    'Diterima Satpam' => 'status-pending',
                                    'Dipublikasikan', 'Diserahkan' => 'status-approved',
                                    'Ditolak' => 'status-rejected',
                                    'Dalam Proses Penyerahan' => 'status-other',
                                    default => '',
                                } }}">
                                    {{ $item->status }}
                                </span>
                            </td>
                            <td>
                                <div class="received-actions">
                                    @if ($item->status === 'Diterima Satpam')
                                        <a
                                            href="{{ route('satpam.barang-temuan.edit', $item->id_barang) }}"
                                            class="received-action"
                                        >
                                            Ubah
                                        </a>
                                    @endif
                                    @if ($item->status === 'Diterima Satpam')
                                        <form
                                            action="{{ route('satpam.barang-temuan.destroy', $item->id_barang) }}"
                                            method="POST"
                                            class="received-delete-form"
                                            onsubmit="return confirm('Yakin ingin menghapus barang ini beserta foto-fotonya? Data yang sudah dihapus tidak dapat dikembalikan.');"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="received-action received-delete-button btn-delete">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="received-empty">
                                Belum ada barang yang diterima.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($barangTemuan->hasPages())
            <div class="received-pagination">
                {{ $barangTemuan->links() }}
            </div>
        @endif
    </div>
</div>
@endsection