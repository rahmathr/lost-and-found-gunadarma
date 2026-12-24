@extends('admin.layouts.app')

@section('title', 'Penyerahan Barang')
@section('heading', 'Penyerahan Barang')

@section('pageStyles')
<style>
    .admin-kampus-admin-penyerahan-index-blade-php {
        width: 100%;
        color: #30283a;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 14px;
    }

    .admin-kampus-admin-penyerahan-index-blade-php .content {
        width: 100%;
        padding: 22px 20px;
    }

    .admin-kampus-admin-penyerahan-index-blade-php h3 {
        margin: 0 0 16px;
        color: #392451;
        font-size: 17px;
        font-weight: 700;
        line-height: 1.4;
    }

    /* Notifikasi */
    .admin-kampus-admin-penyerahan-index-blade-php .alert {
        padding: 13px 16px;
        margin-bottom: 18px;
        border: 1px solid transparent;
        border-radius: 7px;
        font-size: 14px;
        line-height: 1.5;
    }

    .admin-kampus-admin-penyerahan-index-blade-php .success {
        background: #eaf6ed;
        border-color: #c9e7d0;
        color: #216b37;
    }

    .admin-kampus-admin-penyerahan-index-blade-php .error {
        background: #fff0ef;
        border-color: #f1cfcc;
        color: #a12620;
    }

    .admin-kampus-admin-penyerahan-index-blade-php .alert ul {
        margin: 8px 0 0;
        padding-left: 22px;
    }

    /* Tabel */
    .admin-kampus-admin-penyerahan-index-blade-php .table-responsive {
        width: 100%;
        overflow-x: auto;
        margin-bottom: 18px;
        border: 1px solid #e5e0e9;
        border-radius: 8px;
        background: #fff;
    }

    .admin-kampus-admin-penyerahan-index-blade-php table {
        width: 100%;
        min-width: 700px;
        border-collapse: collapse;
        background: #fff;
        font-size: 13px;
    }

    .admin-kampus-admin-penyerahan-index-blade-php th,
    .admin-kampus-admin-penyerahan-index-blade-php td {
        padding: 12px;
        border-bottom: 1px solid #e9e4ed;
        text-align: left;
        vertical-align: middle;
        line-height: 1.45;
    }

    .admin-kampus-admin-penyerahan-index-blade-php th {
        background: #f1edf5;
        color: #49365e;
        font-weight: 700;
        white-space: nowrap;
    }

    .admin-kampus-admin-penyerahan-index-blade-php tbody tr:last-child td {
        border-bottom: 0;
    }

    .admin-kampus-admin-penyerahan-index-blade-php tbody tr:nth-child(even) {
        background: #faf9fc;
    }

    .admin-kampus-admin-penyerahan-index-blade-php tbody tr:hover {
        background: #f6f2fa;
    }

    .admin-kampus-admin-penyerahan-index-blade-php .empty {
        padding: 24px 16px;
        color: #777;
        text-align: center;
    }

    /* Status */
    .admin-kampus-admin-penyerahan-index-blade-php .status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 28px;
        padding: 5px 10px;
        border: 1px solid #e2d9eb;
        border-radius: 6px;
        background: #f1edf5;
        color: #49365e;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.3;
        white-space: normal;
    }

    /* Tombol */
    .admin-kampus-admin-penyerahan-index-blade-php .btn {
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
        text-align: center;
        cursor: pointer;
        transition: background .18s ease, border-color .18s ease;
    }

    .admin-kampus-admin-penyerahan-index-blade-php .btn:hover {
        background: #e8e0ef;
        border-color: #d5c8e1;
    }

    .admin-kampus-admin-penyerahan-index-blade-php .btn-primary {
        background: #4b2d73;
        border-color: #4b2d73;
        color: #fff;
    }

    .admin-kampus-admin-penyerahan-index-blade-php .btn-primary:hover {
        background: #62408b;
        border-color: #62408b;
        color: #fff;
    }

    .admin-kampus-admin-penyerahan-index-blade-php .btn:focus-visible {
        outline: 3px solid rgba(98, 64, 139, .25);
        outline-offset: 2px;
    }

    /* Form penyerahan */
    .admin-kampus-admin-penyerahan-index-blade-php .form-panel {
        width: 100%;
        margin-top: 26px;
        padding: 22px;
        border: 1px solid #e5e0e9;
        border-radius: 9px;
        background: #fff;
        box-shadow: 0 2px 8px rgba(35, 22, 49, .04);
    }

    .admin-kampus-admin-penyerahan-index-blade-php .form-panel h3 {
        padding-bottom: 14px;
        border-bottom: 1px solid #eee8f2;
    }

    .admin-kampus-admin-penyerahan-index-blade-php .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .admin-kampus-admin-penyerahan-index-blade-php .field {
        min-width: 0;
        margin-bottom: 18px;
    }

    .admin-kampus-admin-penyerahan-index-blade-php .field label,
    .admin-kampus-admin-penyerahan-index-blade-php .checkbox label {
        display: block;
        margin: 0 0 7px;
        color: #49365e;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.45;
    }

    .admin-kampus-admin-penyerahan-index-blade-php input[type="text"],
    .admin-kampus-admin-penyerahan-index-blade-php input[type="datetime-local"],
    .admin-kampus-admin-penyerahan-index-blade-php textarea {
        display: block;
        width: 100%;
        min-height: 40px;
        padding: 9px 11px;
        border: 1px solid #d4cddc;
        border-radius: 6px;
        background: #fff;
        color: #30283a;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 14px;
        outline: none;
    }

    .admin-kampus-admin-penyerahan-index-blade-php input:focus,
    .admin-kampus-admin-penyerahan-index-blade-php textarea:focus {
        border-color: #7040a5;
        box-shadow: 0 0 0 3px rgba(112, 64, 165, .12);
    }

    .admin-kampus-admin-penyerahan-index-blade-php input[readonly] {
        background: #f7f5fa;
        color: #6c6177;
        cursor: default;
    }

    .admin-kampus-admin-penyerahan-index-blade-php textarea {
        min-height: 100px;
        resize: vertical;
        line-height: 1.5;
    }

    /* Konfirmasi identitas */
    .admin-kampus-admin-penyerahan-index-blade-php .checkbox {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 8px 0 18px;
    }

    .admin-kampus-admin-penyerahan-index-blade-php .checkbox input {
        appearance: auto !important;
        -webkit-appearance: checkbox !important;
        display: block !important;
        box-sizing: border-box !important;
        width: 17px !important;
        min-width: 17px !important;
        max-width: 17px !important;
        height: 17px !important;
        min-height: 17px !important;
        max-height: 17px !important;
        flex: 0 0 17px !important;
        padding: 0 !important;
        margin: 0 !important;
        accent-color: #4b2d73;
        cursor: pointer;
    }

    .admin-kampus-admin-penyerahan-index-blade-php .checkbox label {
        margin: 0;
        color: #49365e;
        font-weight: 500;
        cursor: pointer;
    }

    .admin-kampus-admin-penyerahan-index-blade-php .validation {
        margin-top: 6px;
        color: #b42318;
        font-size: 12px;
        line-height: 1.4;
    }

    .admin-kampus-admin-penyerahan-index-blade-php .actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        margin-top: 20px;
    }

    /* Pagination */
    .admin-kampus-admin-penyerahan-index-blade-php .pagination {
        margin-top: 16px;
        font-size: 13px;
    }

    @media (max-width: 750px) {
        .admin-kampus-admin-penyerahan-index-blade-php .content {
            padding: 16px 12px;
        }

        .admin-kampus-admin-penyerahan-index-blade-php .form-grid {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .admin-kampus-admin-penyerahan-index-blade-php .form-panel {
            padding: 17px;
        }
    }

    @media (max-width: 480px) {
        .admin-kampus-admin-penyerahan-index-blade-php .actions {
            align-items: stretch;
            flex-direction: column;
        }

        .admin-kampus-admin-penyerahan-index-blade-php .actions .btn {
            width: 100%;
        }

        .admin-kampus-admin-penyerahan-index-blade-php .checkbox {
        align-items: center;
        }
    }

/* FIX MOBILE PENYERAHAN BARANG ADMIN */
@media (max-width: 600px) {
    .admin-kampus-admin-penyerahan-index-blade-php,
    .admin-kampus-admin-penyerahan-index-blade-php .content {
        width: 100%;
        min-width: 0;
        max-width: 100%;
        box-sizing: border-box;
    }

    .admin-kampus-admin-penyerahan-index-blade-php .alert {
        max-width: 100%;
        overflow-wrap: anywhere;
        box-sizing: border-box;
    }

    .admin-kampus-admin-penyerahan-index-blade-php .table-responsive {
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        box-sizing: border-box;
    }

    .admin-kampus-admin-penyerahan-index-blade-php table {
        min-width: 700px;
    }

    .admin-kampus-admin-penyerahan-index-blade-php .status {
        max-width: 130px;
        white-space: normal;
        overflow-wrap: anywhere;
        text-align: center;
    }

    .admin-kampus-admin-penyerahan-index-blade-php .form-panel {
        width: 100%;
        min-width: 0;
        max-width: 100%;
        padding: 15px;
        box-sizing: border-box;
    }

    .admin-kampus-admin-penyerahan-index-blade-php .form-grid {
        grid-template-columns: minmax(0, 1fr);
        gap: 0;
    }

    .admin-kampus-admin-penyerahan-index-blade-php .field {
        width: 100%;
        min-width: 0;
        box-sizing: border-box;
    }

    .admin-kampus-admin-penyerahan-index-blade-php input[type="text"],
    .admin-kampus-admin-penyerahan-index-blade-php input[type="datetime-local"],
    .admin-kampus-admin-penyerahan-index-blade-php textarea {
        width: 100%;
        min-width: 0;
        max-width: 100%;
        box-sizing: border-box;
        font-size: 16px;
    }

    .admin-kampus-admin-penyerahan-index-blade-php .checkbox {
        width: 100%;
        min-width: 0;
        align-items: center;
        box-sizing: border-box;
    }

    .admin-kampus-admin-penyerahan-index-blade-php .checkbox label {
        min-width: 0;
        overflow-wrap: anywhere;
    }

    .admin-kampus-admin-penyerahan-index-blade-php .actions {
        width: 100%;
        min-width: 0;
        flex-direction: column;
        align-items: stretch;
    }

    .admin-kampus-admin-penyerahan-index-blade-php .actions .btn {
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
        white-space: normal;
    }

    .admin-kampus-admin-penyerahan-index-blade-php .pagination {
        max-width: 100%;
        overflow-x: auto;
        box-sizing: border-box;
    }
}

@media (max-width: 380px) {
    .admin-kampus-admin-penyerahan-index-blade-php .content {
        padding: 12px 10px;
    }

    .admin-kampus-admin-penyerahan-index-blade-php .form-panel {
        padding: 12px;
    }

    .admin-kampus-admin-penyerahan-index-blade-php th,
    .admin-kampus-admin-penyerahan-index-blade-php td {
        padding: 10px;
    }
}
</style>
@endsection

@section('content')
<div class="admin-kampus-page admin-kampus-admin-penyerahan-index-blade-php">
    <section class="content">
            {{-- BREADCRUMB --}}
            {{-- Notifikasi berhasil --}}
        @if (session('success'))
            <div class="alert success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Notifikasi gagal --}}
        @if (session('error'))
            <div class="alert error">
                {{ session('error') }}
            </div>
        @endif

        {{-- Validasi --}}
        @if ($errors->any())
            <div class="alert error">
                <strong>Periksa kembali data yang dimasukkan:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <h3>Klaim Disetujui (Menunggu Penyerahan)</h3>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Pelapor</th>
                        <th>Barang</th>
                        <th>Tanggal Klaim</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($klaim as $item)
                        <tr>
                            <td>
                                {{ $item->pelaporKehilangan->nama ?? '-' }}
                            </td>

                            <td>
                                {{ $item->barangDitemukan->nama_publik ?? '-' }}
                            </td>

                            <td>
                                {{ $item->tanggal_klaim
                                    ? \Carbon\Carbon::parse($item->tanggal_klaim)->translatedFormat('d M Y')
                                    : '-' }}
                            </td>

                            <td>
                                <span class="status {{ match ($item->status) {
                                    'Disetujui', 'Diserahkan' => 'status-approved',
                                    'Ditolak' => 'status-rejected',
                                    'Menunggu Verifikasi' => 'status-pending',
                                    default => 'status-other',
                                } }}">
                                    {{ $item->status }}
                                </span>
                            </td>

                            <td>
                                <a
                                    href="{{ route('admin.penyerahan.index', ['klaim' => $item->id_klaim]) }}"
                                    class="btn btn-primary">
                                    Catat Penyerahan
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty">
                                Belum ada klaim yang menunggu penyerahan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $klaim->links() }}
        </div>

        {{-- Form penyerahan --}}
        @if ($klaimTerpilih)
            <div class="form-panel" id="form-penyerahan">

                <h3>Form Penyerahan Barang</h3>

                <form
                    action="{{ route('admin.penyerahan.store', $klaimTerpilih->id_klaim) }}"
                    method="POST">

                    @csrf

                    <div class="form-grid">

                        <div class="field">
                            <label>Klaim</label>

                            <input
                                type="text"
                                readonly
                                value="{{ $klaimTerpilih->pelaporKehilangan->nama ?? '-' }} - {{ $klaimTerpilih->barangDitemukan->nama_publik ?? '-' }}">
                        </div>

                        <div class="field">
                            <label for="tanggal_penyerahan">
                                Tanggal & Waktu Penyerahan *
                            </label>

                            <input
                                type="datetime-local"
                                id="tanggal_penyerahan"
                                name="tanggal_penyerahan"
                                value="{{ old('tanggal_penyerahan') }}"
                                required>

                            @error('tanggal_penyerahan')
                                <div class="validation">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <div class="field">
                        <label for="catatan">Catatan Penyerahan</label>

                        <textarea
                            id="catatan"
                            name="catatan"
                            maxlength="2000"
                            placeholder="Contoh: Barang diserahkan langsung kepada pemilik.">{{ old('catatan') }}</textarea>

                        @error('catatan')
                            <div class="validation">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="checkbox">
                        <input
                            type="checkbox"
                            id="konfirmasi_identitas"
                            name="konfirmasi_identitas"
                            value="1"
                            required
                            {{ old('konfirmasi_identitas') ? 'checked' : '' }}>

                        <label for="konfirmasi_identitas">
                            Identitas penerima telah dicocokkan dengan data pelapor / tanda pengenal
                        </label>
                    </div>

                    @error('konfirmasi_identitas')
                        <div class="validation">{{ $message }}</div>
                    @enderror

                    <div class="actions">
                        <button type="submit" class="btn btn-primary">
                            Catat Penyerahan
                        </button>

                        <a
                            href="{{ route('admin.penyerahan.index') }}"
                            class="btn">
                            Batal
                        </a>
                    </div>

                </form>
            </div>
        @endif

    </section>
</div>
@endsection
