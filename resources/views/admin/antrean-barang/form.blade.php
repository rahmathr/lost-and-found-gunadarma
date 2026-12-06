@extends('admin.layouts.app')

@section('title', 'Catat dan Validasi Barang Temuan')
@section('heading', 'Catat dan Validasi Barang Temuan')

@section('pageStyles')
<style>

    /* Form Catat & Validasi Barang */
    .admin-kampus-admin-antrean-barang-form-blade-php {
        width: 100%;
        min-width: 0;
        color: #30283a;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 14px;
    }

    .admin-kampus-admin-antrean-barang-form-blade-php * {
        box-sizing: border-box;
    }

    /* Area formulir dan pratinjau */
    .admin-kampus-admin-antrean-barang-form-blade-php .content {
        display: grid;
        grid-template-columns: minmax(0, 1.7fr) minmax(260px, 1fr);
        align-items: start;
        gap: 18px;
        width: 100%;
        padding: 20px;
    }

    /* Panel */
    .admin-kampus-admin-antrean-barang-form-blade-php .panel {
        min-width: 0;
        padding: 18px;
        border: 1px solid #eee8f2;
        border-radius: 9px;
        background: #fff;
        box-shadow: 0 2px 8px rgba(35, 22, 49, .05);
    }

    .admin-kampus-admin-antrean-barang-form-blade-php .panel-title {
        margin: -18px -18px 15px;
        padding: 13px 16px;
        border-bottom: 1px solid #e5e1e9;
        border-radius: 9px 9px 0 0;
        background: #f2edf7;
        color: #392451;
        font-size: 14px;
        font-weight: 700;
    }

    /* Field */
    .admin-kampus-admin-antrean-barang-form-blade-php .field {
        margin-bottom: 17px;
    }

    .admin-kampus-admin-antrean-barang-form-blade-php .field label {
        display: block;
        margin-bottom: 7px;
        color: #49365e;
        font-size: 13px;
        font-weight: 600;
    }

    .admin-kampus-admin-antrean-barang-form-blade-php .field input,
    .admin-kampus-admin-antrean-barang-form-blade-php .field select,
    .admin-kampus-admin-antrean-barang-form-blade-php .field textarea {
        display: block;
        width: 100%;
        min-width: 0;
        min-height: 40px;
        padding: 9px 12px;
        border: 1px solid #d9d1e1;
        border-radius: 7px;
        background: #fff;
        color: #30283a;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 14px;
        line-height: 1.5;
    }

    .admin-kampus-admin-antrean-barang-form-blade-php .field textarea {
        min-height: 100px;
        resize: vertical;
    }

    .admin-kampus-admin-antrean-barang-form-blade-php .field input[readonly],
    .admin-kampus-admin-antrean-barang-form-blade-php .field textarea[readonly] {
        background: #f7f5fa;
        color: #62596b;
        cursor: default;
    }

    .admin-kampus-admin-antrean-barang-form-blade-php .field input:focus,
    .admin-kampus-admin-antrean-barang-form-blade-php .field select:focus,
    .admin-kampus-admin-antrean-barang-form-blade-php .field textarea:focus {
        border-color: #62408b;
        outline: 3px solid rgba(98, 64, 139, .12);
    }

    /* Kolom kanan */
    .admin-kampus-admin-antrean-barang-form-blade-php .right-column {
        display: flex;
        min-width: 0;
        flex-direction: column;
        gap: 18px;
    }

    /* Checklist */
    .admin-kampus-admin-antrean-barang-form-blade-php .check {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        margin-bottom: 14px;
        color: #49365e;
        font-size: 13px;
        line-height: 1.5;
        cursor: pointer;
    }

    .admin-kampus-admin-antrean-barang-form-blade-php .check input {
        width: 16px;
        height: 16px;
        margin: 2px 0 0;
        accent-color: #4b2d73;
        flex-shrink: 0;
    }

    /* Pratinjau */
    .admin-kampus-admin-antrean-barang-form-blade-php .preview {
        padding: 13px;
        border: 1px solid #e5e1e9;
        border-radius: 8px;
        background: #faf8fc;
    }

    .admin-kampus-admin-antrean-barang-form-blade-php .photo {
        display: flex;
        height: 130px;
        align-items: center;
        justify-content: center;
        margin-bottom: 12px;
        border: 1px dashed #c9bdd6;
        border-radius: 7px;
        background: #f1edf5;
        color: #716879;
        font-size: 13px;
    }

    .admin-kampus-admin-antrean-barang-form-blade-php .preview strong {
        display: block;
        color: #392451;
        font-size: 15px;
        line-height: 1.5;
    }

    .admin-kampus-admin-antrean-barang-form-blade-php .preview small {
        display: block;
        margin-top: 8px;
        color: #62596b;
        font-size: 12px;
        line-height: 1.5;
    }

    /* Informasi dan petunjuk */
    .admin-kampus-admin-antrean-barang-form-blade-php .help {
        padding: 12px;
        margin-bottom: 15px;
        border: 1px solid #e2d9eb;
        border-radius: 7px;
        background: #f7f3fa;
        color: #49365e;
        font-size: 13px;
        line-height: 1.6;
    }

    /* Alur status */
    .admin-kampus-admin-antrean-barang-form-blade-php .flow {
        padding: 10px;
        border-radius: 7px;
        background: #faf8fc;
        color: #49365e;
        text-align: center;
        font-size: 12px;
        line-height: 2;
    }

    /* Tombol */
    .admin-kampus-admin-antrean-barang-form-blade-php .actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 9px;
        margin-top: 20px;
    }

    .admin-kampus-admin-antrean-barang-form-blade-php button,
    .admin-kampus-admin-antrean-barang-form-blade-php .button {
        display: inline-flex;
        min-height: 40px;
        align-items: center;
        justify-content: center;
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
        transition: background-color .18s ease,
                    border-color .18s ease,
                    color .18s ease;
    }

    .admin-kampus-admin-antrean-barang-form-blade-php button:hover,
    .admin-kampus-admin-antrean-barang-form-blade-php .button:hover {
        background: #e8e0ef;
        border-color: #d5c8e1;
        color: #392451;
    }

    .admin-kampus-admin-antrean-barang-form-blade-php button.primary,
    .admin-kampus-admin-antrean-barang-form-blade-php .primary {
        background: #4b2d73;
        border-color: #4b2d73;
        color: #fff;
    }

    .admin-kampus-admin-antrean-barang-form-blade-php button.primary:hover,
    .admin-kampus-admin-antrean-barang-form-blade-php .primary:hover {
        background: #62408b;
        border-color: #62408b;
        color: #fff;
    }

    .admin-kampus-admin-antrean-barang-form-blade-php button.danger,
    .admin-kampus-admin-antrean-barang-form-blade-php .danger {
        background: #b42318;
        border-color: #b42318;
        color: #fff;
    }

    .admin-kampus-admin-antrean-barang-form-blade-php button.danger:hover,
    .admin-kampus-admin-antrean-barang-form-blade-php .danger:hover {
        background: #941f16;
        border-color: #941f16;
        color: #fff;
    }

    .admin-kampus-admin-antrean-barang-form-blade-php button:focus-visible,
    .admin-kampus-admin-antrean-barang-form-blade-php .button:focus-visible {
        outline: 3px solid rgba(98, 64, 139, .25);
        outline-offset: 2px;
    }

    /* Status */
    .admin-kampus-admin-antrean-barang-form-blade-php .status {
        display: inline-flex;
        align-items: center;
        padding: 5px 9px;
        border: 1px solid transparent;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.4;
    }

    .admin-kampus-admin-antrean-barang-form-blade-php .status-approved {
        background: #e5f3df;
        border-color: #70ad47;
        color: #386525;
    }

    .admin-kampus-admin-antrean-barang-form-blade-php .status-rejected {
        background: #fde8e8;
        border-color: #cc6666;
        color: #922d2d;
    }

    .admin-kampus-admin-antrean-barang-form-blade-php .status-pending {
        background: #fff4d6;
        border-color: #e5b83b;
        color: #805b00;
    }

    .admin-kampus-admin-antrean-barang-form-blade-php .status-other {
        background: #f0e5f7;
        border-color: #a477c1;
        color: #60377b;
    }

    /* Peringatan validasi */
    .admin-kampus-admin-antrean-barang-form-blade-php .alert {
        margin: 20px 20px 0;
        padding: 12px 15px;
        border: 1px solid #efb4b4;
        border-radius: 7px;
        background: #fde8e8;
        color: #922d2d;
        font-size: 13px;
        line-height: 1.6;
    }

    /* Responsif */
    @media (max-width: 950px) {
        .admin-kampus-admin-antrean-barang-form-blade-php .content {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 600px) {
        .admin-kampus-admin-antrean-barang-form-blade-php .content {
            padding: 12px;
        }

        .admin-kampus-admin-antrean-barang-form-blade-php .panel {
            padding: 14px;
        }

        .admin-kampus-admin-antrean-barang-form-blade-php .panel-title {
            margin: -14px -14px 14px;
        }

        .admin-kampus-admin-antrean-barang-form-blade-php .actions {
            align-items: stretch;
        }

        .admin-kampus-admin-antrean-barang-form-blade-php .actions button,
        .admin-kampus-admin-antrean-barang-form-blade-php .actions .button {
            flex: 1 1 auto;
        }
    }


    /* FIX MOBILE FORM ANTREAN BARANG ADMIN */
    @media (max-width: 600px) {
        .admin-kampus-admin-antrean-barang-form-blade-php,
        .admin-kampus-admin-antrean-barang-form-blade-php .main,
        .admin-kampus-admin-antrean-barang-form-blade-php .content,
        .admin-kampus-admin-antrean-barang-form-blade-php .panel,
        .admin-kampus-admin-antrean-barang-form-blade-php .right-column {
            width: 100% !important;
            max-width: 100% !important;
            min-width: 0 !important;
            box-sizing: border-box !important;
        }

        .admin-kampus-admin-antrean-barang-form-blade-php .content {
            display: grid !important;
            grid-template-columns: minmax(0, 1fr) !important;
            gap: 12px !important;
            padding: 10px !important;
        }

        .admin-kampus-admin-antrean-barang-form-blade-php .panel {
            padding: 13px !important;
        }

        .admin-kampus-admin-antrean-barang-form-blade-php .panel-title {
            margin: -13px -13px 13px !important;
            padding: 12px !important;
            overflow-wrap: anywhere;
        }

        .admin-kampus-admin-antrean-barang-form-blade-php .field {
            min-width: 0 !important;
            margin-bottom: 14px !important;
        }

        .admin-kampus-admin-antrean-barang-form-blade-php .field input,
        .admin-kampus-admin-antrean-barang-form-blade-php .field select,
        .admin-kampus-admin-antrean-barang-form-blade-php .field textarea {
            width: 100% !important;
            max-width: 100% !important;
            min-width: 0 !important;
            box-sizing: border-box !important;
            font-size: 16px !important;
        }

        .admin-kampus-admin-antrean-barang-form-blade-php .check {
            align-items: flex-start !important;
            min-width: 0 !important;
            overflow-wrap: anywhere;
        }

        .admin-kampus-admin-antrean-barang-form-blade-php .check input {
            flex: 0 0 16px !important;
        }

        .admin-kampus-admin-antrean-barang-form-blade-php .help,
        .admin-kampus-admin-antrean-barang-form-blade-php .preview,
        .admin-kampus-admin-antrean-barang-form-blade-php .flow,
        .admin-kampus-admin-antrean-barang-form-blade-php .alert {
            max-width: 100% !important;
            min-width: 0 !important;
            overflow-wrap: anywhere;
            box-sizing: border-box !important;
        }

        .admin-kampus-admin-antrean-barang-form-blade-php .actions {
            display: flex !important;
            flex-direction: column !important;
            align-items: stretch !important;
            width: 100% !important;
        }

        .admin-kampus-admin-antrean-barang-form-blade-php .actions button,
        .admin-kampus-admin-antrean-barang-form-blade-php .actions .button,
        .admin-kampus-admin-antrean-barang-form-blade-php form > button {
            width: 100% !important;
            max-width: 100% !important;
            min-height: 42px !important;
            box-sizing: border-box !important;
        }

        .admin-kampus-admin-antrean-barang-form-blade-php .topbar {
            display: flex !important;
            flex-wrap: wrap !important;
            align-items: flex-start !important;
            gap: 6px 10px !important;
            min-width: 0 !important;
            height: auto !important;
            padding: 12px !important;
        }

        .admin-kampus-admin-antrean-barang-form-blade-php .topbar span,
        .admin-kampus-admin-antrean-barang-form-blade-php .user-info {
            min-width: 0 !important;
            max-width: 100% !important;
            overflow-wrap: anywhere;
        }

        .admin-kampus-admin-antrean-barang-form-blade-php .alert {
            margin: 12px 10px 0 !important;
        }
    }

    @media (max-width: 380px) {
        .admin-kampus-admin-antrean-barang-form-blade-php .content {
            padding: 8px !important;
        }

        .admin-kampus-admin-antrean-barang-form-blade-php .panel {
            padding: 11px !important;
        }

        .admin-kampus-admin-antrean-barang-form-blade-php .panel-title {
            margin: -11px -11px 11px !important;
        }
    }
</style>
@endsection

@section('content')
<div class="admin-kampus-page admin-kampus-admin-antrean-barang-form-blade-php">
<div class="main">

    <div class="topbar">
        <span>
            {{ $barangTemuan ? 'Catat dan Validasi Barang Temuan' : 'Catat Barang Temuan' }}
        </span>

        <span class="user-info">
            Admin Kampus –
            {{ $admin->kampus->nama_kampus ?? 'Kampus' }}
            | {{ $admin->nama }}
        </span>
    </div>

    @if ($errors->any())
        <div class="alert">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- BREADCRUMB --}}
    <div class="content">

        <div class="panel">

            @if ($barangTemuan)

                <div class="help">
                    Barang ini dicatat oleh Satpam. Periksa kelengkapan data,
                    kesesuaian fisik, dan keamanan deskripsi publik sebelum validasi.
                </div>

                <div class="field">
                    <label>Sumber Penerimaan</label>
                    <input
                        type="text"
                        value="Satpam - {{ $barangTemuan->satpam->nama ?? '-' }}"
                        readonly>
                </div>

                <div class="field">
                    <label>Nama Publik Barang</label>
                    <input value="{{ $barangTemuan->nama_publik }}" readonly>
                </div>

                <div class="field">
                    <label>Kategori</label>
                    <input value="{{ $barangTemuan->kategori }}" readonly>
                </div>

                <div class="field">
                    <label>Deskripsi Publik</label>
                    <textarea readonly>{{ $barangTemuan->deskripsi_publik }}</textarea>
                </div>

                <div class="field">
                    <label>Tanggal Ditemukan</label>
                    <input
                        value="{{ $barangTemuan->tanggal_ditemukan->format('d/m/Y') }}"
                        readonly>
                </div>

                <div class="field">
                    <label>Lokasi Ditemukan</label>
                    <input value="{{ $barangTemuan->lokasi_ditemukan }}" readonly>
                </div>

                <div class="field">
                    <label>Status Barang</label>
                    <input value="{{ $barangTemuan->status }}" readonly>
                </div>

                @if ($barangTemuan->status === 'Diterima Satpam')

                    <form
                        action="{{ route('admin.antrean-barang.validasi', $barangTemuan->id_barang) }}"
                        method="POST">

                        @csrf

                        <div class="actions">
                            <button type="submit" class="primary">
                                Tandai Siap Dipublikasikan
                            </button>
                        </div>

                        <div style="margin-top:18px;">
                            <label class="check">
                                <input type="checkbox" name="check_data" value="1" required>
                                Data barang lengkap
                            </label>

                            <label class="check">
                                <input type="checkbox" name="check_fisik" value="1" required>
                                Sesuai dengan barang fisik
                            </label>

                            <label class="check">
                                <input type="checkbox" name="check_privasi" value="1" required>
                                Deskripsi publik tidak membocorkan ciri khusus
                            </label>
                        </div>

                    </form>

                    <form
                        action="{{ route('admin.antrean-barang.tolak', $barangTemuan->id_barang) }}"
                        method="POST"
                        onsubmit="return confirm('Yakin ingin menolak barang ini?')"
                        style="margin-top:10px;">

                        @csrf

                        <button type="submit" class="danger">
                            Tolak Barang
                        </button>

                    </form>

                @else

                    <div class="help">
                        Barang sudah diproses. Status saat ini:
                        <span class="status {{ match ($barangTemuan->status) {
                            'Ditolak' => 'status-rejected',
                            'Dipublikasikan', 'Diserahkan' => 'status-approved',
                            'Dalam Proses Penyerahan' => 'status-other',
                            'Diterima Satpam', 'Diterima Admin' => 'status-pending',
                            default => 'status-other',
                        } }}">{{ $barangTemuan->status }}</span>
                    </div>

                @endif

            @else

                <form
                    action="{{ route('admin.antrean-barang.store') }}"
                    method="POST">

                    @csrf

                    <div class="field">
                        <label>Sumber Penerimaan (otomatis)</label>
                        <input
                            type="text"
                            value="Langsung - {{ $admin->nama }}"
                            readonly>
                    </div>

                    <div class="field">
                        <label for="nama_publik">Nama Publik Barang *</label>
                        <input
                            type="text"
                            id="nama_publik"
                            name="nama_publik"
                            maxlength="150"
                            value="{{ old('nama_publik') }}"
                            placeholder="Mis. Flashdisk 32GB"
                            required>
                    </div>

                    <div class="field">
                        <label for="kategori">Kategori *</label>
                        <input
                            type="text"
                            id="kategori"
                            name="kategori"
                            maxlength="80"
                            value="{{ old('kategori') }}"
                            placeholder="Mis. Elektronik"
                            required>
                    </div>

                    <div class="field">
                        <label for="deskripsi_publik">Deskripsi Publik *</label>
                        <textarea
                            id="deskripsi_publik"
                            name="deskripsi_publik"
                            required
                            placeholder="Deskripsi umum tanpa membocorkan ciri khusus">{{ old('deskripsi_publik') }}</textarea>
                    </div>

                    <div class="field">
                        <label for="tanggal_ditemukan">Tanggal Ditemukan *</label>
                        <input
                            type="date"
                            id="tanggal_ditemukan"
                            name="tanggal_ditemukan"
                            value="{{ old('tanggal_ditemukan') }}"
                            required>
                    </div>

                    <div class="field">
                        <label for="lokasi_ditemukan">Lokasi Ditemukan *</label>
                        <input
                            type="text"
                            id="lokasi_ditemukan"
                            name="lokasi_ditemukan"
                            maxlength="180"
                            value="{{ old('lokasi_ditemukan') }}"
                            placeholder="Mis. Kantin"
                            required>
                    </div>

                    <div class="help">
                        Status barang yang diterima langsung oleh Admin akan
                        menjadi <strong>Dipublikasikan</strong> setelah disimpan.
                    </div>

                    <div class="actions">
                        <button type="submit" class="primary">
                            Simpan Barang
                        </button>

                        <a
                            href="{{ route('admin.antrean-barang.index') }}"
                            class="button">
                            Batal
                        </a>
                    </div>

                </form>

            @endif

        </div>

        <div class="right-column">

            @if ($barangTemuan && $barangTemuan->status === 'Diterima Satpam')

                <div class="panel">
                    <div class="panel-title">Checklist Validasi</div>

                    <p style="font-size:12px;">
                        Centang seluruh checklist di formulir setelah memastikan
                        kondisi barang dan informasi yang dicatat sudah benar.
                    </p>
                </div>

            @endif

            <div class="panel">

                <div class="panel-title">Pratinjau Tampilan Publik</div>

                <div class="preview">

                    <div class="photo">Foto Barang</div>

                    <strong>
                        {{ $barangTemuan->nama_publik ?? 'Nama Barang' }}
                    </strong>

                    <small>
                        {{ $barangTemuan->kategori ?? 'Kategori' }}
                        -
                        {{ $admin->kampus->nama_kampus ?? 'Kampus' }}
                    </small>

                    <small>
                        Ditemukan:
                        {{ $barangTemuan
                            ? $barangTemuan->tanggal_ditemukan->format('d M Y')
                            : 'Tanggal belum diisi' }}
                    </small>

                    <small>
                        Lokasi:
                        {{ $barangTemuan->lokasi_ditemukan ?? 'Lokasi belum diisi' }}
                    </small>

                    <p>
                        <span class="status approved">
                            {{ $barangTemuan->status ?? 'Siap Dipublikasikan' }}
                        </span>
                    </p>

                </div>

            </div>

            <div class="panel">

                <div class="panel-title">Alur Status Barang</div>

                <div class="flow">
                    Diterima Satpam / Diterima Admin
                    <br>↓<br>
                    Dalam Pemeriksaan
                    <br>↓<br>
                    Siap Dipublikasikan
                    <br>↓<br>
                    Dipublikasikan → Diserahkan
                </div>

                <p style="font-size:11px;color:#777;">
                    Alur di atas merupakan gambaran proses. Status yang disimpan
                    aplikasi mengikuti nilai status database.
                </p>

            </div>

        </div>

    </div>
</div>

</div>
@endsection
