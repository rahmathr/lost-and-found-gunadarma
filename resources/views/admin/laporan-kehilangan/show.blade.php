@extends('admin.layouts.app')

@section('title', 'Proses Laporan Kehilangan')
@section('heading', 'Proses Laporan Kehilangan')

@section('pageStyles')
<style>
    .admin-kampus-admin-laporan-kehilangan-show-blade-php {
        font-family: Arial, Helvetica, sans-serif;
        color: #333;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .content {
        padding: 20px;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .panel {
        margin-top: 18px;
        background: #fff;
        border: 1px solid #e2d9eb;
        border-radius: 8px;
        overflow: hidden;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .panel-title {
        padding: 13px 16px;
        background: #f1edf5;
        border-bottom: 1px solid #e2d9eb;
        color: #49365e;
        font-size: 14px;
        font-weight: 700;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .panel-body {
        padding: 20px;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .grid {
        display: grid;
        grid-template-columns: minmax(0, 1.15fr) minmax(280px, 0.85fr);
        gap: 24px;
        align-items: start;
    }

    /* Informasi di kiri atas */
    .admin-kampus-admin-laporan-kehilangan-show-blade-php .grid > .info:first-child {
        grid-column: 1;
        grid-row: 1;
    }

    /* Galeri foto saja di kanan */
    .admin-kampus-admin-laporan-kehilangan-show-blade-php .grid > .info:nth-child(2) {
        grid-column: 2;
        grid-row: 1 / span 2;
        min-width: 0;
    }

    /* Form status di bawah informasi */
    .admin-kampus-admin-laporan-kehilangan-show-blade-php .grid > div:nth-child(3) {
        grid-column: 1;
        grid-row: 2;
        min-width: 0;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .grid > div:nth-child(3) form {
        padding: 16px;
        background: #faf9fc;
        border: 1px solid #e2d9eb;
        border-radius: 8px;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .grid > div:nth-child(3) form > strong {
        display: block;
        margin-bottom: 12px;
        color: #49365e;
    }

    /* Galeri lebih besar dan gambar tidak terpotong */
    .admin-kampus-admin-laporan-kehilangan-show-blade-php .photo-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 14px;
        width: 100%;
        max-width: 100%;
        margin-top: 12px;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .photo-link {
        width: 100%;
        max-width: 360px;
        height: auto;
        aspect-ratio: 4 / 3;
        box-sizing: border-box;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .photo-link img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .info {
        font-size: 14px;
        line-height: 1.8;
        overflow-wrap: anywhere;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .info p {
        margin-top: 12px;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php label {
        display: block;
        margin: 14px 0 7px;
        color: #49365e;
        font-size: 13px;
        font-weight: 600;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php select,
    .admin-kampus-admin-laporan-kehilangan-show-blade-php textarea {
        display: block;
        width: 100%;
        min-height: 42px;
        padding: 10px 12px;
        border: 1px solid #d8d0df;
        border-radius: 7px;
        background: #fff;
        color: #333;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 14px;
        box-sizing: border-box;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php select:focus,
    .admin-kampus-admin-laporan-kehilangan-show-blade-php textarea:focus {
        outline: none;
        border-color: #4b2d73;
        box-shadow: 0 0 0 3px rgba(75, 45, 115, .12);
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php textarea {
        min-height: 120px;
        resize: vertical;
        line-height: 1.5;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .btn,
    .admin-kampus-admin-laporan-kehilangan-show-blade-php button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 40px;
        padding: 9px 15px;
        border: 1px solid transparent;
        border-radius: 7px;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 14px;
        font-weight: 600;
        line-height: 1.4;
        text-decoration: none;
        cursor: pointer;
        box-sizing: border-box;
        transition: background-color .2s ease, border-color .2s ease;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .btn-secondary {
        background: #f1edf5;
        border-color: #e2d9eb;
        color: #49365e;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .btn-secondary:hover {
        background: #e7dfef;
        border-color: #cbb9dc;
        color: #49365e;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .primary {
        width: 100%;
        background: #4b2d73;
        border-color: #4b2d73;
        color: #fff;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .primary:hover {
        background: #62408b;
        border-color: #62408b;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .alert {
        padding: 12px 14px;
        margin-bottom: 15px;
        border: 1px solid transparent;
        border-radius: 7px;
        font-size: 14px;
        line-height: 1.5;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .success {
        background: #e8f5e9;
        border-color: #a5d6a7;
        color: #256b35;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .error {
        background: #fdecea;
        border-color: #e8b4af;
        color: #b42318;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .error ul {
        margin: 0;
        padding-left: 20px;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .status {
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

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .status-pending {
        background: #fff4db;
        border-color: #edcf91;
        color: #80520b;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .status-other {
        background: #f1edf5;
        border-color: #cbb9dc;
        color: #62408b;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .status-approved {
        background: #e8f5e9;
        border-color: #a5d6a7;
        color: #256b35;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .status-rejected {
        background: #fdecea;
        border-color: #e8b4af;
        color: #b42318;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .photo-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 12px;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .photo-link {
        display: block;
        width: 120px;
        height: 120px;
        overflow: hidden;
        border: 1px solid #e2d9eb;
        border-radius: 7px;
        background: #faf9fc;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .photo-link img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .2s ease;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .photo-link:hover img {
        transform: scale(1.05);
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .photo-empty {
        color: #777;
        font-size: 13px;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .actions {
        display: flex;
        gap: 10px;
        margin-top: 20px;
    }

    @media (max-width: 750px) {
        .admin-kampus-admin-laporan-kehilangan-show-blade-php .grid {
            grid-template-columns: minmax(0, 1fr);
            gap: 22px;
        }

        .admin-kampus-admin-laporan-kehilangan-show-blade-php .grid > .info:first-child,
        .admin-kampus-admin-laporan-kehilangan-show-blade-php .grid > .info:nth-child(2),
        .admin-kampus-admin-laporan-kehilangan-show-blade-php .grid > div:nth-child(3) {
            grid-column: auto;
            grid-row: auto;
        }

        .admin-kampus-admin-laporan-kehilangan-show-blade-php .photo-link {
            max-width: 100%;
        }
    }

    @media (max-width: 520px) {
        .admin-kampus-admin-laporan-kehilangan-show-blade-php .content {
            padding: 12px;
        }

        .admin-kampus-admin-laporan-kehilangan-show-blade-php .panel-body {
            padding: 14px;
        }

        .admin-kampus-admin-laporan-kehilangan-show-blade-php .actions {
            flex-direction: column;
        }

        .admin-kampus-admin-laporan-kehilangan-show-blade-php .actions button {
            width: 100%;
        }

        .admin-kampus-admin-laporan-kehilangan-show-blade-php .photo-link {
            width: 100px;
            height: 100px;
        }
    }

/* FIX MOBILE DETAIL LAPORAN KEHILANGAN ADMIN */
@media (max-width: 520px) {
    .admin-kampus-admin-laporan-kehilangan-show-blade-php {
        width: 100%;
        min-width: 0;
        max-width: 100%;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .content {
        width: 100%;
        min-width: 0;
        max-width: 100%;
        padding: 12px;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .panel,
    .admin-kampus-admin-laporan-kehilangan-show-blade-php .panel-body,
    .admin-kampus-admin-laporan-kehilangan-show-blade-php .grid,
    .admin-kampus-admin-laporan-kehilangan-show-blade-php .info {
        width: 100%;
        min-width: 0;
        max-width: 100%;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .panel-body {
        padding: 14px;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .info,
    .admin-kampus-admin-laporan-kehilangan-show-blade-php .info p {
        overflow-wrap: anywhere;
        word-break: normal;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php select,
    .admin-kampus-admin-laporan-kehilangan-show-blade-php textarea {
        width: 100%;
        min-width: 0;
        max-width: 100%;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .photo-grid {
        width: 100%;
        min-width: 0;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .photo-link {
        flex: 0 0 100px;
        max-width: 100%;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php > .content > .btn {
        max-width: 100%;
        white-space: normal;
        overflow-wrap: anywhere;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .actions {
        width: 100%;
        min-width: 0;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .actions button {
        width: 100%;
        min-width: 0;
        max-width: 100%;
    }
}

@media (max-width: 380px) {
    .admin-kampus-admin-laporan-kehilangan-show-blade-php .content {
        padding: 10px;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .panel-body {
        padding: 12px;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .photo-link {
        flex-basis: 90px;
        width: 90px;
        height: 90px;
    }
}

/* FIX UKURAN GALERI DETAIL LAPORAN ADMIN */
.admin-kampus-admin-laporan-kehilangan-show-blade-php .photo-grid {
    display: grid !important;
    grid-template-columns: minmax(0, 1fr) !important;
    gap: 16px !important;
    width: 100% !important;
}

.admin-kampus-admin-laporan-kehilangan-show-blade-php .photo-link {
    display: block !important;
    width: 100% !important;
    max-width: 420px !important;
    height: auto !important;
    aspect-ratio: 4 / 3;
    flex: none !important;
    box-sizing: border-box !important;
    overflow: hidden !important;
}

.admin-kampus-admin-laporan-kehilangan-show-blade-php .photo-link img {
    display: block !important;
    width: 100% !important;
    height: 100% !important;
    object-fit: contain !important;
    transform: none !important;
}

@media (max-width: 750px) {
    .admin-kampus-admin-laporan-kehilangan-show-blade-php .photo-link {
        width: 100% !important;
        max-width: 100% !important;
    }
}

/* REDESIGN DETAIL LAPORAN ADMIN V1 */
.admin-kampus-admin-laporan-kehilangan-show-blade-php .panel-body {
    padding: 22px;
}

.admin-kampus-admin-laporan-kehilangan-show-blade-php .grid {
    grid-template-columns: minmax(0, 1.2fr) minmax(260px, .8fr);
    gap: 22px;
    align-items: start;
}

.admin-kampus-admin-laporan-kehilangan-show-blade-php .report-info-card,
.admin-kampus-admin-laporan-kehilangan-show-blade-php .grid > .info:nth-child(2) {
    min-width: 0;
    padding: 18px;
    background: #fff;
    border: 1px solid #e8e0ef;
    border-radius: 10px;
    box-sizing: border-box;
}

.admin-kampus-admin-laporan-kehilangan-show-blade-php .report-section-title,
.admin-kampus-admin-laporan-kehilangan-show-blade-php .grid > .info:nth-child(2) > strong {
    display: block;
    margin: 0 0 16px;
    padding-bottom: 12px;
    border-bottom: 1px solid #eee8f3;
    color: #49365e;
    font-size: 15px;
    font-weight: 700;
}

.admin-kampus-admin-laporan-kehilangan-show-blade-php .report-info-list {
    display: flex;
    flex-direction: column;
    gap: 0;
}

.admin-kampus-admin-laporan-kehilangan-show-blade-php .report-info-item {
    display: grid;
    grid-template-columns: 125px minmax(0, 1fr);
    gap: 12px;
    padding: 11px 0;
    border-bottom: 1px solid #f0edf3;
    font-size: 13px;
    line-height: 1.6;
}

.admin-kampus-admin-laporan-kehilangan-show-blade-php .report-info-item:last-child {
    border-bottom: 0;
}

.admin-kampus-admin-laporan-kehilangan-show-blade-php .report-info-label {
    color: #777080;
    font-weight: 600;
}

.admin-kampus-admin-laporan-kehilangan-show-blade-php .report-info-value {
    min-width: 0;
    color: #332d39;
    overflow-wrap: anywhere;
}

.admin-kampus-admin-laporan-kehilangan-show-blade-php .report-description {
    display: block;
    padding: 13px 0;
}

.admin-kampus-admin-laporan-kehilangan-show-blade-php .report-description .report-info-label {
    display: block;
    margin-bottom: 6px;
}

.admin-kampus-admin-laporan-kehilangan-show-blade-php .report-description .report-info-value {
    padding: 11px 12px;
    background: #faf9fc;
    border: 1px solid #eee8f3;
    border-radius: 7px;
    line-height: 1.7;
}

.admin-kampus-admin-laporan-kehilangan-show-blade-php .photo-grid {
    display: grid !important;
    grid-template-columns: minmax(0, 1fr) !important;
    gap: 12px !important;
    width: 100% !important;
    margin-top: 0 !important;
}

.admin-kampus-admin-laporan-kehilangan-show-blade-php .photo-link {
    display: block !important;
    width: 100% !important;
    max-width: none !important;
    height: auto !important;
    aspect-ratio: 4 / 3;
    flex: none !important;
    overflow: hidden !important;
    border: 1px solid #e8e0ef;
    border-radius: 8px;
    background: #faf9fc;
    box-sizing: border-box;
}

.admin-kampus-admin-laporan-kehilangan-show-blade-php .photo-link img {
    display: block !important;
    width: 100% !important;
    height: 100% !important;
    object-fit: contain !important;
    transform: none !important;
}

.admin-kampus-admin-laporan-kehilangan-show-blade-php .grid > div:nth-child(3) form {
    padding: 18px;
    background: #faf9fc;
    border: 1px solid #e8e0ef;
    border-radius: 10px;
}

.admin-kampus-admin-laporan-kehilangan-show-blade-php .grid > div:nth-child(3) form > strong {
    margin-bottom: 15px;
    font-size: 15px;
}

.admin-kampus-admin-laporan-kehilangan-show-blade-php .grid > div:nth-child(3) label {
    margin-top: 13px;
}

.admin-kampus-admin-laporan-kehilangan-show-blade-php .grid > div:nth-child(3) textarea {
    min-height: 105px;
}

.admin-kampus-admin-laporan-kehilangan-show-blade-php .actions {
    margin-top: 15px;
}

@media (max-width: 750px) {
    .admin-kampus-admin-laporan-kehilangan-show-blade-php .grid {
        grid-template-columns: minmax(0, 1fr);
        gap: 18px;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .report-info-item {
        grid-template-columns: 110px minmax(0, 1fr);
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .photo-grid {
        grid-template-columns: minmax(0, 1fr) !important;
    }
}

@media (max-width: 420px) {
    .admin-kampus-admin-laporan-kehilangan-show-blade-php .panel-body {
        padding: 13px;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .report-info-card,
    .admin-kampus-admin-laporan-kehilangan-show-blade-php .grid > .info:nth-child(2),
    .admin-kampus-admin-laporan-kehilangan-show-blade-php .grid > div:nth-child(3) form {
        padding: 13px;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .report-info-item {
        grid-template-columns: 1fr;
        gap: 3px;
    }
}

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .conversation-panel {
        margin-top: 22px;
        border: 1px solid #e2d9eb;
        border-radius: 8px;
        overflow: hidden;
        background: #fff;
    }
    .admin-kampus-admin-laporan-kehilangan-show-blade-php .conversation-body {
        padding: 18px;
    }
    .admin-kampus-admin-laporan-kehilangan-show-blade-php .message-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-bottom: 18px;
    }
    .admin-kampus-admin-laporan-kehilangan-show-blade-php .message-item {
        max-width: 82%;
        padding: 12px 14px;
        border-radius: 12px;
        background: #f3f0f7;
        overflow-wrap: anywhere;
    }
    .admin-kampus-admin-laporan-kehilangan-show-blade-php .message-item.is-pelapor {
        align-self: flex-start;
    }
    .admin-kampus-admin-laporan-kehilangan-show-blade-php .message-item.is-admin {
        align-self: flex-end;
        background: #eee7f7;
    }
    .admin-kampus-admin-laporan-kehilangan-show-blade-php .message-meta {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 6px;
        color: #62566f;
        font-size: 12px;
        font-weight: 700;
    }
    .admin-kampus-admin-laporan-kehilangan-show-blade-php .message-text {
        white-space: pre-wrap;
        line-height: 1.6;
    }
    .admin-kampus-admin-laporan-kehilangan-show-blade-php .conversation-form textarea {
        width: 100%;
        min-height: 90px;
        box-sizing: border-box;
    }
    @media (max-width: 700px) {
        .admin-kampus-admin-laporan-kehilangan-show-blade-php .message-item {
            max-width: 95%;
        }
    }

</style>
@endsection

@section('content')
<div class="admin-kampus-page admin-kampus-admin-laporan-kehilangan-show-blade-php">
    <section class="content">
    {{-- BREADCRUMB --}}
    @if(session('success'))
            <div class="alert success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert error">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <a href="{{ route('admin.laporan-kehilangan.index') }}" class="btn btn-secondary">
            Kembali ke Daftar
        </a>

        <div class="panel">
            <div class="panel-title">
                Detail Laporan Kehilangan
            </div>

            <div class="panel-body">
                <div class="grid">

                    <div class="info report-info-card">
    <strong class="report-section-title">Informasi Laporan</strong>

    <div class="report-info-list">
        <div class="report-info-item">
            <span class="report-info-label">Pelapor</span>
            <div class="report-info-value">{{ $laporan->pelapor->nama ?? '-' }}</div>
        </div>

        <div class="report-info-item">
            <span class="report-info-label">Nama Barang</span>
            <div class="report-info-value">{{ $laporan->nama_barang }}</div>
        </div>

        <div class="report-info-item report-description">
            <span class="report-info-label">Deskripsi</span>
            <div class="report-info-value">{{ $laporan->deskripsi ?? '-' }}</div>
        </div>

        <div class="report-info-item">
            <span class="report-info-label">Tanggal Hilang</span>
            <div class="report-info-value">
                {{ $laporan->tanggal_hilang
                    ? \Carbon\Carbon::parse($laporan->tanggal_hilang)->translatedFormat('d M Y')
                    : '-' }}
            </div>
        </div>

        <div class="report-info-item">
            <span class="report-info-label">Lokasi</span>
            <div class="report-info-value">{{ $laporan->lokasi_hilang ?? '-' }}</div>
        </div>

        <div class="report-info-item">
            <span class="report-info-label">Kampus</span>
            <div class="report-info-value">{{ $laporan->kampus->nama_kampus ?? '-' }}</div>
        </div>

        <div class="report-info-item">
            <span class="report-info-label">Status Saat Ini</span>
            <div class="report-info-value">
                <span class="status {{ match ($laporan->status) {
                    'Diajukan' => 'status-pending',
                    'Dalam Penanganan', 'Menunggu Informasi' => 'status-other',
                    'Selesai' => 'status-approved',
                    'Ditolak' => 'status-rejected',
                    default => 'status-other',
                } }}">
                    {{ $laporan->status }}
                </span>
            </div>
        </div>
    </div>
</div>

                    <div class="info">
                        <strong>Foto Barang yang Hilang</strong>

                        @if($laporan->foto->isNotEmpty())
                            <div class="photo-grid">
                                @foreach($laporan->foto as $fotoLaporan)
                                    <a
                                        class="photo-link"
                                        href="{{ route('admin.laporan-kehilangan.foto', [
                                            'id' => $laporan->id_laporan,
                                            'foto' => $fotoLaporan->id_foto_laporan
                                        ]) }}"
                                        target="_blank"
                                        rel="noopener">

                                        <img
                                            src="{{ route('admin.laporan-kehilangan.foto', [
                                                'id' => $laporan->id_laporan,
                                                'foto' => $fotoLaporan->id_foto_laporan
                                            ]) }}"
                                            alt="Foto barang hilang">
                                    </a>
                                @endforeach
                            </div>
                        @else
                            <p class="photo-empty">
                                Belum ada foto yang diunggah.
                            </p>
                        @endif
                    </div>

                    <div>
                        <form
                            action="{{ route('admin.laporan-kehilangan.update', $laporan->id_laporan) }}"
                            method="POST">

                            @csrf
                            @method('PUT')

                            <strong>Perbarui Status Laporan</strong>

                            <label for="status">
                                Status
                            </label>

                            @if($laporan->status === 'Selesai')
                                <select id="status" disabled>
                                    <option value="Selesai" selected>Selesai</option>
                                </select>
                                <input type="hidden" name="status" value="Selesai">
                                <small class="form-hint">
                                    Laporan telah selesai setelah penyerahan barang dicatat.
                                </small>
                            @else
                                <select name="status" id="status" required>
                                    @foreach($daftarStatus as $status)
                                        @continue($status === 'Selesai')
                                        <option
                                            value="{{ $status }}"
                                            @selected(old('status', $laporan->status) === $status)>
                                            {{ $status }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="form-hint">
                                    Status Selesai akan diperbarui otomatis setelah penyerahan barang berhasil dicatat.
                                </small>
                            @endif

                            <label for="catatan_admin">
                                Catatan Admin
                            </label>

                            <textarea
                                name="catatan_admin"
                                id="catatan_admin"
                                maxlength="2000"
                                placeholder="Catatan internal (opsional)"
                            >{{ old('catatan_admin', $laporan->catatan_admin) }}</textarea>


                            <div class="actions">
                                <button type="submit" class="primary">
                                    Perbarui Laporan
                                </button>
                            </div>
                        </form>
                    </div>

                </div>

                <section class="conversation-panel">
                    <div class="panel-title">Percakapan dengan Pelapor</div>
                    <div class="conversation-body">
                        @if($laporan->pesan->isNotEmpty())
                            <div class="message-list">
                                @foreach($laporan->pesan as $pesan)
                                    <div class="message-item {{ $pesan->pengirim_role === 'admin_kampus' ? 'is-admin' : 'is-pelapor' }}">
                                        <div class="message-meta">
                                            <span>{{ $pesan->pengirim_role === 'admin_kampus' ? 'Anda' : ($laporan->pelapor->nama ?? 'Pelapor') }}</span>
                                            <span>{{ $pesan->created_at?->translatedFormat('d M Y, H:i') ?? '-' }}</span>
                                        </div>
                                        <div class="message-text">{{ $pesan->pesan }}</div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p>Belum ada pesan dalam percakapan ini.</p>
                        @endif

                        @if($laporan->status === 'Menunggu Informasi')
                            <form
                                class="conversation-form"
                                action="{{ route('admin.laporan-kehilangan.pesan', $laporan->id_laporan) }}"
                                method="POST">
                                @csrf
                                <label for="pesan_lanjutan_admin">Kirim pesan lanjutan</label>
                                <textarea
                                    name="pesan"
                                    id="pesan_lanjutan_admin"
                                    maxlength="2000"
                                    required
                                    placeholder="Tulis pesan untuk Pelapor..."
                                ></textarea>
                                <div class="actions">
                                    <button type="submit" class="primary">Kirim Pesan</button>
                                </div>
                            </form>
                        @else
                            <p>Percakapan hanya dapat dilanjutkan ketika status laporan Menunggu Informasi.</p>
                        @endif
                    </div>
                </section>
            </div>
        </div>

    </section>
</div>
@endsection
