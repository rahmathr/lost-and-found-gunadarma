@extends('pelapor.layouts.app')

@section('title', 'Ubah Laporan Kehilangan - Lost & Found Gundar')
@section('heading', 'Ubah Laporan Kehilangan')
@section('active', 'laporan')

@push('styles')
<style>

/* LAYOUT EDIT LAPORAN: FORM KIRI, FOTO KANAN */
.pelapor-page-surface .lf-edit-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.35fr) minmax(260px, 0.85fr);
    align-items: start;
    gap: 22px;
    width: 100%;
    min-width: 0;
}

.pelapor-page-surface .lf-edit-fields,
.pelapor-page-surface .lf-edit-photos {
    min-width: 0;
    width: 100%;
}

.pelapor-page-surface .lf-edit-photos .lf-photo-list {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    gap: 14px;
    width: 100%;
}

.pelapor-page-surface .lf-edit-photos .lf-photo-item {
    width: 100%;
    min-width: 0;
}

.pelapor-page-surface .lf-edit-photos .lf-photo-preview,
.pelapor-page-surface .lf-edit-photos .lf-photo-preview img {
    display: block;
    width: 100%;
    max-width: 100%;
    height: auto;
    max-height: none !important;
    height: auto !important;
    width: 100% !important;
    object-fit: contain;
    border-radius: 10px;
}

.pelapor-page-surface .lf-edit-photos .lf-photo-delete {
    width: 100%;
    margin-top: 8px;
}
/* FIX MOBILE FORM EDIT LAPORAN PELAPOR */
@media (max-width: 600px) {
    .pelapor-page-surface > .pelapor-content-panel {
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

    .pelapor-page-surface .lf-edit-grid {
        grid-template-columns: minmax(0, 1fr) !important;
        gap: 14px !important;
    }

    .pelapor-page-surface .lf-edit-photos {
        margin-top: 4px;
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
<div class="pelapor-content-panel">



    @if ($errors->any())
        <div class="alert">
            <strong>Terjadi kesalahan:</strong>

            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ route('pelapor.laporan-kehilangan.update', ['laporan' => $laporan->id_laporan]) }}"
        method="POST"
        enctype="multipart/form-data">

        @csrf
        @method('PUT')

        @include('pelapor.laporan-kehilangan._form')

    </form>

    {{-- Form penghapusan foto ditempatkan di luar form edit agar tidak terjadi nested form. --}}
    @foreach ($laporan->foto as $fotoLaporan)
        <form id="hapus-foto-laporan-{{ $fotoLaporan->id_foto_laporan }}" method="POST" action="{{ route('pelapor.laporan-kehilangan.foto.hapus', ['id' => $laporan->id_laporan, 'foto' => $fotoLaporan->id_foto_laporan]) }}" style="display:none">
            @csrf
            @method('DELETE')
        </form>
    @endforeach
</div>
@endsection
