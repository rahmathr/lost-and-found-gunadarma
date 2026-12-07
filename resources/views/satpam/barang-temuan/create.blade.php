@extends('satpam.layouts.app')

@section('title', 'Catat Penerimaan Barang')
@section('heading', 'Catat Penerimaan Barang')

@push('styles')
<style>
    .satpam-index-page {
        width: 100%;
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 !important;
        color: #30283a;
    }

    .satpam-index-page * {
        box-sizing: border-box;
    }

    /* Layout utama */
    .content.satpam-index-page .columns {
        display: grid;
        grid-template-columns: minmax(0, 1.15fr) minmax(280px, .85fr);
        gap: 20px;
        align-items: start;
    }

    /* Panel */
    .satpam-index-page .panel {
        min-width: 0;
        overflow: hidden;
        border: 1px solid #e7e0ef;
        border-radius: 10px;
        background: #fff;
        box-shadow: 0 2px 8px rgba(57, 36, 81, .04);
    }

    .satpam-index-page .panel-header {
        padding: 14px 17px;
        border-bottom: 1px solid #e7e0ef;
        background: #f3eef8;
        color: #392451;
        font-size: 14px;
        font-weight: 700;
    }

    .satpam-index-page .form-body {
        padding: 20px;
    }

    /* Form */
    .satpam-index-page .form-group {
        min-width: 0;
        margin-bottom: 17px;
    }

    .satpam-index-page label {
        display: block;
        margin: 0 0 7px;
        color: #443653;
        font-size: 13px;
        font-weight: 600;
    }

    .satpam-index-page input,
    .satpam-index-page select,
    .satpam-index-page textarea {
        display: block;
        width: 100%;
        max-width: 100%;
        min-width: 0;
        min-height: 40px;
        padding: 10px 12px;
        border: 1px solid #d8cfe2;
        border-radius: 7px;
        background: #fff;
        color: #30283a;
        font-family: Arial, sans-serif;
        font-size: 13px;
        line-height: 1.45;
    }

    .satpam-index-page select {
        cursor: pointer;
    }

    .satpam-index-page textarea {
        min-height: 100px;
        resize: vertical;
    }

    .satpam-index-page input:focus,
    .satpam-index-page select:focus,
    .satpam-index-page textarea:focus {
        outline: 0;
        border-color: #7040a5;
        box-shadow: 0 0 0 3px rgba(112, 64, 165, .12);
    }

    .satpam-index-page .two-columns {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 15px;
    }

    .satpam-index-page .field-error {
        margin-top: 6px;
        color: #b42318;
        font-size: 12px;
        line-height: 1.5;
    }

    .satpam-index-page .field-help {
        display: block;
        margin-top: 7px;
        color: #706879;
        font-size: 12px;
        line-height: 1.5;
    }

    /* Informasi status */
    .satpam-index-page .status-info {
        margin: 0 0 17px;
        padding: 13px 15px;
        border: 1px solid #ead8a2;
        border-radius: 8px;
        background: #fff8e6;
        color: #725516;
        font-size: 13px;
        line-height: 1.6;
    }

    /* Tombol */
    .satpam-index-page .buttons {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
    }

    .satpam-index-page button,
    .satpam-index-page .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 40px;
        padding: 9px 15px;
        border: 1px solid #4b2d73;
        border-radius: 7px;
        background: #4b2d73;
        color: #fff;
        text-decoration: none;
        font-family: Arial, sans-serif;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.2;
        cursor: pointer;
    }

    .satpam-index-page button:hover,
    .satpam-index-page .btn:hover {
        border-color: #62408b;
        background: #62408b;
        color: #fff;
    }

    .satpam-index-page button[type="reset"] {
        border-color: #e2d9eb;
        background: #f1edf5;
        color: #49365e;
    }

    .satpam-index-page button[type="reset"]:hover {
        border-color: #d5c8e2;
        background: #e9e1f0;
        color: #49365e;
    }

    /* Panel informasi */
    .satpam-index-page .information-body {
        padding: 20px;
    }

    .satpam-index-page .information-title {
        margin: 0 0 12px;
        color: #392451;
        font-size: 14px;
        font-weight: 700;
    }

    .satpam-index-page .note {
        margin: 0;
        padding: 17px 18px;
        border: 1px solid #ead8a2;
        border-radius: 8px;
        background: #fff8e6;
        color: #725516;
        font-size: 13px;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    .satpam-index-page .alert {
        margin: 0 0 16px;
        padding: 13px 16px;
        border-radius: 7px;
        font-size: 13px;
        line-height: 1.6;
    }

    .satpam-index-page .alert.success {
        border: 1px solid #bbf7d0;
        background: #ecfdf3;
        color: #166534;
    }

    .satpam-index-page .alert.error {
        border: 1px solid #fecdd3;
        background: #fff1f2;
        color: #9f1239;
    }

    .satpam-index-page .alert ul {
        margin: 7px 0 0;
        padding-left: 20px;
    }

    /* Responsif */
    @media (max-width: 480px) {
        .content.satpam-index-page .columns {
            grid-template-columns: minmax(0, 1fr);
        }
    }

    @media (max-width: 600px) {
        .satpam-index-page .form-body,
        .satpam-index-page .information-body {
            padding: 15px;
        }

        .satpam-index-page .two-columns {
            grid-template-columns: minmax(0, 1fr);
            gap: 0;
        }

        .satpam-index-page .buttons button {
            flex: 1;
        }
    }
    /* Pratinjau foto barang Satpam */
    .satpam-index-page .satpam-foto-preview {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(110px, 1fr));
        gap: 12px;
        margin-top: 14px;
        width: 100%;
    }

    .satpam-index-page .satpam-foto-preview:empty {
        display: none;
    }

    .satpam-index-page .satpam-foto-preview-item {
        position: relative;
        min-width: 0;
        overflow: hidden;
        border: 1px solid #e7e0ef;
        border-radius: 10px;
        background: #f8f6fa;
    }

    .satpam-index-page .satpam-foto-preview-item img {
        display: block;
        width: 100%;
        height: 110px;
        object-fit: cover;
    }

    .satpam-index-page .satpam-foto-preview-name {
        display: block;
        padding: 7px 8px;
        color: #51445f;
        font-size: 11px;
        line-height: 1.4;
        overflow-wrap: anywhere;
    }

    .satpam-index-page .satpam-foto-preview-empty {
        grid-column: 1 / -1;
        padding: 13px;
        border: 1px dashed #cfc4dc;
        border-radius: 9px;
        color: #706879;
        background: #faf9fc;
        font-size: 12px;
        text-align: center;
    }

    @media (max-width: 480px) {
        .satpam-index-page .satpam-foto-preview {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .satpam-index-page .satpam-foto-preview-item img {
            height: 120px;
        }
    }

    /* Panel kanan: preview publik dan informasi penerimaan */
    .satpam-index-page .satpam-side-panels {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        align-content: start;
        gap: 18px;
        min-width: 0;
    }

    .satpam-index-page .public-preview-body {
        padding: 16px;
    }

    .satpam-index-page .public-preview-card {
        overflow: hidden;
        border: 1px solid #e7e0ef;
        border-radius: 9px;
        background: #fff;
    }

    .satpam-index-page .public-preview-photo {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 8px;
        min-height: 190px;
        padding: 8px;
        background: #f7f5f9;
    }


    .satpam-index-page .public-preview-photo.has-multiple {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .satpam-index-page .public-preview-photo img {
        height: 190px;
        object-fit: contain;
        background: #f7f5f9;
    }

    .satpam-index-page .public-preview-photo.has-multiple img {
        height: 145px;
        object-fit: cover;
    }
    .satpam-index-page .public-preview-photo:empty {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .satpam-index-page .public-preview-photo img {
        display: block;
        width: 100%;
        height: 145px;
        border-radius: 6px;
        object-fit: cover;
    }

    .satpam-index-page .public-preview-placeholder {
        grid-column: 1 / -1;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 174px;
        padding: 18px;
        color: #706879;
        font-size: 12px;
        text-align: center;
    }

    .satpam-index-page .public-preview-details {
        padding: 14px;
    }

    .satpam-index-page .public-preview-details h3 {
        margin: 0 0 8px;
        color: #392451;
        font-size: 15px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .satpam-index-page .public-preview-details p {
        margin: 5px 0;
        color: #706879;
        font-size: 12px;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    @media (max-width: 900px) {
        .satpam-index-page .satpam-side-panels {
            grid-template-columns: minmax(0, 1fr);
        }

        .satpam-index-page .public-preview-photo {
            min-height: 160px;
        }
    }


    /* FIX GRID UTAMA SATPAM */
    .content.satpam-index-page .columns {
        display: grid !important;
        grid-template-columns: minmax(0, 1.15fr) minmax(0, .85fr) !important;
        gap: 20px !important;
        align-items: start !important;
        width: 100%;
    }

    @media (max-width: 480px) {
        .content.satpam-index-page .columns {
            grid-template-columns: minmax(0, 1fr) !important;
        }
    }

    /* FIX FOTO PREVIEW UTUH SATPAM */
    .satpam-index-page .public-preview-photo {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        justify-content: center;
        width: 100%;
        min-width: 0;
        overflow: hidden;
    }

    .satpam-index-page .public-preview-photo img {
        display: block;
        width: 100% !important;
        height: auto !important;
        max-height: 320px;
        min-width: 0;
        object-fit: contain !important;
        object-position: center;
        border-radius: 6px;
    }

    .satpam-index-page .public-preview-photo.has-multiple {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        align-items: start;
    }

    .satpam-index-page .public-preview-photo.has-multiple img {
        width: 100% !important;
        height: 150px !important;
        object-fit: contain !important;
    }

    .satpam-index-page .public-preview-photo * {
        max-width: 100%;
        overflow-wrap: anywhere;
    }

</style>
@endpush

@section('content')
<div class="content satpam-index-page">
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
            <strong>Periksa kembali data berikut:</strong>

            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="columns">

        {{-- FORM PENERIMAAN --}}
        <section class="panel">

            <div class="panel-header">
                Catatan Penerimaan Sementara
            </div>

            <div class="form-body">

                <form
                    action="{{ route('satpam.barang-temuan.store') }}"
                    method="POST"
                    enctype="multipart/form-data"
                >
                    @csrf

                    {{-- Nama barang --}}
                    <div class="form-group">
                        <label for="nama_publik">
                            Nama / Jenis Barang *
                        </label>

                        <input
                            type="text"
                            name="nama_publik"
                            id="nama_publik"
                            value="{{ old('nama_publik') }}"
                            maxlength="150"
                            placeholder="Mis. Flashdisk hitam"
                            required
                        >

                        @error('nama_publik')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Kategori --}}
                    <div class="form-group">
                        <label for="kategori">Kategori *</label>

                        <select name="kategori" id="kategori" required>
                            <option value="">Pilih kategori</option>

                            @foreach (config('kategori_barang') as $kategori)
                                <option
                                    value="{{ $kategori }}"
                                    @selected(old('kategori') === $kategori)
                                >
                                    {{ $kategori }}
                                </option>
                            @endforeach
                        </select>

                        @error('kategori')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Deskripsi --}}
                    <div class="form-group">
                        <label for="deskripsi_publik">
                            Deskripsi Singkat *
                        </label>

                        <textarea
                            name="deskripsi_publik"
                            id="deskripsi_publik"
                            required
                            placeholder="Warna, merek, kondisi..."
                        >{{ old('deskripsi_publik') }}</textarea>

                        @error('deskripsi_publik')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Tanggal dan lokasi --}}
                    <div class="two-columns">

                        <div class="form-group">
                            <label for="tanggal_ditemukan">
                                Tanggal Ditemukan *
                            </label>

                            <input
                                type="date"
                                name="tanggal_ditemukan"
                                id="tanggal_ditemukan"
                                value="{{ old('tanggal_ditemukan') }}"
                                required
                            >

                            @error('tanggal_ditemukan')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="lokasi_ditemukan">
                                Lokasi Ditemukan *
                            </label>

                            <input
                                type="text"
                                name="lokasi_ditemukan"
                                id="lokasi_ditemukan"
                                value="{{ old('lokasi_ditemukan') }}"
                                maxlength="180"
                                placeholder="Mis. Kantin"
                                required
                            >

                            @error('lokasi_ditemukan')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    {{-- Foto --}}
                    <div class="form-group">
                        <label for="foto">
                            Foto Barang (maksimal 4 foto, masing-masing 5 MB)
                        </label>

                        <input
                            type="file"
                            name="foto[]"
                            id="foto"
                            accept="image/jpeg,image/png,image/webp"
                            multiple
                        >


                        <small class="field-help">

                            Format JPG, PNG, atau WebP. Foto boleh dikosongkan.
                        </small>

                        @error('foto')
                            <div class="field-error">{{ $message }}</div>
                        @enderror

                        @error('foto.*')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Status otomatis --}}
                    <div class="status-info">
                        Status otomatis: <strong>Diterima Satpam</strong>
                    </div>

                    {{-- Tombol --}}
                    <div class="buttons">

                        <button type="submit" class="primary">
                            Simpan Catatan Penerimaan
                        </button>

                        <button type="reset">
                            Atur Ulang
                        </button>

                    </div>

                </form>

            </div>
        </section>

        {{-- PANEL KANAN --}}
        <div class="satpam-side-panels">

            {{-- PRATINJAU TAMPILAN PUBLIK --}}
            <section class="panel">
                <div class="panel-header">
                    Pratinjau Tampilan Publik
                </div>

                <div class="public-preview-body">
                    <div class="public-preview-card">
                        <div
                            id="satpam-foto-preview"
                            class="public-preview-photo"
                            aria-live="polite"
                        >
                            <div class="public-preview-placeholder">
                                Foto Barang akan tampil di sini setelah dipilih.
                            </div>
                        </div>

                        <div class="public-preview-details">
                            <h3 id="satpam-preview-name">Nama Barang</h3>
                            <p id="satpam-preview-category">Kategori</p>
                            <p id="satpam-preview-location">Lokasi belum diisi</p>
                            <p id="satpam-preview-date">Ditemukan: Tanggal belum diisi</p>
                        </div>
                    </div>
                </div>
            </section>

            {{-- INFORMASI PENERIMAAN --}}
            <section class="panel">
                <div class="panel-header">
                    Informasi Penerimaan
                </div>

                <div class="information-body">
                    <h3 class="information-title">
                        Ketentuan Penerimaan Barang
                    </h3>

                    <div class="note">
                        Barang fisik disimpan sementara di pos keamanan
                        sampai diproses Admin. Tanggal yang ditampilkan
                        merupakan tanggal ditemukan, bukan jam penerimaan.
                    </div>
                </div>
            </section>

        </div>

    </div>

</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const fotoInput = document.getElementById('foto');
    const fotoPreview = document.getElementById('satpam-foto-preview');
    const form = fotoInput ? fotoInput.closest('form') : null;

    if (!fotoInput || !fotoPreview) {
        return;
    }

    let previewUrls = [];

    function clearPreviewUrls() {
        previewUrls.forEach(function (url) {
            URL.revokeObjectURL(url);
        });

        previewUrls = [];
    }

    function showPlaceholder(message) {
        fotoPreview.classList.remove('has-multiple');
        fotoPreview.replaceChildren();

        const placeholder = document.createElement('div');
        placeholder.className = 'satpam-foto-preview-empty';
        placeholder.textContent = message;

        fotoPreview.appendChild(placeholder);
    }

    function updatePhotoPreview() {
        clearPreviewUrls();
        fotoPreview.replaceChildren();

        const files = Array.from(fotoInput.files || []);
        fotoPreview.classList.toggle('has-multiple', files.length > 1);

        if (files.length === 0) {
            showPlaceholder('Pratinjau foto akan tampil di sini setelah dipilih.');
            return;
        }

        if (files.length > 4) {
            fotoInput.value = '';
            showPlaceholder('Belum ada foto yang dipilih.');
            window.LFModal.alert('Maksimal 4 foto yang dapat dipilih.');
            return;
        }

        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        const invalidFile = files.find(function (file) {
            return !allowedTypes.includes(file.type) ||
                file.size > 5 * 1024 * 1024;
        });

        if (invalidFile) {
            fotoInput.value = '';
            showPlaceholder('Belum ada foto yang dipilih.');

            if (!allowedTypes.includes(invalidFile.type)) {
                window.LFModal.alert('Format foto harus JPG, PNG, atau WebP.');
            } else {
                window.LFModal.alert('Ukuran setiap foto maksimal 5 MB.');
            }

            return;
        }

        files.forEach(function (file, index) {
            const url = URL.createObjectURL(file);
            previewUrls.push(url);

            const item = document.createElement('div');
            item.className = 'satpam-foto-preview-item';

            const image = document.createElement('img');
            image.src = url;
            image.alt = 'Pratinjau foto barang ' + (index + 1);
            image.title = file.name;

            const name = document.createElement('span');
            name.className = 'satpam-foto-preview-name';
            name.textContent = 'Foto ' + (index + 1) + ': ' + file.name;

            item.appendChild(image);
            item.appendChild(name);
            fotoPreview.appendChild(item);
        });
    }

    const previewName = document.getElementById('satpam-preview-name');
    const previewCategory = document.getElementById('satpam-preview-category');
    const previewLocation = document.getElementById('satpam-preview-location');
    const previewDate = document.getElementById('satpam-preview-date');

    function updatePublicPreview() {
        const nama = document.getElementById('nama_publik');
        const kategori = document.getElementById('kategori');
        const lokasi = document.getElementById('lokasi_ditemukan');
        const tanggal = document.getElementById('tanggal_ditemukan');

        if (previewName && nama) {
            previewName.textContent = nama.value.trim() || 'Nama Barang';
        }

        if (previewCategory && kategori) {
            previewCategory.textContent = kategori.value || 'Kategori';
        }

        if (previewLocation && lokasi) {
            previewLocation.textContent =
                lokasi.value.trim() || 'Lokasi belum diisi';
        }

        if (previewDate && tanggal) {
            if (tanggal.value) {
                const date = new Date(tanggal.value + 'T00:00:00');

                previewDate.textContent = 'Ditemukan: ' +
                    date.toLocaleDateString('id-ID', {
                        day: '2-digit',
                        month: 'short',
                        year: 'numeric'
                    });
            } else {
                previewDate.textContent = 'Ditemukan: Tanggal belum diisi';
            }
        }
    }

    ['nama_publik', 'kategori', 'lokasi_ditemukan', 'tanggal_ditemukan']
        .forEach(function (id) {
            const field = document.getElementById(id);

            if (field) {
                field.addEventListener('input', updatePublicPreview);
                field.addEventListener('change', updatePublicPreview);
            }
        });

    updatePublicPreview();
    fotoInput.addEventListener('change', updatePhotoPreview);

    if (form) {
        form.addEventListener('reset', function () {
            window.setTimeout(function () {
                clearPreviewUrls();
                showPlaceholder('Pratinjau foto akan tampil di sini setelah dipilih.');
            }, 0);
        });
    }

    window.addEventListener('beforeunload', clearPreviewUrls);
});
</script>
@endsection
