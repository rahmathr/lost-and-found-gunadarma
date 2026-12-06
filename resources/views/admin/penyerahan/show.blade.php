@extends('admin.layouts.app')

@section('title', 'Proses Penyerahan Barang')
@section('heading', 'Proses Penyerahan Barang')

@section('pageStyles')
<style>
    .admin-kampus-admin-penyerahan-show-blade-php {
        width: 100%;
        color: #30283a;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 14px;
    }

    .admin-kampus-admin-penyerahan-show-blade-php .container {
        width: 100%;
        max-width: 850px;
        margin: 0 auto;
        padding: 24px;
        border: 1px solid #e5e0e9;
        border-radius: 9px;
        background: #fff;
        box-shadow: 0 2px 8px rgba(35, 22, 49, .04);
    }

    .admin-kampus-admin-penyerahan-show-blade-php h1 {
        margin: 0 0 12px;
        color: #392451;
        font-size: 23px;
        line-height: 1.35;
    }

    .admin-kampus-admin-penyerahan-show-blade-php h2 {
        margin: 25px 0 10px;
        padding-bottom: 9px;
        border-bottom: 1px solid #eee8f2;
        color: #49365e;
        font-size: 16px;
        line-height: 1.4;
    }

    .admin-kampus-admin-penyerahan-show-blade-php p {
        margin: 8px 0 14px;
        color: #62586c;
        font-size: 14px;
        line-height: 1.6;
    }

    .admin-kampus-admin-penyerahan-show-blade-php .detail {
        padding: 12px 0;
        border-bottom: 1px solid #eee8f2;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .admin-kampus-admin-penyerahan-show-blade-php .label {
        display: block;
        margin-bottom: 5px;
        color: #59476a;
        font-size: 13px;
        font-weight: 700;
    }

    /* Status */
    .admin-kampus-admin-penyerahan-show-blade-php .status {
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
    }

    /* Form */
    .admin-kampus-admin-penyerahan-show-blade-php form {
        margin-top: 18px;
    }

    .admin-kampus-admin-penyerahan-show-blade-php form label {
        display: block;
        margin-bottom: 8px;
        color: #49365e;
        font-size: 14px;
        font-weight: 600;
    }

    .admin-kampus-admin-penyerahan-show-blade-php input[type="datetime-local"] {
        display: block;
        width: 100%;
        min-height: 42px;
        padding: 10px 12px;
        border: 1px solid #d4cddc;
        border-radius: 6px;
        background: #fff;
        color: #30283a;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 14px;
        box-sizing: border-box;
    }

    .admin-kampus-admin-penyerahan-show-blade-php .checkbox {
        display: grid;
        grid-template-columns: 18px minmax(0, 1fr);
        align-items: center;
        column-gap: 10px;
        width: 100%;
        margin-top: 16px;
    }

    .admin-kampus-admin-penyerahan-show-blade-php .checkbox input {
        all: unset !important;
        appearance: checkbox !important;
        -webkit-appearance: checkbox !important;
        display: block !important;
        box-sizing: border-box !important;
        width: 18px !important;
        height: 18px !important;
        min-width: 18px !important;
        min-height: 18px !important;
        max-width: 18px !important;
        max-height: 18px !important;
        padding: 0 !important;
        margin: 0 !important;
        border: 0 !important;
        box-shadow: none !important;
        outline: none;
        accent-color: #5b3b78;
        cursor: pointer;
    }

    .admin-kampus-admin-penyerahan-show-blade-php .checkbox label {
        display: block;
        margin: 0;
        font-size: 14px;
        font-weight: 500;
        line-height: 1.45;
        cursor: pointer;
    }



    .admin-kampus-admin-penyerahan-show-blade-php textarea {
        display: block;
        width: 100%;
        min-height: 120px;
        padding: 11px 12px;
        border: 1px solid #d4cddc;
        border-radius: 6px;
        background: #fff;
        color: #30283a;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 14px;
        line-height: 1.5;
        resize: vertical;
        outline: none;
        box-sizing: border-box;
    }

    .admin-kampus-admin-penyerahan-show-blade-php textarea:focus {
        border-color: #7040a5;
        box-shadow: 0 0 0 3px rgba(112, 64, 165, .12);
    }

    .admin-kampus-admin-penyerahan-show-blade-php .error {
        margin-top: 6px;
        color: #b42318;
        font-size: 13px;
        line-height: 1.4;
    }

    /* Tombol */
    .admin-kampus-admin-penyerahan-show-blade-php .actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
        margin-top: 18px;
    }

    .admin-kampus-admin-penyerahan-show-blade-php .btn {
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
        transition: background .18s ease, border-color .18s ease;
    }

    .admin-kampus-admin-penyerahan-show-blade-php .btn-primary {
        border-color: #4b2d73;
        background: #4b2d73;
        color: #fff;
    }

    .admin-kampus-admin-penyerahan-show-blade-php .btn-primary:hover {
        border-color: #62408b;
        background: #62408b;
        color: #fff;
    }

    .admin-kampus-admin-penyerahan-show-blade-php .btn-secondary:hover {
        border-color: #d5c8e1;
        background: #e8e0ef;
    }

    .admin-kampus-admin-penyerahan-show-blade-php .btn:focus-visible {
        outline: 3px solid rgba(98, 64, 139, .25);
        outline-offset: 2px;
    }

    @media (max-width: 600px) {
        .admin-kampus-admin-penyerahan-show-blade-php .container {
            padding: 17px;
        }

        .admin-kampus-admin-penyerahan-show-blade-php h1 {
            font-size: 20px;
        }

        .admin-kampus-admin-penyerahan-show-blade-php .actions {
            flex-direction: column;
            align-items: stretch;
        }

        .admin-kampus-admin-penyerahan-show-blade-php .actions .btn {
            width: 100%;
        }
    }

/* FIX MOBILE DETAIL PENYERAHAN ADMIN */
@media (max-width: 600px) {
    .admin-kampus-admin-penyerahan-show-blade-php,
    .admin-kampus-admin-penyerahan-show-blade-php .container {
        width: 100%;
        min-width: 0;
        max-width: 100%;
        box-sizing: border-box;
    }

    .admin-kampus-admin-penyerahan-show-blade-php .container {
        padding: 15px;
    }

    .admin-kampus-admin-penyerahan-show-blade-php h1 {
        font-size: 19px;
        overflow-wrap: anywhere;
    }

    .admin-kampus-admin-penyerahan-show-blade-php h2 {
        font-size: 15px;
        overflow-wrap: anywhere;
    }

    .admin-kampus-admin-penyerahan-show-blade-php p,
    .admin-kampus-admin-penyerahan-show-blade-php .detail {
        min-width: 0;
        overflow-wrap: anywhere;
        word-break: break-word;
    }

    .admin-kampus-admin-penyerahan-show-blade-php .status {
        max-width: 100%;
        white-space: normal;
        overflow-wrap: anywhere;
        text-align: center;
        box-sizing: border-box;
    }

    .admin-kampus-admin-penyerahan-show-blade-php form {
        width: 100%;
        min-width: 0;
        box-sizing: border-box;
    }

    .admin-kampus-admin-penyerahan-show-blade-php input[type="datetime-local"] {
        display: block;
        width: 100%;
        min-height: 42px;
        padding: 10px 12px;
        border: 1px solid #d4cddc;
        border-radius: 6px;
        background: #fff;
        color: #30283a;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 14px;
        box-sizing: border-box;
    }

    .admin-kampus-admin-penyerahan-show-blade-php .checkbox {
        display: grid;
        grid-template-columns: 18px minmax(0, 1fr);
        align-items: center;
        column-gap: 10px;
        width: 100%;
        margin-top: 16px;
    }

    .admin-kampus-admin-penyerahan-show-blade-php .checkbox input {
        all: unset !important;
        appearance: checkbox !important;
        -webkit-appearance: checkbox !important;
        display: block !important;
        box-sizing: border-box !important;
        width: 18px !important;
        height: 18px !important;
        min-width: 18px !important;
        min-height: 18px !important;
        max-width: 18px !important;
        max-height: 18px !important;
        padding: 0 !important;
        margin: 0 !important;
        border: 0 !important;
        box-shadow: none !important;
        outline: none;
        accent-color: #5b3b78;
        cursor: pointer;
    }

    .admin-kampus-admin-penyerahan-show-blade-php .checkbox label {
        display: block;
        margin: 0;
        font-size: 14px;
        font-weight: 500;
        line-height: 1.45;
        cursor: pointer;
    }



    .admin-kampus-admin-penyerahan-show-blade-php textarea {
        width: 100%;
        min-width: 0;
        max-width: 100%;
        box-sizing: border-box;
        font-size: 16px;
    }

    .admin-kampus-admin-penyerahan-show-blade-php .error {
        overflow-wrap: anywhere;
    }

    .admin-kampus-admin-penyerahan-show-blade-php .actions {
        width: 100%;
        min-width: 0;
        flex-direction: column;
        align-items: stretch;
    }

    .admin-kampus-admin-penyerahan-show-blade-php .actions .btn {
        width: 100%;
        max-width: 100%;
        min-width: 0;
        box-sizing: border-box;
        white-space: normal;
        text-align: center;
    }
}

@media (max-width: 380px) {
    .admin-kampus-admin-penyerahan-show-blade-php .container {
        padding: 12px;
    }

    .admin-kampus-admin-penyerahan-show-blade-php h1 {
        font-size: 18px;
    }

    .admin-kampus-admin-penyerahan-show-blade-php h2 {
        margin-top: 20px;
    }
}
</style>
@endsection

@section('content')
<div class="admin-kampus-page admin-kampus-admin-penyerahan-show-blade-php">
    <div class="container">
    {{-- BREADCRUMB --}}


        {{-- Informasi Klaim --}}
        <h2>Informasi Klaim</h2>

        <div class="detail">
            <span class="label">Tanggal Klaim</span>
            {{ $klaim->tanggal_klaim->format('d-m-Y H:i') }}
        </div>

        <div class="detail">
            <span class="label">Status Klaim</span>

            <span class="status {{ match ($klaim->status) {
                'Disetujui' => 'status-approved',
                'Ditolak' => 'status-rejected',
                'Menunggu Verifikasi' => 'status-pending',
                default => 'status-other',
            } }}">
                {{ $klaim->status }}
            </span>
        </div>

        {{-- Informasi Pelapor --}}
        <h2>Informasi Pelapor</h2>

        <div class="detail">
            <span class="label">Nama Pelapor</span>
            {{ $klaim->pelaporKehilangan->nama ?? '-' }}
        </div>

        <div class="detail">
            <span class="label">Email Pelapor</span>
            {{ $klaim->pelaporKehilangan->email ?? '-' }}
        </div>

        {{-- Informasi Barang --}}
        <h2>Informasi Barang</h2>

        <div class="detail">
            <span class="label">Nama Barang</span>
            {{ $klaim->barangDitemukan->nama_publik ?? '-' }}
        </div>

        <div class="detail">
            <span class="label">Kategori</span>
            {{ $klaim->barangDitemukan->kategori ?? '-' }}
        </div>

        <div class="detail">
            <span class="label">Lokasi Ditemukan</span>
            {{ $klaim->barangDitemukan->lokasi_ditemukan ?? '-' }}
        </div>

        {{-- Form Catat Penyerahan --}}
        <h2>Catat Penyerahan</h2>

        <p>
            Setelah barang benar-benar diserahkan kepada Pelapor,
            simpan catatan penyerahan berikut.
        </p>

        <form
            action="{{ route('admin.penyerahan.store', $klaim->id_klaim) }}"
            method="POST"
            onsubmit="return confirm('Pastikan barang sudah benar-benar diserahkan kepada Pelapor. Lanjutkan?')"
        >
            @csrf

            <label for="tanggal_penyerahan">
                Tanggal & Waktu Penyerahan *
            </label>

            <input
                type="datetime-local"
                id="tanggal_penyerahan"
                name="tanggal_penyerahan"
                value="{{ old('tanggal_penyerahan') }}"
                required
            >

            @error('tanggal_penyerahan')
                <div class="error">{{ $message }}</div>
            @enderror

            <div class="checkbox">
                <input
                    type="checkbox"
                    id="konfirmasi_identitas"
                    name="konfirmasi_identitas"
                    value="1"
                    required
                    {{ old('konfirmasi_identitas') ? 'checked' : '' }}
                >

                <label for="konfirmasi_identitas">
                    Identitas penerima telah dicocokkan dengan data pelapor / tanda pengenal
                </label>
            </div>

            @error('konfirmasi_identitas')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="catatan">
                Catatan Penyerahan (opsional)
            </label>

            <textarea
                id="catatan"
                name="catatan"
                rows="4"
                maxlength="2000"
                placeholder="Contoh: Barang diserahkan langsung kepada pemilik dengan menunjukkan identitas."
            >{{ old('catatan') }}</textarea>

            @error('catatan')
                <div class="error">{{ $message }}</div>
            @enderror

            <div class="actions">
                <button type="submit" class="btn btn-primary">
                    Simpan Penyerahan
                </button>

                <a
                    href="{{ route('admin.penyerahan.index') }}"
                    class="btn btn-secondary">
                    Kembali ke Daftar
                </a>
            </div>
        </form>

    </div>
</div>
@endsection
