@extends('admin.layouts.app')

@section('title', 'Edit Barang Temuan')
@section('heading', 'Edit Barang Temuan')

@section('pageStyles')
<style>
    .admin-kampus-admin-barang-diterima-edit-blade-php {
        color: #392f46;
        font-family: Arial, Helvetica, sans-serif;
    }

    .admin-kampus-admin-barang-diterima-edit-blade-php .edit-page {
        padding: 4px;
    }

    .admin-kampus-admin-barang-diterima-edit-blade-php .edit-heading {
        margin: 0 0 6px;
        color: #392451;
        font-size: 20px;
        font-weight: 700;
    }

    .admin-kampus-admin-barang-diterima-edit-blade-php .edit-description {
        margin: 0 0 18px;
        color: #756d7d;
        font-size: 13px;
        line-height: 1.6;
    }

    .admin-kampus-admin-barang-diterima-edit-blade-php .edit-panel {
        padding: 18px;
        border: 1px solid #e2d9eb;
        border-radius: 9px;
        background: #fff;
        box-shadow: 0 2px 8px rgba(35, 22, 49, .045);
    }

    .admin-kampus-admin-barang-diterima-edit-blade-php .field {
        margin-bottom: 14px;
    }

    .admin-kampus-admin-barang-diterima-edit-blade-php .field label {
        display: block;
        margin-bottom: 6px;
        color: #392f46;
        font-size: 13px;
        font-weight: 600;
    }

    .admin-kampus-admin-barang-diterima-edit-blade-php .field input:not([type="file"]),
    .admin-kampus-admin-barang-diterima-edit-blade-php .field textarea {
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

    .admin-kampus-admin-barang-diterima-edit-blade-php .field textarea {
        min-height: 96px;
        resize: vertical;
    }

    .admin-kampus-admin-barang-diterima-edit-blade-php .field input:focus,
    .admin-kampus-admin-barang-diterima-edit-blade-php .field textarea:focus {
        outline: none;
        border-color: #4b2d73;
        box-shadow: 0 0 0 3px rgba(75, 45, 115, .10);
    }

    .admin-kampus-admin-barang-diterima-edit-blade-php .field input[readonly] {
        background: #f4f2f6;
        color: #6f6878;
    }

    .admin-kampus-admin-barang-diterima-edit-blade-php .field input[type="file"] {
        max-width: 100%;
        font-size: 13px;
    }

    .admin-kampus-admin-barang-diterima-edit-blade-php .field small {
        color: #756d7d;
        font-size: 11px;
        line-height: 1.5;
    }

    .admin-kampus-admin-barang-diterima-edit-blade-php .error {
        margin-top: 5px;
        color: #b42318;
        font-size: 12px;
    }

    .admin-kampus-admin-barang-diterima-edit-blade-php .alert-error {
        margin-bottom: 16px;
        padding: 12px 14px;
        border: 1px solid #f0b8b4;
        border-radius: 7px;
        background: #fff1f0;
        color: #941f16;
        font-size: 13px;
        line-height: 1.6;
    }

    .admin-kampus-admin-barang-diterima-edit-blade-php .alert-error ul {
        margin: 7px 0 0;
        padding-left: 20px;
    }

    .admin-kampus-admin-barang-diterima-edit-blade-php .alert-success {
        margin-bottom: 16px;
        padding: 12px 14px;
        border: 1px solid #a7e5b9;
        border-radius: 7px;
        background: #dcfce7;
        color: #166534;
        font-size: 13px;
        line-height: 1.5;
    }

    /* Daftar foto */
    .admin-kampus-admin-barang-diterima-edit-blade-php .existing-photos {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-start;
        gap: 12px;
        margin-top: 12px;
    }

    /* Kartu foto */
    .admin-kampus-admin-barang-diterima-edit-blade-php .existing-photo-item {
        display: flex;
        width: 150px;
        min-width: 0;
        box-sizing: border-box;
        flex-direction: column;
        align-items: stretch;
        gap: 7px;
        padding: 7px;
        border: 1px solid #e2d9eb;
        border-radius: 7px;
        background: #fff;
    }

    /* Gambar */
    .admin-kampus-admin-barang-diterima-edit-blade-php .existing-photo-image {
        display: block;
        width: 100%;
        height: 100px;
        box-sizing: border-box;
        border: 1px solid #e2d9eb;
        border-radius: 5px;
        object-fit: cover;
    }

    /* Label foto */
    .admin-kampus-admin-barang-diterima-edit-blade-php .main-photo-label {
        display: block;
        margin: 0;
        color: #49365e;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.4;
        text-align: center;
    }

    /* Area tombol foto */
    .admin-kampus-admin-barang-diterima-edit-blade-php .photo-actions {
        display: flex !important;
        width: 100% !important;
        min-width: 0 !important;
        gap: 6px !important;
        align-items: stretch !important;
        box-sizing: border-box !important;
    }

    /* Tombol foto */
    .admin-kampus-admin-barang-diterima-edit-blade-php .photo-actions .photo-action {
        display: flex !important;
        flex: 1 1 0 !important;
        width: 0 !important;
        min-width: 0 !important;
        max-width: 100% !important;
        height: 36px !important;
        min-height: 36px !important;
        margin: 0 !important;
        padding: 5px 3px !important;
        box-sizing: border-box !important;
        align-items: center !important;
        justify-content: center !important;
        border-radius: 5px !important;
        font-family: Arial, Helvetica, sans-serif !important;
        font-size: 12px !important;
        font-weight: 600 !important;
        line-height: 1.1 !important;
        white-space: nowrap !important;
        cursor: pointer;
    }

    /* Tombol jadikan utama */
    .admin-kampus-admin-barang-diterima-edit-blade-php .photo-actions .photo-primary {
        border: 1px solid #4b2d73 !important;
        background: #4b2d73 !important;
        color: #fff !important;
    }

    .admin-kampus-admin-barang-diterima-edit-blade-php .photo-actions .photo-primary:hover:not(:disabled) {
        border-color: #62408b !important;
        background: #62408b !important;
    }

    /* Foto yang sudah menjadi utama */
    .admin-kampus-admin-barang-diterima-edit-blade-php .photo-actions .photo-primary:disabled {
        border-color: #e2d9eb !important;
        background: #f1edf5 !important;
        color: #49365e !important;
        opacity: 1 !important;
        cursor: default !important;
    }

    /* Tombol hapus */
    .admin-kampus-admin-barang-diterima-edit-blade-php .photo-actions .photo-action.btn-delete {
        border: 1px solid #b42318 !important;
        background: #b42318 !important;
        color: #fff !important;
    }

    .admin-kampus-admin-barang-diterima-edit-blade-php .photo-actions .photo-action.btn-delete:hover {
        border-color: #941f16 !important;
        background: #941f16 !important;
        color: #fff !important;
    }

    /* Tombol simpan dan batal */
    .admin-kampus-admin-barang-diterima-edit-blade-php .actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        margin-top: 18px;
    }

    .admin-kampus-admin-barang-diterima-edit-blade-php .actions .primary,
    .admin-kampus-admin-barang-diterima-edit-blade-php .actions .btn {
        display: inline-flex;
        min-height: 40px;
        align-items: center;
        justify-content: center;
        padding: 9px 15px;
        border: 1px solid;
        border-radius: 7px;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: background .15s ease, border-color .15s ease;
    }

    .admin-kampus-admin-barang-diterima-edit-blade-php .actions .primary {
        border-color: #4b2d73;
        background: #4b2d73;
        color: #fff;
    }

    .admin-kampus-admin-barang-diterima-edit-blade-php .actions .primary:hover {
        border-color: #62408b;
        background: #62408b;
    }

    .admin-kampus-admin-barang-diterima-edit-blade-php .actions .btn {
        border-color: #bdb4c8;
        background: #fff;
        color: #49365e;
    }

    .admin-kampus-admin-barang-diterima-edit-blade-php .actions .btn:hover {
        background: #f1edf5;
    }

    @media (max-width: 600px) {
        .admin-kampus-admin-barang-diterima-edit-blade-php .edit-page {
            padding: 0;
        }

        .admin-kampus-admin-barang-diterima-edit-blade-php .edit-panel {
            padding: 13px;
        }

        .admin-kampus-admin-barang-diterima-edit-blade-php .existing-photo-item {
            width: 140px;
        }

        .admin-kampus-admin-barang-diterima-edit-blade-php .date-location-grid {
            grid-template-columns: 1fr;
            gap: 0;
        }
    }

    @media (min-width: 601px) {
        .admin-kampus-admin-barang-diterima-edit-blade-php .date-location-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            gap: 12px;
        }
    }

    /* FIX MOBILE EDIT BARANG DITERIMA ADMIN */
    @media (max-width: 600px) {
        .admin-kampus-admin-barang-diterima-edit-blade-php,
        .admin-kampus-admin-barang-diterima-edit-blade-php .edit-page,
        .admin-kampus-admin-barang-diterima-edit-blade-php .edit-panel,
        .admin-kampus-admin-barang-diterima-edit-blade-php form {
            width: 100% !important;
            max-width: 100% !important;
            min-width: 0 !important;
            box-sizing: border-box !important;
        }

        .admin-kampus-admin-barang-diterima-edit-blade-php .field,
        .admin-kampus-admin-barang-diterima-edit-blade-php .field input,
        .admin-kampus-admin-barang-diterima-edit-blade-php .field textarea {
            min-width: 0 !important;
            max-width: 100% !important;
            box-sizing: border-box !important;
        }

        .admin-kampus-admin-barang-diterima-edit-blade-php .field input:not([type="file"]),
        .admin-kampus-admin-barang-diterima-edit-blade-php .field textarea {
            width: 100% !important;
            font-size: 16px !important;
        }

        .admin-kampus-admin-barang-diterima-edit-blade-php .field input[type="file"] {
            display: block;
            width: 100% !important;
            max-width: 100% !important;
            min-width: 0 !important;
            box-sizing: border-box !important;
        }

        .admin-kampus-admin-barang-diterima-edit-blade-php .existing-photos {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 10px !important;
            width: 100% !important;
            min-width: 0 !important;
        }

        .admin-kampus-admin-barang-diterima-edit-blade-php .existing-photo-item {
            width: 100% !important;
            min-width: 0 !important;
            max-width: 100% !important;
            box-sizing: border-box !important;
        }

        .admin-kampus-admin-barang-diterima-edit-blade-php .existing-photo-image {
            width: 100% !important;
            max-width: 100% !important;
            object-fit: contain !important;
        }

        .admin-kampus-admin-barang-diterima-edit-blade-php .photo-actions {
            gap: 4px !important;
        }

        .admin-kampus-admin-barang-diterima-edit-blade-php .photo-actions .photo-action {
            padding: 5px 2px !important;
            font-size: 11px !important;
        }

        .admin-kampus-admin-barang-diterima-edit-blade-php .actions {
            display: flex !important;
            flex-direction: column !important;
            align-items: stretch !important;
            width: 100% !important;
        }

        .admin-kampus-admin-barang-diterima-edit-blade-php .actions .primary,
        .admin-kampus-admin-barang-diterima-edit-blade-php .actions .btn {
            width: 100% !important;
            min-height: 42px !important;
            box-sizing: border-box !important;
        }

        .admin-kampus-admin-barang-diterima-edit-blade-php .alert-error,
        .admin-kampus-admin-barang-diterima-edit-blade-php .alert-success,
        .admin-kampus-admin-barang-diterima-edit-blade-php .error {
            overflow-wrap: anywhere;
        }
    }

    @media (max-width: 380px) {
        .admin-kampus-admin-barang-diterima-edit-blade-php .edit-panel {
            padding: 11px !important;
        }

        .admin-kampus-admin-barang-diterima-edit-blade-php .existing-photos {
            grid-template-columns: minmax(0, 1fr) !important;
        }
    }

/* RATA KANAN GALERI FOTO EDIT BARANG */
@media (min-width: 801px) {
    .admin-kampus-admin-barang-diterima-edit-blade-php .edit-panel form > .existing-photos {
        justify-content: flex-start !important;
    }
}
/* LAYOUT EDIT ADMIN: FORM KIRI, GALERI FOTO KANAN */
.admin-kampus-admin-barang-diterima-edit-blade-php .edit-panel form {
    display: grid !important;
    grid-template-columns: minmax(0, 1fr) 340px !important;
    column-gap: 12px !important;
    align-items: start !important;
}

.admin-kampus-admin-barang-diterima-edit-blade-php .edit-panel form > .field,
.admin-kampus-admin-barang-diterima-edit-blade-php .edit-panel form > .date-location-grid {
    grid-column: 1 !important;
    min-width: 0 !important;
}

.admin-kampus-admin-barang-diterima-edit-blade-php .edit-panel form > .existing-photos {
    grid-column: 2 !important;
    grid-row: 1 / span 20 !important;
    display: flex !important;
    flex-wrap: wrap !important;
    align-content: flex-start !important;
    align-items: flex-start !important;
    gap: 14px !important;
    margin: 0 !important;
    min-width: 0 !important;
}

.admin-kampus-admin-barang-diterima-edit-blade-php .existing-photo-item {
    display: flex !important;
    flex: 0 0 340px !important;
    flex-direction: column !important;
    align-items: stretch !important;
    gap: 7px !important;
    width: 340px !important;
    min-width: 340px !important;
    max-width: 340px !important;
    padding: 7px !important;
    box-sizing: border-box !important;
}

.admin-kampus-admin-barang-diterima-edit-blade-php .existing-photo-image {
    display: block !important;
    width: 324px !important;
    max-width: 324px !important;
    height: 243px !important;
    object-fit: contain !important;
    background: #f8f6fa !important;
}

.admin-kampus-admin-barang-diterima-edit-blade-php .photo-actions {
    display: flex !important;
    flex-direction: column !important;
    align-items: stretch !important;
    gap: 7px !important;
    width: 324px !important;
    min-width: 324px !important;
}

.admin-kampus-admin-barang-diterima-edit-blade-php .photo-actions .photo-action {
    display: flex !important;
    flex: 0 0 auto !important;
    width: 324px !important;
    max-width: 324px !important;
    min-width: 324px !important;
    min-height: 38px !important;
    height: auto !important;
    box-sizing: border-box !important;
    align-items: center !important;
    justify-content: center !important;
    padding: 8px 12px !important;
    font-size: 12px !important;
    line-height: 1.3 !important;
    white-space: normal !important;
    border-radius: 6px !important;
}

.admin-kampus-admin-barang-diterima-edit-blade-php .photo-actions .photo-primary {
    border: 1px solid #4b2d73 !important;
    background: #4b2d73 !important;
    color: #fff !important;
}

.admin-kampus-admin-barang-diterima-edit-blade-php .photo-actions .photo-primary:disabled {
    border-color: #e2d9eb !important;
    background: #f1edf5 !important;
    color: #49365e !important;
}

.admin-kampus-admin-barang-diterima-edit-blade-php .photo-actions .btn-delete {
    border: 1px solid #b42318 !important;
    background: #b42318 !important;
    color: #fff !important;
}

@media (max-width: 800px) {
    .admin-kampus-admin-barang-diterima-edit-blade-php .edit-panel form {
        grid-template-columns: minmax(0, 1fr) !important;
    }

    .admin-kampus-admin-barang-diterima-edit-blade-php .edit-panel form > .existing-photos {
        grid-column: 1 !important;
        grid-row: auto !important;
        margin-top: 12px !important;
    }

    .admin-kampus-admin-barang-diterima-edit-blade-php .existing-photo-item {
        flex-basis: 276px !important;
    }
}
</style>
@endsection

@section('content')
<div class="admin-kampus-page admin-kampus-admin-barang-diterima-edit-blade-php">
    {{-- BREADCRUMB --}}
    <section class="edit-page">



        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert-error">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert-error">
                <strong>Periksa kembali data yang dimasukkan:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="edit-panel">
            <form
                action="{{ route('admin.barang-diterima.update', $barangTemuan->id_barang) }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf
                @method('PUT')

                @include('admin.barang-diterima._form')
            </form>
        </div>

        {{-- Form pengelolaan foto berada di luar form edit untuk mencegah nested form. --}}
        @foreach ($barangTemuan->foto as $fotoLama)

            <form
                id="hapus-foto-barang-{{ $fotoLama->id_foto }}"
                method="POST"
                action="{{ route('admin.barang-diterima.foto.hapus', ['id' => $barangTemuan->id_barang, 'foto' => $fotoLama->id_foto]) }}"
                style="display:none"
            >
                @csrf
                @method('DELETE')
            </form>

            <form
                id="foto-utama-barang-{{ $fotoLama->id_foto }}"
                method="POST"
                action="{{ route('admin.barang-diterima.foto.utama', ['id' => $barangTemuan->id_barang, 'foto' => $fotoLama->id_foto]) }}"
                style="display:none"
            >
                @csrf
            </form>

        @endforeach

    </section>
</div>
@endsection
