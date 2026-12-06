@extends('satpam.layouts.app')

@section('title', 'Ubah Barang Temuan')
@section('heading', 'Ubah Barang Temuan')

@push('styles')
<style>
.satpam-form-page {
    width: 100%;
    max-width: 820px;
    margin: 0 auto;
    padding: 24px;
    color: #30283a;
    background: #fff;
    border: 1px solid #e7e0ef;
    border-radius: 9px;
    box-shadow: 0 2px 8px rgba(57, 36, 81, .04);
}

.satpam-form-page *,
.satpam-form-page *::before,
.satpam-form-page *::after {
    box-sizing: border-box;
}

.satpam-form-page h1 {
    margin: 0 0 10px;
    color: #392451;
    font-size: 22px;
    font-weight: 700;
}

.satpam-form-page label {
    display: block;
    margin: 0 0 7px;
    color: #49365e;
    font-size: 13px;
    font-weight: 600;
}

.satpam-form-page input:not([type="file"]),
.satpam-form-page select,
.satpam-form-page textarea {
    display: block;
    width: 100%;
    max-width: 100%;
    min-width: 0;
    min-height: 40px;
    padding: 9px 11px;
    border: 1px solid #dcd3e5;
    border-radius: 7px;
    background: #fff;
    color: #30283a;
    font-family: Arial, Helvetica, sans-serif;
    font-size: 14px;
    line-height: 1.45;
}

.satpam-form-page input[type="file"] {
    display: block;
    width: 100%;
    max-width: 100%;
    min-height: 40px;
    padding: 8px;
    border: 1px dashed #cfc1dd;
    border-radius: 7px;
    background: #fbf9fd;
    color: #30283a;
    font-size: 13px;
}

.satpam-form-page textarea {
    min-height: 100px;
    resize: vertical;
}

.satpam-form-page input:focus,
.satpam-form-page select:focus,
.satpam-form-page textarea:focus {
    outline: none;
    border-color: #62408b;
    box-shadow: 0 0 0 3px rgba(98, 64, 139, .12);
}

.satpam-form-page .alert {
    padding: 12px 14px;
    margin: 0 0 16px;
    border: 1px solid #fecdd3;
    border-radius: 7px;
    background: #fff1f2;
    color: #9f1239;
    font-size: 13px;
    line-height: 1.5;
}

.satpam-form-page .alert ul {
    margin: 7px 0 0;
    padding-left: 20px;
}

@media (max-width: 600px) {
    .satpam-form-page {
        padding: 16px;
    }
}

/* LAYOUT EDIT BARANG TEMUAN: FORM KIRI, FOTO KANAN */
.satpam-edit-page {
    max-width: 1100px;
    width: 100%;
}

.satpam-edit-page form {
    display: grid;
    grid-template-columns: minmax(0, 1.2fr) minmax(260px, .8fr);
    column-gap: 24px;
    align-items: start;
}

.satpam-edit-page form > .satpam-field:not(:has(.satpam-photo-grid)) {
    grid-column: 1;
}

.satpam-edit-page form > .satpam-field:has(.satpam-photo-grid) {
    display: contents;
}

.satpam-edit-page .satpam-photo-upload {
    grid-column: 1;
    min-width: 0;
}

.satpam-edit-page .satpam-photo-grid {
    grid-column: 2;
    grid-row: 1 / span 20;
    align-self: start;
    margin-top: 0;
}

.satpam-edit-page .satpam-form-actions {
    grid-column: 1;
}

@media (max-width: 800px) {
    .satpam-edit-page form {
        grid-template-columns: minmax(0, 1fr);
        row-gap: 0;
    }

    .satpam-edit-page form > .satpam-field:has(.satpam-photo-grid) {
        display: block;
    }

    .satpam-edit-page .satpam-photo-upload,
    .satpam-edit-page .satpam-photo-grid,
    .satpam-edit-page .satpam-form-actions {
        grid-column: 1;
        grid-row: auto;
    }

    .satpam-edit-page .satpam-photo-grid {
        margin-top: 12px;
    }
}

/* PENYESUAIAN LEBAR HALAMAN EDIT SATPAM AGAR SEJAJAR DENGAN ADMIN */
.container.satpam-form-page.satpam-edit-page {
    width: 100% !important;
    max-width: none !important;
    margin-left: 0 !important;
    margin-right: 0 !important;
    box-sizing: border-box !important;
}
</style>
@endpush

@section('content')
<div class="container satpam-form-page satpam-edit-page">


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
        action="{{ route('satpam.barang-temuan.update', ['barangTemuan' => $barangTemuan->id_barang]) }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf
        @method('PUT')

        @include('satpam.barang-temuan._form')
    </form>

    {{-- Form pengelolaan foto berada di luar form edit untuk mencegah nested form. --}}
    @foreach ($barangTemuan->foto as $fotoLama)

        <form
            id="hapus-foto-barang-{{ $fotoLama->id_foto }}"
            method="POST"
            action="{{ route('satpam.barang-temuan.foto.hapus', ['id' => $barangTemuan->id_barang, 'foto' => $fotoLama->id_foto]) }}"
            style="display:none"
        >
            @csrf
            @method('DELETE')
        </form>

        <form
            id="foto-utama-barang-{{ $fotoLama->id_foto }}"
            method="POST"
            action="{{ route('satpam.barang-temuan.foto.utama', ['id' => $barangTemuan->id_barang, 'foto' => $fotoLama->id_foto]) }}"
            style="display:none"
        >
            @csrf
        </form>

    @endforeach

</div>
@endsection
