@extends('admin.layouts.app')

@section('title', 'Antrean Validasi Barang')
@section('heading', 'Antrean Validasi Barang')

@section('pageStyles')
<style>
.admin-antrean-page {
    width: 100%;
    min-width: 0;
    color: #30283a;
    font-family: Arial, Helvetica, sans-serif;
    font-size: 14px;
}

.admin-antrean-page * {
    box-sizing: border-box;
}

.admin-antrean-page .antrean-container {
    width: 100%;
    max-width: 1250px;
    margin: 0 auto;
    padding: 22px;
    background: #fff;
    border: 1px solid #eee8f2;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(35, 22, 49, .05);
}

.admin-antrean-page .page-title {
    margin: 0 0 8px;
    color: #392451;
    font-size: 20px;
    line-height: 1.4;
}

.admin-antrean-page .page-description {
    margin: 0 0 16px;
    color: #62596b;
    line-height: 1.6;
}

/* Tombol */
.admin-antrean-page .action-link,
.admin-antrean-page .antrean-filter-actions button,
.admin-antrean-page .antrean-filter-actions a {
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
    text-align: center;
    text-decoration: none;
    cursor: pointer;
    transition: background-color .18s ease,
                border-color .18s ease,
                color .18s ease;
}

.admin-antrean-page .action-link:hover,
.admin-antrean-page .antrean-filter-actions a:hover {
    background: #e8e0ef;
    border-color: #d5c8e1;
    color: #392451;
}

.admin-antrean-page .action-link.primary,
.admin-antrean-page .antrean-filter-actions button {
    background: #4b2d73;
    border-color: #4b2d73;
    color: #fff;
}

.admin-antrean-page .action-link.primary:hover,
.admin-antrean-page .antrean-filter-actions button:hover {
    background: #62408b;
    border-color: #62408b;
    color: #fff;
}

.admin-antrean-page .action-link.outline {
    background: #fff;
    border-color: #e2d9eb;
    color: #49365e;
}

.admin-antrean-page .action-link.outline:hover {
    background: #f1edf5;
    border-color: #d5c8e1;
}

.admin-antrean-page .action-link:focus-visible,
.admin-antrean-page .antrean-filter-actions button:focus-visible,
.admin-antrean-page .antrean-filter-actions a:focus-visible {
    outline: 3px solid rgba(98, 64, 139, .25);
    outline-offset: 2px;
}

/* Tombol aksi tabel */
.admin-antrean-page .table-actions .action-link {
    min-height: 36px;
    padding: 7px 12px;
    font-size: 13px;
    white-space: nowrap;
}

/* Notifikasi */
.admin-antrean-page .alert {
    padding: 12px 15px;
    margin: 15px 0;
    border: 1px solid #d5c8e1;
    border-radius: 7px;
    background: #f1edf5;
    color: #49365e;
    font-size: 14px;
}

/* Statistik */
.admin-antrean-page .stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
    margin: 20px 0;
}

.admin-antrean-page .stat {
    min-width: 0;
    padding: 17px;
    border: 1px solid #eee8f2;
    border-radius: 9px;
    background: #fff;
}

.admin-antrean-page .stat strong {
    display: block;
    margin-bottom: 8px;
    color: #4b2d73;
    font-size: 25px;
    line-height: 1.3;
}

.admin-antrean-page .stat span {
    color: #62596b;
    font-size: 13px;
    line-height: 1.5;
}

/* Filter */
.admin-antrean-page .admin-antrean-filters {
    display: grid;
    grid-template-columns: minmax(200px, 1.6fr) minmax(160px, 1fr) minmax(150px, 1fr) auto;
    align-items: end;
    gap: 12px;
    width: 100%;
    margin: 20px 0;
    padding: 15px;
    border: 1px solid #eee8f2;
    border-radius: 9px;
    background: #fff;
}

.admin-antrean-page .filter-field {
    display: flex;
    flex-direction: column;
    gap: 6px;
    min-width: 0;
}

.admin-antrean-page .filter-field label {
    color: #49365e;
    font-size: 13px;
    font-weight: 600;
}

.admin-antrean-page .filter-field input,
.admin-antrean-page .filter-field select {
    width: 100%;
    min-width: 0;
    height: 40px;
    padding: 8px 11px;
    border: 1px solid #d9d1e1;
    border-radius: 7px;
    background: #fff;
    color: #30283a;
    font-family: Arial, Helvetica, sans-serif;
    font-size: 14px;
}

.admin-antrean-page .filter-field input:focus,
.admin-antrean-page .filter-field select:focus {
    border-color: #62408b;
    outline: 3px solid rgba(98, 64, 139, .12);
}

.admin-antrean-page .antrean-filter-actions {
    display: flex;
    align-items: center;
    gap: 8px;
}

/* Tabel */
.admin-antrean-page .table-wrapper {
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

.admin-antrean-page table {
    width: 100%;
    min-width: 950px;
    margin-top: 15px;
    border-collapse: collapse;
    background: #fff;
    font-size: 13px;
}

.admin-antrean-page th,
.admin-antrean-page td {
    padding: 7px 12px;
    border: 1px solid #e5e1e9;
    text-align: left;
    vertical-align: middle;
    line-height: 1.45;
}

.admin-antrean-page th {
    background: #f2edf7;
    color: #392451;
    font-weight: 700;
}

.admin-antrean-page tbody tr:nth-child(even) {
    background: #faf8fc;
}

.admin-antrean-page tbody tr:hover {
    background: #f5f0fa;
}

/* Badge status */
.admin-antrean-page .status {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    max-width: 100%;
    padding: 5px 9px;
    border: 1px solid transparent;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
    line-height: 1.35;
    white-space: nowrap;
}

.admin-antrean-page .waiting {
    background: #fff4d6;
    border-color: #e5b83b;
    color: #805b00;
}

.admin-antrean-page .approved {
    background: #e5f3df;
    border-color: #70ad47;
    color: #386525;
}

.admin-antrean-page .rejected {
    background: #fde8e8;
    border-color: #cc6666;
    color: #922d2d;
}

.admin-antrean-page .process {
    background: #f0e5f7;
    border-color: #a477c1;
    color: #60377b;
}

/* Data kosong */
.admin-antrean-page .empty {
    padding: 24px 12px;
    color: #756d7d;
    text-align: center;
}

/* Pagination */
.admin-antrean-page .pagination {
    margin-top: 20px;
}

.admin-antrean-page .pagination nav {
    display: flex;
    justify-content: center;
}

.admin-antrean-page .pagination nav div {
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
}

/* Responsif */
@media (max-width: 950px) {
    .admin-antrean-page .admin-antrean-filters {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .admin-antrean-page .antrean-filter-actions {
        align-self: end;
    }
}

@media (max-width: 800px) {
    .admin-antrean-page .stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 560px) {
    .admin-antrean-page .antrean-container {
        padding: 14px;
    }

    .admin-antrean-page .admin-antrean-filters {
        grid-template-columns: 1fr;
        padding: 12px;
    }

    .admin-antrean-page .antrean-filter-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
    }

    .admin-antrean-page .antrean-filter-actions button,
    .admin-antrean-page .antrean-filter-actions a {
        width: 100%;
    }

    .admin-antrean-page .stat {
        padding: 13px;
    }

    .admin-antrean-page .stat strong {
        font-size: 22px;
    }
}

@media (max-width: 380px) {
    .admin-antrean-page .stats {
        grid-template-columns: 1fr;
    }

    .admin-antrean-page .antrean-filter-actions {
        grid-template-columns: 1fr;
    }
}

/* FIX MOBILE ANTREAN BARANG ADMIN */
@media (max-width: 560px) {
    .admin-antrean-page,
    .admin-antrean-page .antrean-container {
        width: 100%;
        max-width: 100%;
        min-width: 0;
    }

    .admin-antrean-page .antrean-container {
        padding: 12px;
    }

    .admin-antrean-page .page-title,
    .admin-antrean-page .page-description {
        overflow-wrap: anywhere;
    }

    .admin-antrean-page .stats,
    .admin-antrean-page .stat,
    .admin-antrean-page .admin-antrean-filters,
    .admin-antrean-page .filter-field {
        min-width: 0;
        max-width: 100%;
    }

    .admin-antrean-page .filter-field input,
    .admin-antrean-page .filter-field select {
        width: 100%;
        min-width: 0;
        max-width: 100%;
    }

    .admin-antrean-page .antrean-filter-actions {
        width: 100%;
        min-width: 0;
    }

    .admin-antrean-page .antrean-filter-actions button,
    .admin-antrean-page .antrean-filter-actions a {
        min-width: 0;
        padding-left: 8px;
        padding-right: 8px;
        overflow-wrap: anywhere;
    }

    .admin-antrean-page .table-wrapper {
        display: block;
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
        overflow-y: hidden;
        overscroll-behavior-x: contain;
        -webkit-overflow-scrolling: touch;
    }

    .admin-antrean-page .table-wrapper table {
        min-width: 950px;
        width: 100%;
    }

    .admin-antrean-page .pagination {
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
        overflow-y: hidden;
    }

    .admin-antrean-page .pagination nav,
    .admin-antrean-page .pagination nav div {
        max-width: 100%;
        flex-wrap: wrap;
    }
}

@media (max-width: 380px) {
    .admin-antrean-page .antrean-container {
        padding: 10px;
    }

    .admin-antrean-page .stat {
        padding: 12px;
    }
}
</style>
@endsection

@section('content')
<section class="admin-antrean-page">
    <div class="antrean-container">
        {{-- BREADCRUMB --}}


        <div style="display:flex;flex-wrap:wrap;gap:10px;">
            <a href="{{ route('dashboard.admin') }}" class="action-link">
                Kembali ke Dashboard
            </a>

            <a href="{{ route('admin.barang-diterima.create') }}" class="action-link primary">
                + Catat Barang Langsung
            </a>
        </div>

        @if (session('success'))
            <div class="alert">
                {{ session('success') }}
            </div>
        @endif

        {{-- Statistik --}}
        <div class="stats">

            <div class="stat">
                <strong>{{ $jumlahSemua }}</strong>
                <span>Total Barang</span>
            </div>

            <div class="stat">
                <strong>{{ $jumlahMenunggu }}</strong>
                <span>Diterima Satpam</span>
            </div>

            <div class="stat">
                <strong>{{ $jumlahDipublikasikan }}</strong>
                <span>Dipublikasikan</span>
            </div>

            <div class="stat">
                <strong>{{ $jumlahDiserahkan }}</strong>
                <span>Sudah Diserahkan</span>
            </div>

        </div>

        {{-- Filter --}}
        <form
            action="{{ route('admin.antrean-barang.index') }}"
            method="GET"
            class="admin-antrean-filters">

            <div class="filter-field">
                <label for="antrean-cari">Cari barang</label>
                <input
                    id="antrean-cari"
                    type="text"
                    name="cari"
                    placeholder="Cari nama barang..."
                    value="{{ request('cari') }}">
            </div>

            <div class="filter-field">
                <label for="antrean-status">Status</label>
                <select id="antrean-status" name="status">
                    <option value="">Semua Status</option>
                    <option value="Diterima Satpam" @selected(request('status') === 'Diterima Satpam')>
                        Diterima Satpam
                    </option>
                    <option value="Dipublikasikan" @selected(request('status') === 'Dipublikasikan')>
                        Dipublikasikan
                    </option>
                    <option value="Ditolak" @selected(request('status') === 'Ditolak')>
                        Ditolak
                    </option>
                    <option value="Dalam Proses Penyerahan" @selected(request('status') === 'Dalam Proses Penyerahan')>
                        Dalam Proses Penyerahan
                    </option>
                    <option value="Diserahkan" @selected(request('status') === 'Diserahkan')>
                        Diserahkan
                    </option>
                </select>
            </div>

            <div class="filter-field">
                <label for="antrean-sumber">Sumber</label>
                <select id="antrean-sumber" name="sumber">
                    <option value="">Semua Sumber</option>
                    <option value="Satpam" @selected(request('sumber') === 'Satpam')>
                        Satpam
                    </option>
                    <option value="Langsung" @selected(request('sumber') === 'Langsung')>
                        Langsung
                    </option>
                </select>
            </div>

            <div class="antrean-filter-actions">
                <button type="submit">Terapkan</button>
                <a href="{{ route('admin.antrean-barang.index') }}">
                    Atur Ulang
                </a>
            </div>
        </form>

        {{-- Tabel Barang --}}
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Barang</th>
                        <th>Sumber</th>
                        <th>Penerima</th>
                        <th>Tanggal Ditemukan</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($barang as $item)

                        @php
                            $statusClass = match ($item->status) {
                                'Diterima Satpam' => 'waiting',
                                'Dipublikasikan' => 'approved',
                                'Ditolak' => 'rejected',
                                'Dalam Proses Penyerahan' => 'process',
                                'Diserahkan' => 'approved',
                                default => '',
                            };

                            if ($item->sumber_penerimaan === 'Satpam') {
                                $namaPenerima = $item->satpam->nama ?? '-';
                            } else {
                                $namaPenerima = $item->adminPenerima->nama ?? '-';
                            }
                        @endphp

                        <tr>
                            <td>{{ $barang->firstItem() + $loop->index }}</td>

                            <td>{{ $item->nama_publik }}</td>

                            <td>{{ $item->sumber_penerimaan }}</td>

                            <td>{{ $namaPenerima }}</td>

                            <td>
                                {{ $item->tanggal_ditemukan->format('d-m-Y') }}
                            </td>

                            <td>{{ $item->lokasi_ditemukan }}</td>

                            <td>
                                <span class="status {{ $statusClass }}">
                                    {{ $item->status }}
                                </span>
                            </td>

                            <td class="table-actions">
                                @if (
                                    $item->sumber_penerimaan === 'Satpam'
                                    && $item->status === 'Diterima Satpam'
                                )
                                    <a
                                        href="{{ route('admin.validasi-barang.show', $item->id_barang) }}"
                                        class="action-link primary">
                                        Periksa
                                    </a>

                                @elseif (
                                    $item->sumber_penerimaan === 'Langsung'
                                    && $item->status === 'Dipublikasikan'
                                )
                                    <a
                                        href="{{ route('admin.barang-diterima.edit', $item->id_barang) }}"
                                        class="action-link outline">
                                        Lihat Detail
                                    </a>

                                @else
                                    <span>-</span>
                                @endif
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="8" class="empty">
                                Belum ada barang yang tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="pagination">
            {{ $barang->links() }}
        </div>

    </div>
</section>
@endsection
