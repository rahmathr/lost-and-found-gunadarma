@extends('admin.layouts.app')

@section('title', 'Detail dan Validasi Barang')
@section('heading', 'Detail dan Validasi Barang')

@section('pageStyles')
<style>
    .admin-kampus-admin-validasi-barang-show-blade-php {
        font-family: Arial, Helvetica, sans-serif;
        color: #333;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .content {
        padding: 20px;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .grid {
        display: grid;
        grid-template-columns: minmax(0, 1.5fr) minmax(260px, .8fr);
        gap: 20px;
        align-items: start;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .panel {
        background: #fff;
        border: 1px solid #e2d9eb;
        border-radius: 8px;
        margin-bottom: 20px;
        overflow: hidden;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .panel-title {
        background: #f1edf5;
        color: #49365e;
        padding: 13px 16px;
        border-bottom: 1px solid #e2d9eb;
        font-weight: 700;
        font-size: 14px;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .panel-body {
        padding: 18px;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .detail-row {
        display: grid;
        grid-template-columns: 180px minmax(0, 1fr);
        gap: 12px;
        border-bottom: 1px solid #eee;
        padding: 12px 0;
        font-size: 14px;
        line-height: 1.5;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .detail-label {
        font-weight: 700;
        color: #49365e;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .description {
        border: 1px solid #e2d9eb;
        background: #faf9fc;
        border-radius: 6px;
        padding: 14px;
        min-height: 90px;
        margin-top: 8px;
        white-space: pre-line;
        overflow-wrap: anywhere;
        line-height: 1.6;
        font-size: 14px;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .status {
        display: inline-flex;
        align-items: center;
        max-width: 100%;
        padding: 6px 11px;
        border: 1px solid;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.4;
        overflow-wrap: anywhere;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .waiting {
        background: #fff4db;
        border-color: #edcf91;
        color: #80520b;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .checking {
        background: #f1edf5;
        border-color: #cbb9dc;
        color: #62408b;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .ready {
        background: #e8f5e9;
        border-color: #a5d6a7;
        color: #256b35;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .published {
        background: #e8f0fe;
        border-color: #b6c9ed;
        color: #2457a7;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .rejected {
        background: #fdecea;
        border-color: #e8b4af;
        color: #b42318;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .handed {
        background: #e8f5e9;
        border-color: #a5d6a7;
        color: #256b35;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 18px;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .btn,
    .admin-kampus-admin-validasi-barang-show-blade-php button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 40px;
        padding: 9px 15px;
        border: 1px solid transparent;
        border-radius: 7px;
        text-decoration: none;
        cursor: pointer;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 14px;
        font-weight: 600;
        line-height: 1.4;
        transition: background-color .2s ease, border-color .2s ease;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .primary {
        background: #4b2d73;
        border-color: #4b2d73;
        color: #fff;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .primary:hover {
        background: #62408b;
        border-color: #62408b;
        color: #fff;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .danger {
        background: #b42318;
        border-color: #b42318;
        color: #fff;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .danger:hover {
        background: #941f16;
        border-color: #941f16;
        color: #fff;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .secondary {
        background: #f1edf5;
        border-color: #e2d9eb;
        color: #49365e;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .secondary:hover {
        background: #e7dfef;
        border-color: #cbb9dc;
        color: #49365e;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .alert {
        padding: 12px 14px;
        margin-bottom: 15px;
        border: 1px solid transparent;
        border-radius: 7px;
        font-size: 14px;
        line-height: 1.5;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .success {
        background: #e8f5e9;
        border-color: #a5d6a7;
        color: #256b35;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .error {
        background: #fdecea;
        border-color: #e8b4af;
        color: #b42318;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .flow {
        line-height: 1.8;
        text-align: center;
        font-size: 13px;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .flow-step {
        padding: 10px;
        border: 1px solid #e2d9eb;
        background: #faf9fc;
        margin: 6px 0;
        border-radius: 7px;
        color: #49365e;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .flow-current {
        background: #f1edf5;
        border: 1px solid #4b2d73;
        color: #4b2d73;
        font-weight: 700;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .flow-rejected {
        background: #fdecea;
        border-color: #b42318;
        color: #b42318;
        font-weight: 700;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .photo-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 12px;
        margin-top: 10px;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .photo-item {
        border: 1px solid #e2d9eb;
        border-radius: 8px;
        padding: 8px;
        background: #fff;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .photo-item img {
        display: block;
        width: 100%;
        height: 140px;
        object-fit: cover;
        border-radius: 5px;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .photo-main {
        margin-top: 7px;
        font-size: 12px;
        font-weight: 600;
        color: #4b2d73;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .info-list {
        padding-left: 20px;
        margin: 0;
        font-size: 13px;
        line-height: 1.8;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .muted {
        color: #777;
        font-size: 13px;
    }

    @media (max-width: 800px) {
        .admin-kampus-admin-validasi-barang-show-blade-php .grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 520px) {
        .admin-kampus-admin-validasi-barang-show-blade-php .content {
            padding: 12px;
        }

        .admin-kampus-admin-validasi-barang-show-blade-php .panel-body {
            padding: 14px;
        }

        .admin-kampus-admin-validasi-barang-show-blade-php .detail-row {
            grid-template-columns: 1fr;
            gap: 4px;
        }

        .admin-kampus-admin-validasi-barang-show-blade-php .actions {
            flex-direction: column;
        }

        .admin-kampus-admin-validasi-barang-show-blade-php .actions form,
        .admin-kampus-admin-validasi-barang-show-blade-php .actions button {
            width: 100%;
        }
    }

/* FIX MOBILE DETAIL VALIDASI BARANG ADMIN */
@media (max-width: 520px) {
    .admin-kampus-admin-validasi-barang-show-blade-php,
    .admin-kampus-admin-validasi-barang-show-blade-php .content {
        width: 100%;
        min-width: 0;
        max-width: 100%;
        box-sizing: border-box;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .content {
        padding: 12px;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .grid,
    .admin-kampus-admin-validasi-barang-show-blade-php .grid > div {
        width: 100%;
        min-width: 0;
        max-width: 100%;
        grid-template-columns: minmax(0, 1fr);
        box-sizing: border-box;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .panel {
        width: 100%;
        min-width: 0;
        max-width: 100%;
        box-sizing: border-box;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .panel-title {
        padding: 12px;
        overflow-wrap: anywhere;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .panel-body {
        min-width: 0;
        padding: 13px;
        box-sizing: border-box;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .detail-row {
        grid-template-columns: minmax(0, 1fr);
        gap: 5px;
        min-width: 0;
        overflow-wrap: anywhere;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .detail-row > div {
        min-width: 0;
        max-width: 100%;
        overflow-wrap: anywhere;
        word-break: break-word;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .description {
        width: 100%;
        min-width: 0;
        max-width: 100%;
        padding: 11px;
        box-sizing: border-box;
        overflow-wrap: anywhere;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .status {
        max-width: 100%;
        white-space: normal;
        overflow-wrap: anywhere;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .photo-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 8px;
        width: 100%;
        min-width: 0;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .photo-item {
        min-width: 0;
        padding: 6px;
        box-sizing: border-box;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .photo-item img {
        width: 100%;
        max-width: 100%;
        height: 120px;
        object-fit: cover;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .actions {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        width: 100%;
        min-width: 0;
        gap: 9px;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .actions form,
    .admin-kampus-admin-validasi-barang-show-blade-php .actions button,
    .admin-kampus-admin-validasi-barang-show-blade-php .actions .btn,
    .admin-kampus-admin-validasi-barang-show-blade-php .panel-body > form,
    .admin-kampus-admin-validasi-barang-show-blade-php .panel-body > form button {
        width: 100%;
        min-width: 0;
        max-width: 100%;
        box-sizing: border-box;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .btn,
    .admin-kampus-admin-validasi-barang-show-blade-php button {
        min-height: 44px;
        white-space: normal;
        text-align: center;
        overflow-wrap: anywhere;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .alert {
        max-width: 100%;
        overflow-wrap: anywhere;
        box-sizing: border-box;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .flow {
        width: 100%;
        min-width: 0;
        overflow-wrap: anywhere;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .flow-step {
        max-width: 100%;
        box-sizing: border-box;
        overflow-wrap: anywhere;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .info-list {
        padding-left: 19px;
        overflow-wrap: anywhere;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php a {
        overflow-wrap: anywhere;
    }
}

@media (max-width: 380px) {
    .admin-kampus-admin-validasi-barang-show-blade-php .content {
        padding: 10px;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .panel-body {
        padding: 11px;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .photo-grid {
        grid-template-columns: minmax(0, 1fr);
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .photo-item img {
        height: 160px;
    }
}
    /* Layout informasi barang dan galeri foto */
    .admin-kampus-admin-validasi-barang-show-blade-php .item-info-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.25fr) minmax(170px, .75fr);
        align-items: start;
        gap: 16px;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .item-info-main,
    .admin-kampus-admin-validasi-barang-show-blade-php .item-photo-column {
        min-width: 0;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .item-photo-column {
        padding: 12px;
        border: 1px solid #e2d9eb;
        border-radius: 8px;
        background: #faf9fc;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .item-photo-column > div > strong {
        display: block;
        margin-bottom: 10px;
        color: #49365e;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .item-photo-column .photo-grid {
        grid-template-columns: minmax(0, 1fr);
        margin-top: 0;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .item-photo-column .photo-item img {
        height: 180px;
    }

    @media (max-width: 1000px) {
        .admin-kampus-admin-validasi-barang-show-blade-php .item-info-layout {
            grid-template-columns: minmax(0, 1fr);
        }

        .admin-kampus-admin-validasi-barang-show-blade-php .item-photo-column .photo-grid {
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        }
    }

    @media (max-width: 520px) {
        .admin-kampus-admin-validasi-barang-show-blade-php .item-photo-column .photo-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .admin-kampus-admin-validasi-barang-show-blade-php .item-photo-column .photo-item img {
            height: 120px;
        }
    }

    @media (max-width: 380px) {
        .admin-kampus-admin-validasi-barang-show-blade-php .item-photo-column .photo-grid {
            grid-template-columns: minmax(0, 1fr);
        }

        .admin-kampus-admin-validasi-barang-show-blade-php .item-photo-column .photo-item img {
            height: 160px;
        }
    }


    /* Foto Barang: panel paling atas di kolom kanan */
    .admin-kampus-admin-validasi-barang-show-blade-php .item-photo-column {
        width: 100%;
        min-width: 0;
        margin: 0 0 16px;
        box-sizing: border-box;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .item-photo-column > div {
        margin-top: 0 !important;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .item-photo-column .photo-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 12px;
        margin-top: 0;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .item-photo-column .photo-item {
        width: 100%;
        box-sizing: border-box;
    }

    .admin-kampus-admin-validasi-barang-show-blade-php .item-photo-column .photo-item img {
        display: block;
        width: 100%;
        height: 220px;
        max-height: 240px;
        object-fit: contain;
        background: #f4f1f7;
        border-radius: 6px;
    }

    @media (max-width: 600px) {
        .admin-kampus-admin-validasi-barang-show-blade-php .item-photo-column .photo-item img {
            height: 200px;
        }
    }
</style>
@endsection

@section('content')
<div class="admin-kampus-page admin-kampus-admin-validasi-barang-show-blade-php">
    <section class="content">
            {{-- BREADCRUMB --}}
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

        <p>
            <a href="{{ route('admin.validasi-barang.index') }}" class="btn secondary">
                Kembali ke Antrean
            </a>
        </p>

        <div class="grid">
            <div>
                <div class="panel">
                    <div class="panel-title">
                        Informasi Barang
                    </div>

                    <div class="panel-body">

            <div class="detail-row">
                            <div class="detail-label">Nama Barang</div>
                            <div>{{ $barangTemuan->nama_publik }}</div>
                        </div>

                        <div class="detail-row">
                            <div class="detail-label">Kategori</div>
                            <div>{{ $barangTemuan->kategori }}</div>
                        </div>

                        <div class="detail-row">
                            <div class="detail-label">Kampus</div>
                            <div>{{ $barangTemuan->kampus->nama_kampus ?? '-' }}</div>
                        </div>

                        <div class="detail-row">
                            <div class="detail-label">Sumber Penerimaan</div>
                            <div>
                                @if ($barangTemuan->sumber_penerimaan === 'Satpam')
                                    Satpam - {{ $barangTemuan->satpam->nama ?? '-' }}
                                @else
                                    Langsung - {{ $barangTemuan->adminPenerima->nama ?? '-' }}
                                @endif
                            </div>
                        </div>

                        <div class="detail-row">
                            <div class="detail-label">Tanggal Ditemukan</div>
                            <div>
                                {{ $barangTemuan->tanggal_ditemukan ? $barangTemuan->tanggal_ditemukan->format('d-m-Y') : '-' }}
                            </div>
                        </div>

                        <div class="detail-row">
                            <div class="detail-label">Lokasi Ditemukan</div>
                            <div>{{ $barangTemuan->lokasi_ditemukan ?? '-' }}</div>
                        </div>

                        <div style="margin-top: 18px;">
                            <strong>Deskripsi Publik</strong>
                            <div class="description">
                                {{ $barangTemuan->deskripsi_publik ?? 'Tidak ada deskripsi.' }}
                            </div>
                        </div>


<div style="margin-top: 20px;">
                            <strong>Status Barang</strong>
                            <br><br>

                            @php
                                $statusClass = match ($barangTemuan->status) {
                                    'Diterima Satpam',
                                    'Diterima Admin' => 'waiting',

                                    'Dalam Pemeriksaan' => 'checking',

                                    'Siap Dipublikasikan' => 'ready',

                                    'Dipublikasikan' => 'published',

                                    'Dalam Proses Penyerahan',
                                    'Diserahkan' => 'handed',

                                    'Ditolak' => 'rejected',

                                    default => 'waiting',
                                };
                            @endphp

                            <span class="status {{ $statusClass }}">
                                {{ $barangTemuan->status }}
                            </span>
                        </div>

                        <div class="detail-row" style="margin-top: 15px;">
                            <div class="detail-label">Admin Validator</div>
                            <div>
                                {{ $barangTemuan->adminValidator->nama ?? 'Belum divalidasi' }}
                            </div>
                        </div>
</div>
                </div>

                <div class="panel">
                    <div class="panel-title">
                        Tindakan Admin
                    </div>

                    <div class="panel-body">
                        @if (in_array($barangTemuan->status, ['Diterima Satpam', 'Diterima Admin'], true))
                            <p>
                                Barang baru diterima dan menunggu pemeriksaan Admin Kampus.
                            </p>

                            <form
                                action="{{ route('admin.validasi-barang.mulai-pemeriksaan', $barangTemuan->id_barang) }}"
                                method="POST">
                                @csrf

                                <button type="submit" class="primary">
                                    Mulai Pemeriksaan
                                </button>
                            </form>

                        @elseif ($barangTemuan->status === 'Dalam Pemeriksaan')
                            <p>
                                Silakan periksa kesesuaian data barang dengan barang fisik.
                            </p>

                            <div class="actions">
                                <form
                                    action="{{ route('admin.validasi-barang.siap-dipublikasikan', $barangTemuan->id_barang) }}"
                                    method="POST">
                                    @csrf

                                    <button type="submit" class="primary">
                                        Tandai Siap Dipublikasikan
                                    </button>
                                </form>

                                <form
                                    action="{{ route('admin.validasi-barang.tolak', $barangTemuan->id_barang) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menolak barang ini?')">
                                    @csrf

                                    <button type="submit" class="danger">
                                        Tolak Barang
                                    </button>
                                </form>
                            </div>

                        @elseif ($barangTemuan->status === 'Siap Dipublikasikan')
                            <p>
                                Barang sudah diperiksa dan siap ditampilkan kepada Pelapor.
                            </p>

                            <div class="actions">
                                <form
                                    action="{{ route('admin.validasi-barang.publikasikan', $barangTemuan->id_barang) }}"
                                    method="POST"
                                    onsubmit="return confirm('Publikasikan barang ini?')">
                                    @csrf

                                    <button type="submit" class="primary">
                                        Publikasikan Barang
                                    </button>
                                </form>

                                <form
                                    action="{{ route('admin.validasi-barang.tolak', $barangTemuan->id_barang) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menolak barang ini?')">
                                    @csrf

                                    <button type="submit" class="danger">
                                        Tolak Barang
                                    </button>
                                </form>
                            </div>

                        @elseif ($barangTemuan->status === 'Dipublikasikan')
                            <div class="alert success">
                                Barang sudah dipublikasikan dan dapat dilihat oleh Pelapor.
                            </div>

                        @elseif ($barangTemuan->status === 'Ditolak')
                            <div class="alert error">
                                Barang telah ditolak dan tidak akan ditampilkan kepada Pelapor.
                            </div>

                        @elseif (in_array($barangTemuan->status, ['Dalam Proses Penyerahan', 'Diserahkan'], true))
                            <div class="alert success">
                                Barang telah melewati tahap validasi dan sedang atau telah memasuki proses penyerahan.
                            </div>

                        @else
                            <p>
                                Barang sudah melewati tahap validasi.
                                Status saat ini: {{ $barangTemuan->status }}.
                            </p>
                        @endif
                    </div>
                </div>
            </div>

            <div>

<aside class="item-photo-column">
<div style="margin-top: 20px;">
                            <strong>Foto Barang</strong>

                            @if ($barangTemuan->foto->isNotEmpty())
                                <div class="photo-grid">
                                    @foreach ($barangTemuan->foto as $foto)
                                        <div class="photo-item">
                                            <img
                                                src="{{ app(\App\Services\FileStorageService::class)->url($foto->path_foto) }}"
                                                alt="Foto {{ $barangTemuan->nama_publik }}">

                                            @if ($foto->is_utama)
                                                <div class="photo-main">
                                                    Foto Utama
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="muted" style="margin-top: 8px;">
                                    Belum ada foto barang yang diunggah.
                                </p>
                            @endif
                        </div>
        </aside>


                <div class="panel">
                    <div class="panel-title">
                        Informasi Validasi
                    </div>

                    <div class="panel-body">
                        <ul class="info-list">
                            <li>Periksa kelengkapan informasi barang.</li>
                            <li>Pastikan deskripsi publik tidak membocorkan ciri rahasia.</li>
                            <li>Pastikan barang sesuai dengan informasi yang dicatat.</li>
                            <li>Publikasikan hanya setelah pemeriksaan selesai.</li>
                        </ul>
                    </div>
                </div>

<div class="panel">
                    <div class="panel-title">
                        Alur Status Barang
                    </div>

                    <div class="panel-body">
                        <div class="flow">
                            <div class="flow-step {{ in_array($barangTemuan->status, ['Diterima Satpam', 'Diterima Admin'], true) ? 'flow-current' : '' }}">
                                {{ $barangTemuan->sumber_penerimaan === 'Satpam' ? 'Diterima Satpam' : 'Diterima Admin' }}
                            </div>

                            <div>↓</div>

                            <div class="flow-step {{ $barangTemuan->status === 'Dalam Pemeriksaan' ? 'flow-current' : '' }}">
                                Dalam Pemeriksaan
                            </div>

                            <div>↓</div>

                            <div class="flow-step {{ $barangTemuan->status === 'Siap Dipublikasikan' ? 'flow-current' : '' }}">
                                Siap Dipublikasikan
                            </div>

                            <div>↓</div>

                            <div class="flow-step {{ in_array($barangTemuan->status, ['Dipublikasikan', 'Dalam Proses Penyerahan', 'Diserahkan'], true) ? 'flow-current' : '' }}">
                                Dipublikasikan
                            </div>

                            @if ($barangTemuan->status === 'Ditolak')
                                <div class="flow-step flow-rejected" style="margin-top: 12px;">
                                    Barang Ditolak
                                </div>
                            @else
                                <div style="margin-top: 15px; color: #b42318;">
                                    Jika tidak sesuai, Admin dapat menolak barang.
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
