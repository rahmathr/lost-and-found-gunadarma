@extends('pelapor.layouts.app')

@section('title', 'Buat Laporan Kehilangan - Lost & Found Gundar')
@section('heading', 'Buat Laporan Kehilangan')
@section('active', 'laporan')

@push('styles')
<style>

/* FIX MOBILE FORM BUAT LAPORAN PELAPOR */
@media (max-width: 600px) {
    .pelapor-page-surface .page-layout {
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        box-sizing: border-box !important;
    }

    .pelapor-page-surface .page-title,
    .pelapor-page-surface .pelapor-content-panel > h1 {
        font-size: 20px !important;
        overflow-wrap: anywhere !important;
    }

    .pelapor-page-surface .page-layout {
        display: grid !important;
        grid-template-columns: minmax(0, 1fr) !important;
        gap: 14px !important;
        width: 100% !important;
        min-width: 0 !important;
        padding: 0 10px 20px !important;
        box-sizing: border-box !important;
    }

    .pelapor-page-surface .form-panel,
    .pelapor-page-surface .tips-panel {
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        box-sizing: border-box !important;
        padding: 14px !important;
    }

    .pelapor-page-surface form {
        width: 100% !important;
        min-width: 0 !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
    }

    .pelapor-page-surface .form-row {
        display: grid !important;
        grid-template-columns: minmax(0, 1fr) !important;
        gap: 12px !important;
        width: 100% !important;
        min-width: 0 !important;
    }

    .pelapor-page-surface .form-group {
        width: 100% !important;
        min-width: 0 !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
    }

    .pelapor-page-surface .form-group input,
    .pelapor-page-surface .form-group select,
    .pelapor-page-surface .form-group textarea {
        display: block !important;
        width: 100% !important;
        min-width: 0 !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
        font-size: 16px !important;
    }

    .pelapor-page-surface .form-group input[type="file"] {
        height: auto !important;
        min-height: 42px !important;
        padding: 9px !important;
        overflow: hidden !important;
    }

    .pelapor-page-surface .form-group small,
    .pelapor-page-surface .field-error,
    .pelapor-page-surface .alert-error {
        display: block !important;
        max-width: 100% !important;
        overflow-wrap: anywhere !important;
        box-sizing: border-box !important;
    }

    .pelapor-page-surface .lf-photo-list {
        display: grid !important;
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        gap: 10px !important;
        width: 100% !important;
        min-width: 0 !important;
    }

    .pelapor-page-surface .lf-photo-item {
        min-width: 0 !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
    }

    .pelapor-page-surface .lf-photo-preview,
    .pelapor-page-surface .lf-photo-preview img {
        display: block !important;
        width: 100% !important;
        max-width: 100% !important;
        height: auto !important;
        object-fit: cover !important;
        box-sizing: border-box !important;
    }

    .pelapor-page-surface .lf-photo-delete {
        width: 100% !important;
        max-width: 100% !important;
        min-height: 40px !important;
        margin-top: 6px !important;
        box-sizing: border-box !important;
    }

    .pelapor-page-surface .form-actions {
        display: flex !important;
        flex-direction: column !important;
        align-items: stretch !important;
        gap: 9px !important;
        width: 100% !important;
    }

    .pelapor-page-surface .form-actions .button {
        display: flex !important;
        justify-content: center !important;
        align-items: center !important;
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        min-height: 42px !important;
        margin: 0 !important;
        box-sizing: border-box !important;
        text-align: center !important;
    }

    .pelapor-page-surface .tips-content,
    .pelapor-page-surface .tips-content ul {
        max-width: 100% !important;
        overflow-wrap: anywhere !important;
    }
}

@media (max-width: 360px) {
    .pelapor-page-surface .form-panel,
    .pelapor-page-surface .tips-panel,
    .pelapor-page-surface > .pelapor-content-panel {
        padding: 11px !important;
    }

    .pelapor-page-surface .lf-photo-list {
        grid-template-columns: minmax(0, 1fr) !important;
    }
}
</style>
@endpush

@section('content')



<main class="page-layout">

    <section class="form-panel">

        @if ($errors->any())
            <div class="alert-error">
                <strong>Periksa kembali data yang kamu masukkan:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            action="{{ route('pelapor.laporan-kehilangan.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf

            @include('pelapor.laporan-kehilangan._form')

        </form>

    </section>

    <aside class="tips-panel">
        <div class="tips-title">Tips Pengisian</div>

        <div class="tips-content">
            <ul>
                <li>Tulis ciri khusus yang hanya diketahui pemilik.</li>
                <li>Cantumkan perkiraan waktu dan lokasi terakhir.</li>
                <li>Cek halaman Beranda, barang Anda mungkin sudah dipublikasikan.</li>
                <li>Status laporan dapat dipantau di menu Laporan &amp; Klaim Saya.</li>
            </ul>
        </div>
    </aside>

</main>
@endsection
