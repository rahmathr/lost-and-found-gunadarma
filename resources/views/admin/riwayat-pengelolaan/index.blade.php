@extends('admin.layouts.app')

@section('title', 'Riwayat Pengelolaan')
@section('heading', 'Riwayat Pengelolaan')

@section('pageStyles')
<style>
    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php {
        width: 100%;
        min-width: 0;
        color: #392f46;
        font-family: Arial, Helvetica, sans-serif;
    }

    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .riwayat-section-title {
        margin: 0 0 12px;
        color: #392451;
        font-size: 15px;
        line-height: 1.4;
        font-weight: 700;
    }

    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .riwayat-filter-section {
        margin-bottom: 22px;
        padding: 17px;
        border: 1px solid #e2d9eb;
        border-radius: 9px;
        background: #fff;
        box-shadow: 0 2px 8px rgba(35, 22, 49, .045);
    }

    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .lf-filter {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr)) auto;
        gap: 13px;
        align-items: end;
    }

    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .lf-filter__field {
        min-width: 0;
    }

    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .lf-filter__field label {
        display: block;
        margin-bottom: 6px;
        color: #49365e;
        font-size: 13px;
        font-weight: 600;
    }

    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .lf-filter__field input,
    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .lf-filter__field select {
        box-sizing: border-box;
        width: 100%;
        min-height: 40px;
        padding: 9px 10px;
        border: 1px solid #d4cbdc;
        border-radius: 6px;
        background: #fff;
        color: #30283a;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 13px;
    }

    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .lf-filter__field input:focus,
    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .lf-filter__field select:focus {
        outline: none;
        border-color: #4b2d73;
        box-shadow: 0 0 0 3px rgba(75, 45, 115, .10);
    }

    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .lf-filter__actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 7px;
    }

    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .lf-filter__actions button,
    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .lf-filter__actions a {
        display: inline-flex;
        min-height: 40px;
        align-items: center;
        justify-content: center;
        padding: 9px 14px;
        border: 1px solid;
        border-radius: 7px;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
        cursor: pointer;
    }

    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .lf-filter__actions button {
        border-color: #4b2d73;
        background: #4b2d73;
        color: #fff;
    }

    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .lf-filter__actions button:hover {
        border-color: #62408b;
        background: #62408b;
    }

    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .lf-filter__actions a {
        border-color: #d9d1e1;
        background: #f1edf5;
        color: #49365e;
    }

    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .lf-filter__actions a:hover {
        background: #e8def1;
    }

    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .riwayat-alert {
        padding: 12px 14px;
        margin-bottom: 16px;
        border: 1px solid #f0b8b4;
        border-radius: 7px;
        background: #fff1f0;
        color: #941f16;
        font-size: 13px;
        line-height: 1.6;
    }

    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .riwayat-alert div + div {
        margin-top: 4px;
    }

    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .riwayat-summary {
        margin-bottom: 12px;
        color: #756d7d;
        font-size: 13px;
        line-height: 1.5;
    }

    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .riwayat-table-wrapper {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #e2d9eb;
        border-radius: 9px;
        background: #fff;
        box-shadow: 0 2px 8px rgba(35, 22, 49, .045);
    }

    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .riwayat-table {
        width: 100%;
        min-width: 650px;
        border-collapse: separate;
        border-spacing: 0;
        background: #fff;
    }

    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .riwayat-table th,
    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .riwayat-table td {
        padding: 11px 13px;
        border: 0;
        border-bottom: 1px solid #e9e3ef;
        text-align: left;
        vertical-align: middle;
        font-size: 13px;
        line-height: 1.5;
    }

    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .riwayat-table th {
        background: #f1edf5;
        color: #392451;
        font-weight: 700;
        white-space: nowrap;
    }

    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .riwayat-table tbody tr:nth-child(even) {
        background: #fbf9fd;
    }

    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .riwayat-table tbody tr:hover {
        background: #f5f0fa;
    }

    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .riwayat-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .actor-role {
        display: block;
        margin-top: 3px;
        color: #756d7d;
        font-size: 11px;
    }

    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .reference {
        display: inline-flex;
        max-width: 100%;
        align-items: center;
        padding: 5px 9px;
        border: 1px solid #e2d9eb;
        border-radius: 6px;
        background: #f1edf5;
        color: #49365e;
        font-size: 12px;
        line-height: 1.4;
        overflow-wrap: anywhere;
    }

    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .empty {
        padding: 25px 15px !important;
        color: #756d7d;
        text-align: center !important;
    }

    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .riwayat-pengelolaan-pagination {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: 18px;
        padding: 14px 0 4px;
        border-top: 1px solid #eee8f2;
        color: #62596b;
        font-size: 13px;
    }

    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .riwayat-pengelolaan-pagination__info {
        line-height: 1.5;
    }

    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .riwayat-pengelolaan-pagination__nav {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 5px;
    }

    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .riwayat-pengelolaan-pagination__nav a,
    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .riwayat-pengelolaan-pagination__number,
    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .riwayat-pengelolaan-pagination__control {
        display: inline-flex;
        min-width: 34px;
        min-height: 34px;
        align-items: center;
        justify-content: center;
        padding: 6px 10px;
        border: 1px solid #e1d8eb;
        border-radius: 6px;
        background: #fff;
        color: #4b2d73;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.2;
        text-decoration: none;
        white-space: nowrap;
    }

    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .riwayat-pengelolaan-pagination__nav a:hover {
        border-color: #62408b;
        background: #f5f0fa;
    }

    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .riwayat-pengelolaan-pagination__number.is-active {
        border-color: #4b2d73;
        background: #4b2d73;
        color: #fff;
    }

    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .riwayat-pengelolaan-pagination__control.is-disabled {
        border-color: #eee8f2;
        background: #faf9fb;
        color: #aaa2b2;
        cursor: not-allowed;
    }

    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .riwayat-pengelolaan-pagination__dots {
        display: inline-flex;
        min-width: 22px;
        align-items: center;
        justify-content: center;
        color: #8a8193;
    }

    @media (max-width: 900px) {
        .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .lf-filter {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .lf-filter__actions {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 600px) {
    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php {
        width: 100%;
        min-width: 0;
        max-width: 100%;
        box-sizing: border-box;
    }

    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .riwayat-filter-section {
        width: 100%;
        min-width: 0;
        max-width: 100%;
        padding: 12px;
        box-sizing: border-box;
    }

    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .lf-filter {
        display: grid !important;
        grid-template-columns: minmax(0, 1fr) !important;
        width: 100%;
        min-width: 0;
        gap: 11px;
        box-sizing: border-box;
    }

    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .lf-filter__field {
        width: 100%;
        min-width: 0;
        box-sizing: border-box;
    }

    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .lf-filter__field input,
    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .lf-filter__field select {
        width: 100%;
        min-width: 0;
        max-width: 100%;
        box-sizing: border-box;
        font-size: 16px;
    }

    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .lf-filter__actions {
        grid-column: auto !important;
        display: flex;
        flex-wrap: wrap;
        width: 100%;
        min-width: 0;
        gap: 8px;
    }

    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .lf-filter__actions button,
    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .lf-filter__actions a {
        flex: 1 1 0;
        min-width: 0;
        max-width: 100%;
        box-sizing: border-box;
        white-space: normal;
        text-align: center;
    }

    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .riwayat-alert {
        max-width: 100%;
        overflow-wrap: anywhere;
        box-sizing: border-box;
    }

    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .riwayat-summary {
        overflow-wrap: anywhere;
    }

    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .riwayat-table-wrapper {
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        box-sizing: border-box;
    }

    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .riwayat-table {
        min-width: 650px;
    }

    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .riwayat-table td {
        overflow-wrap: anywhere;
    }

    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .reference {
        white-space: normal;
        overflow-wrap: anywhere;
    }

    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .riwayat-pengelolaan-pagination {
        width: 100%;
        min-width: 0;
        align-items: flex-start;
        flex-direction: column;
        box-sizing: border-box;
    }

    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .riwayat-pengelolaan-pagination__info {
        max-width: 100%;
        overflow-wrap: anywhere;
    }

    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .riwayat-pengelolaan-pagination__nav {
        display: flex;
        flex-wrap: wrap;
        width: 100%;
        max-width: 100%;
        gap: 5px;
    }

    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .riwayat-pengelolaan-pagination__nav a,
    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .riwayat-pengelolaan-pagination__number,
    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .riwayat-pengelolaan-pagination__control {
        min-width: 34px;
        max-width: 100%;
        box-sizing: border-box;
    }
}
@media (max-width: 380px) {
    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .riwayat-filter-section {
        padding: 10px;
    }

    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .riwayat-table th,
    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .riwayat-table td {
        padding: 10px;
    }

    .admin-kampus-admin-riwayat-pengelolaan-index-blade-php .riwayat-pengelolaan-pagination__control {
        white-space: normal;
        text-align: center;
    }
}
</style>
@endsection

@section('content')
<div class="admin-kampus-page admin-kampus-admin-riwayat-pengelolaan-index-blade-php">
    {{-- BREADCRUMB --}}
    @if ($errors->any())
        <div class="riwayat-alert">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <section class="riwayat-filter-section">
        <h3 class="riwayat-section-title">Filter Riwayat</h3>

        <form
            method="GET"
            action="{{ route('admin.riwayat-pengelolaan.index') }}"
            class="lf-filter lf-filter--grid"
        >
            <div class="lf-filter__field">
                <label for="tanggal_mulai">Tanggal Mulai</label>

                <input
                    type="date"
                    id="tanggal_mulai"
                    name="tanggal_mulai"
                    value="{{ request('tanggal_mulai') }}"
                >
            </div>

            <div class="lf-filter__field">
                <label for="tanggal_akhir">Tanggal Akhir</label>

                <input
                    type="date"
                    id="tanggal_akhir"
                    name="tanggal_akhir"
                    value="{{ request('tanggal_akhir') }}"
                >
            </div>

            <div class="lf-filter__field">
                <label for="jenis_tindakan">Jenis Tindakan</label>

                <select id="jenis_tindakan" name="jenis_tindakan">
                    <option value="">Semua Tindakan</option>

                    @foreach ($jenisTindakan as $jenis)
                        <option
                            value="{{ $jenis }}"
                            @selected(request('jenis_tindakan') === $jenis)
                        >
                            {{ $jenis }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="lf-filter__actions">
                <button type="submit">Terapkan</button>

                <a href="{{ route('admin.riwayat-pengelolaan.index') }}">
                    Atur Ulang
                </a>
            </div>
        </form>
    </section>



    <div class="riwayat-summary">
        Total {{ $aktivitas->total() }} aktivitas ditemukan.
    </div>

    <div class="riwayat-table-wrapper">
        <table class="riwayat-table">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Aktor</th>
                    <th>Tindakan</th>
                    <th>Referensi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($aktivitas as $item)
                    <tr>
                        <td>
                            {{ $item->waktu
                                ? $item->waktu->format('d M Y H:i')
                                : '-' }}
                        </td>

                        <td>
                            @if ($item->id_admin)
                                {{ $item->admin->nama ?? '-' }}

                                <span class="actor-role">
                                    Admin Kampus
                                </span>
                            @elseif ($item->id_satpam)
                                {{ $item->satpam->nama ?? '-' }}

                                <span class="actor-role">
                                    Satpam
                                </span>
                            @else
                                -
                            @endif
                        </td>

                        <td>
                            {{ $item->tindakan }}
                        </td>

                        <td>
                            <span class="reference">
                                {{ $item->referensi_jenis ?? '-' }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="empty">
                            Belum ada aktivitas yang sesuai dengan filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @php
        $aktivitas->appends(request()->query());

        $halamanSekarang = $aktivitas->currentPage();
        $halamanTerakhir = $aktivitas->lastPage();
        $halamanAwal = max(1, $halamanSekarang - 2);
        $halamanAkhir = min($halamanTerakhir, $halamanSekarang + 2);
    @endphp

    <div class="riwayat-pengelolaan-pagination">

        <div class="riwayat-pengelolaan-pagination__info">
            Menampilkan
            <strong>{{ $aktivitas->firstItem() ?? 0 }}–{{ $aktivitas->lastItem() ?? 0 }}</strong>
            dari <strong>{{ $aktivitas->total() }}</strong> aktivitas
        </div>

        @if ($aktivitas->hasPages())
            <nav
                class="riwayat-pengelolaan-pagination__nav"
                aria-label="Navigasi halaman riwayat pengelolaan"
            >
                @if ($aktivitas->onFirstPage())
                    <span
                        class="riwayat-pengelolaan-pagination__control is-disabled"
                        aria-disabled="true"
                    >
                        ‹ Sebelumnya
                    </span>
                @else
                    <a
                        class="riwayat-pengelolaan-pagination__control"
                        href="{{ $aktivitas->previousPageUrl() }}"
                    >
                        ‹ Sebelumnya
                    </a>
                @endif

                @if ($halamanAwal > 1)
                    <a
                        class="riwayat-pengelolaan-pagination__number"
                        href="{{ $aktivitas->url(1) }}"
                    >
                        1
                    </a>

                    @if ($halamanAwal > 2)
                        <span class="riwayat-pengelolaan-pagination__dots">
                            …
                        </span>
                    @endif
                @endif

                @for ($halaman = $halamanAwal; $halaman <= $halamanAkhir; $halaman++)
                    @if ($halaman === $halamanSekarang)
                        <span
                            class="riwayat-pengelolaan-pagination__number is-active"
                            aria-current="page"
                        >
                            {{ $halaman }}
                        </span>
                    @else
                        <a
                            class="riwayat-pengelolaan-pagination__number"
                            href="{{ $aktivitas->url($halaman) }}"
                        >
                            {{ $halaman }}
                        </a>
                    @endif
                @endfor

                @if ($halamanAkhir < $halamanTerakhir)
                    @if ($halamanAkhir < $halamanTerakhir - 1)
                        <span class="riwayat-pengelolaan-pagination__dots">
                            …
                        </span>
                    @endif

                    <a
                        class="riwayat-pengelolaan-pagination__number"
                        href="{{ $aktivitas->url($halamanTerakhir) }}"
                    >
                        {{ $halamanTerakhir }}
                    </a>
                @endif

                @if ($aktivitas->hasMorePages())
                    <a
                        class="riwayat-pengelolaan-pagination__control"
                        href="{{ $aktivitas->nextPageUrl() }}"
                    >
                        Berikutnya ›
                    </a>
                @else
                    <span
                        class="riwayat-pengelolaan-pagination__control is-disabled"
                        aria-disabled="true"
                    >
                        Berikutnya ›
                    </span>
                @endif
            </nav>
        @endif

    </div>

</div>
@endsection
