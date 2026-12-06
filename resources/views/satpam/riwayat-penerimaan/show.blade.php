@extends('satpam.layouts.app')

@section('title', 'Detail Riwayat Penerimaan')
@section('heading', 'Detail Riwayat Penerimaan')

@push('styles')
<style>
    /* Pembungkus halaman: tidak menggunakan class satpam-detail-page */
    .satpam-detail-view {
        width: 100%;
        max-width: 100%;
        margin: 0;
        padding: 0;
        color: #30283a;
        background: transparent;
        border: none;
        box-shadow: none;
    }

    .satpam-detail-view * {
        box-sizing: border-box;
    }

    /* Satu kartu utama */
    .satpam-detail-view .detail-card {
        width: 100%;
        overflow: hidden;
        border: 1px solid #e7e0ef;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 2px 10px rgba(57, 36, 81, .05);
    }

    .satpam-detail-view .detail-card-header {
        padding: 17px 22px;
        border-bottom: 1px solid #e7e0ef;
        background: #f3eef8;
        color: #392451;
        font-size: 15px;
        font-weight: 700;
    }

    .satpam-detail-view .detail-card-body {
        padding: 22px;
    }

    /* Foto dan informasi utama */
    .satpam-detail-view .product-overview {
        display: grid;
        grid-template-columns: minmax(280px, .9fr) minmax(0, 1.1fr);
        gap: 26px;
        align-items: start;
    }

    .satpam-detail-view .photo-section {
        min-width: 0;
    }

    .satpam-detail-view .photo-main {
        width: 100%;
        height: 280px;
        overflow: hidden;
        border: 1px solid #e7e0ef;
        border-radius: 10px;
        background: #f7f4fa;
    }

    .satpam-detail-view .photo-main img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .satpam-detail-view .photo-list {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 9px;
        margin-top: 11px;
    }

    .satpam-detail-view .photo-item {
        height: 75px;
        overflow: hidden;
        border: 1px solid #e7e0ef;
        border-radius: 7px;
        background: #f7f4fa;
    }

    .satpam-detail-view .photo-item img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .satpam-detail-view .photo-empty {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        min-height: 220px;
        padding: 20px;
        border: 1px dashed #d8cfe2;
        border-radius: 10px;
        background: #faf8fc;
        color: #766b80;
        text-align: center;
        font-size: 13px;
    }

    /* Informasi utama */
    .satpam-detail-view .product-info {
        min-width: 0;
    }

    .satpam-detail-view .product-name {
        margin: 0 0 10px;
        color: #30243c;
        font-size: 23px;
        font-weight: 700;
        line-height: 1.4;
        overflow-wrap: anywhere;
    }

    .satpam-detail-view .product-category {
        display: inline-flex;
        align-items: center;
        padding: 6px 11px;
        border: 1px solid #e2d9eb;
        border-radius: 20px;
        background: #f1edf5;
        color: #49365e;
        font-size: 12px;
        font-weight: 600;
    }

    .satpam-detail-view .product-status {
        margin-top: 22px;
    }

    .satpam-detail-view .product-status-label {
        display: block;
        margin-bottom: 8px;
        color: #706879;
        font-size: 12px;
        font-weight: 600;
    }

    .satpam-detail-view .status {
        display: inline-flex;
        align-items: center;
        min-height: 29px;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.3;
    }

    /* WARNA BADGE STATUS */
    .satpam-detail-view .status.status-rejected {
        background: #fff1f2;
        color: #b42318;
        border: 1px solid #fecdd3;
    }

    .satpam-detail-view .status.status-approved {
        background: #ecfdf3;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .satpam-detail-view .status.status-other {
        background: #f1edf5;
        color: #49365e;
        border: 1px solid #e2d9eb;
    }

    .satpam-detail-view .status.status-pending {
        background: #fff7e6;
        color: #946200;
        border: 1px solid #f3dfad;
    }
    /* Informasi lengkap */
    .satpam-detail-view .section-title {
        margin: 26px 0 14px;
        padding-bottom: 11px;
        border-bottom: 1px solid #eee7f3;
        color: #392451;
        font-size: 15px;
        font-weight: 700;
    }

    .satpam-detail-view .information-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 13px;
    }

    .satpam-detail-view .information-item {
        min-width: 0;
        padding: 15px;
        border: 1px solid #eee7f3;
        border-radius: 8px;
        background: #fff;
    }

    .satpam-detail-view .information-item.full-width {
        grid-column: 1 / -1;
    }

    .satpam-detail-view .information-label {
        display: block;
        margin-bottom: 7px;
        color: #766b80;
        font-size: 12px;
        font-weight: 600;
    }

    .satpam-detail-view .information-value {
        color: #30283a;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .satpam-detail-view .description-value {
        font-weight: 400;
        white-space: pre-line;
    }

    /* Tombol kembali */
    .satpam-detail-view .detail-actions {
        display: flex;
        justify-content: flex-start;
        margin-top: 22px;
        padding-top: 18px;
        border-top: 1px solid #eee7f3;
    }

    .satpam-detail-view .btn-back {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 40px;
        padding: 10px 16px;
        border: 1px solid #4b2d73;
        border-radius: 7px;
        background: #4b2d73;
        color: #fff;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
    }

    .satpam-detail-view .btn-back:hover {
        border-color: #62408b;
        background: #62408b;
        color: #fff;
    }

    /* Tablet */
    @media (max-width: 760px) {
        .satpam-detail-view .product-overview {
            grid-template-columns: minmax(0, 1fr);
            gap: 20px;
        }

        .satpam-detail-view .photo-main {
            height: 300px;
        }
    }

    /* Mobile */
    @media (max-width: 480px) {
        .satpam-detail-view .detail-card-body {
            padding: 15px;
        }

        .satpam-detail-view .detail-card-header {
            padding: 14px 16px;
        }

        .satpam-detail-view .product-name {
            font-size: 19px;
        }

        .satpam-detail-view .photo-main {
            height: 230px;
        }

        .satpam-detail-view .information-grid {
            grid-template-columns: minmax(0, 1fr);
        }

        .satpam-detail-view .information-item.full-width {
            grid-column: 1;
        }
    }

/* FIX MOBILE DETAIL RIWAYAT PENERIMAAN SATPAM */
@media (max-width: 520px) {
    .satpam-detail-view {
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        margin: 0 !important;
        padding: 0 10px !important;
        box-sizing: border-box !important;
    }

    .satpam-detail-view .detail-card {
        width: 100% !important;
        min-width: 0 !important;
        border-radius: 10px !important;
    }

    .satpam-detail-view .detail-card-header {
        padding: 13px 14px !important;
        font-size: 14px !important;
        overflow-wrap: anywhere !important;
    }

    .satpam-detail-view .detail-card-body {
        padding: 13px !important;
        min-width: 0 !important;
    }

    .satpam-detail-view .product-overview {
        display: grid !important;
        grid-template-columns: minmax(0, 1fr) !important;
        gap: 16px !important;
    }

    .satpam-detail-view .photo-section,
    .satpam-detail-view .product-info {
        width: 100% !important;
        min-width: 0 !important;
        max-width: 100% !important;
    }

    .satpam-detail-view .photo-main {
        width: 100% !important;
        height: 220px !important;
    }

    .satpam-detail-view .photo-list {
        grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
        gap: 7px !important;
    }

    .satpam-detail-view .photo-item {
        height: 65px !important;
        min-width: 0 !important;
    }

    .satpam-detail-view .product-name {
        font-size: 19px !important;
        overflow-wrap: anywhere !important;
    }

    .satpam-detail-view .product-category,
    .satpam-detail-view .status {
        max-width: 100% !important;
        white-space: normal !important;
        overflow-wrap: anywhere !important;
    }

    .satpam-detail-view .information-grid {
        grid-template-columns: minmax(0, 1fr) !important;
        gap: 9px !important;
    }

    .satpam-detail-view .information-item {
        width: 100% !important;
        min-width: 0 !important;
        padding: 12px !important;
    }

    .satpam-detail-view .information-value {
        overflow-wrap: anywhere !important;
        word-break: normal !important;
    }

    .satpam-detail-view .detail-actions {
        width: 100% !important;
    }

    .satpam-detail-view .btn-back {
        width: 100% !important;
        min-height: 42px !important;
        box-sizing: border-box !important;
        text-align: center !important;
    }
}

@media (max-width: 360px) {
    .satpam-detail-view {
        padding: 0 8px !important;
    }

    .satpam-detail-view .detail-card-body {
        padding: 11px !important;
    }

    .satpam-detail-view .photo-main {
        height: 190px !important;
    }

    .satpam-detail-view .photo-item {
        height: 58px !important;
    }

    .satpam-detail-view .information-item {
        padding: 10px !important;
    }
}
</style>
@endpush

@section('content')
<div class="container satpam-detail-view">

    <div class="detail-card">

        <div class="detail-card-header">
            Detail Informasi Barang Temuan
        </div>

        <div class="detail-card-body">

            {{-- Foto dan informasi utama --}}
            <div class="product-overview">

                <div class="photo-section">

                    @if ($barangTemuan->foto && $barangTemuan->foto->isNotEmpty())

                        @php
                            $fotoUtama = $barangTemuan->foto->first(
                                fn ($foto) => $foto->is_utama
                            ) ?? $barangTemuan->foto->first();
                        @endphp

                        <div class="photo-main">
                            <img
                                src="{{ app(\App\Services\FileStorageService::class)->url($fotoUtama->path_foto) }}"
                                alt="Foto {{ $barangTemuan->nama_publik }}"
                            >
                        </div>

                        @if ($barangTemuan->foto->count() > 1)
                            <div class="photo-list">
                                @foreach ($barangTemuan->foto as $foto)
                                    <div class="photo-item">
                                        <img
                                            src="{{ app(\App\Services\FileStorageService::class)->url($foto->path_foto) }}"
                                            alt="Foto {{ $barangTemuan->nama_publik }}"
                                        >
                                    </div>
                                @endforeach
                            </div>
                        @endif

                    @else

                        <div class="photo-empty">
                            Foto barang belum tersedia.
                        </div>

                    @endif

                </div>

                <div class="product-info">

                    <h2 class="product-name">
                        {{ $barangTemuan->nama_publik }}
                    </h2>

                    <span class="product-category">
                        {{ $barangTemuan->kategori }}
                    </span>

                    <div class="product-status">
                        <span class="product-status-label">
                            Status Barang
                        </span>

                        <span class="status {{ match ($barangTemuan->status) {
                            'Ditolak' => 'status-rejected',
                            'Dipublikasikan', 'Diserahkan' => 'status-approved',
                            'Dalam Proses Penyerahan' => 'status-other',
                            default => 'status-pending',
                        } }}">
                            {{ $barangTemuan->status }}
                        </span>
                    </div>

                </div>

            </div>

            {{-- Informasi lengkap --}}
            <h3 class="section-title">
                Informasi Lengkap Barang
            </h3>

            <div class="information-grid">

                <div class="information-item">
                    <span class="information-label">Kampus</span>
                    <div class="information-value">
                        {{ $barangTemuan->kampus->nama_kampus ?? '-' }}
                    </div>
                </div>

                <div class="information-item">
                    <span class="information-label">Tanggal Ditemukan</span>
                    <div class="information-value">
                        {{ $barangTemuan->tanggal_ditemukan->format('d-m-Y') }}
                    </div>
                </div>

                <div class="information-item">
                    <span class="information-label">Lokasi Ditemukan</span>
                    <div class="information-value">
                        {{ $barangTemuan->lokasi_ditemukan }}
                    </div>
                </div>

                <div class="information-item">
                    <span class="information-label">Sumber Penerimaan</span>
                    <div class="information-value">
                        {{ $barangTemuan->sumber_penerimaan }}
                    </div>
                </div>

                <div class="information-item full-width">
                    <span class="information-label">Deskripsi Barang</span>
                    <div class="information-value description-value">
                        {{ $barangTemuan->deskripsi_publik ?? '-' }}
                    </div>
                </div>

            </div>

            {{-- Tombol kembali --}}
            <div class="detail-actions">
                <a
                    href="{{ route('satpam.riwayat-penerimaan.index') }}"
                    class="btn-back"
                >
                    Kembali ke Riwayat
                </a>
            </div>

        </div>
    </div>

</div>
@endsection
