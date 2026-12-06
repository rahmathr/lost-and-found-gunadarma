<style>
.satpam-form-page .satpam-field {
    margin-bottom: 17px;
}

.satpam-form-page .satpam-field > small {
    display: block;
    margin-top: 6px;
    color: #756d7d;
    font-size: 12px;
    line-height: 1.5;
}

.satpam-form-page .satpam-field .field-error {
    display: block;
    margin-top: 6px;
    color: #b42318;
    font-size: 12px;
    line-height: 1.45;
}

.satpam-form-page .satpam-photo-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 12px;
}

.satpam-form-page .satpam-photo-item {
    display: flex;
    flex-direction: column;
    align-items: stretch;
    gap: 7px;
    width: 120px;
    min-width: 0;
}

.satpam-form-page .satpam-photo-item img {
    display: block;
    width: 120px;
    height: 90px;
    object-fit: cover;
    border: 1px solid #e1d6ec;
    border-radius: 7px;
}

.satpam-form-page .satpam-photo-item .satpam-action {
    width: 100%;
    min-height: 34px;
    padding: 7px 8px;
    font-size: 12px;
    white-space: normal;
}

.satpam-form-page .satpam-photo-label {
    color: #49365e;
    font-size: 11px;
    font-weight: 600;
    text-align: center;
}

.satpam-form-page .satpam-form-actions {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 9px;
    margin-top: 20px;
}

/* PENGELOLAAN FOTO BARANG */
.satpam-form-page .satpam-photo-grid {
    display: flex;
    flex-wrap: wrap;
    align-items: flex-start;
    gap: 16px;
    margin-top: 12px;
}

.satpam-form-page .satpam-photo-item {
    display: flex;
    flex-direction: column;
    align-items: stretch;
    gap: 7px;
    width: 260px;
    min-width: 260px;
    max-width: 260px;
}

.satpam-form-page .satpam-photo-item img {
    display: block;
    width: 260px !important;
    max-width: 260px !important;
    height: 195px !important;
    object-fit: contain !important;
    background: #f8f6fa;
    border: 1px solid #e1d6ec;
    border-radius: 8px;
}

.satpam-form-page .satpam-photo-item .satpam-action {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    box-sizing: border-box !important;
    width: 260px !important;
    max-width: 260px !important;
    min-height: 38px !important;
    padding: 8px 12px !important;
    font-size: 12px !important;
    line-height: 1.3 !important;
    text-align: center !important;
    white-space: normal !important;
    border-radius: 6px !important;
}

.satpam-form-page .satpam-photo-item .satpam-photo-label {
    color: #49365e;
    font-size: 12px;
    font-weight: 600;
    text-align: center;
}</style>

<div class="satpam-field">
    <label for="nama_publik">Nama Barang</label>

    <input
        type="text"
        name="nama_publik"
        id="nama_publik"
        value="{{ old('nama_publik', $barangTemuan->nama_publik ?? '') }}"
        maxlength="150"
        required
    >

    @error('nama_publik')
        <small class="field-error">{{ $message }}</small>
    @enderror
</div>

<div class="satpam-field">
    <label for="kategori">Kategori Barang</label>

    <select name="kategori" id="kategori" required>
        <option value="">Pilih kategori</option>
        @foreach (config('kategori_barang') as $kategori)
            <option value="{{ $kategori }}" @selected(old('kategori', $barangTemuan->kategori ?? '') === $kategori)>
                {{ $kategori }}
            </option>
        @endforeach
@if (
    !empty($barangTemuan?->kategori) &&
    !in_array($barangTemuan->kategori, config('kategori_barang', []), true)
)
    <option
        value="{{ $barangTemuan->kategori }}"
        @selected(old('kategori', $barangTemuan->kategori) === $barangTemuan->kategori)
    >
        {{ $barangTemuan->kategori }} (Kategori lama)
    </option>
@endif
    </select>

    @error('kategori')
        <small class="field-error">{{ $message }}</small>
    @enderror
</div>

<div class="satpam-field">
    <label for="deskripsi_publik">Deskripsi Barang</label>

    <textarea
        name="deskripsi_publik"
        id="deskripsi_publik"
        rows="4"
        required
    >{{ old('deskripsi_publik', $barangTemuan->deskripsi_publik ?? '') }}</textarea>

    @error('deskripsi_publik')
        <small class="field-error">{{ $message }}</small>
    @enderror
</div>

<div class="satpam-field">
    <label for="tanggal_ditemukan">Tanggal Ditemukan</label>

    <input
        type="date"
        name="tanggal_ditemukan"
        id="tanggal_ditemukan"
        value="{{ old('tanggal_ditemukan', isset($barangTemuan) ? $barangTemuan->tanggal_ditemukan->format('Y-m-d') : '') }}"
        required
    >

    @error('tanggal_ditemukan')
        <small class="field-error">{{ $message }}</small>
    @enderror
</div>

<div class="satpam-field">
    <label for="lokasi_ditemukan">Lokasi Ditemukan</label>

    <input
        type="text"
        name="lokasi_ditemukan"
        id="lokasi_ditemukan"
        value="{{ old('lokasi_ditemukan', $barangTemuan->lokasi_ditemukan ?? '') }}"
        maxlength="180"
        required
    >

    @error('lokasi_ditemukan')
        <small class="field-error">{{ $message }}</small>
    @enderror
</div>

<div class="satpam-field">
    <div class="satpam-photo-upload">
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

        <small>
            Format JPG, PNG, atau WebP. Foto yang sudah ada tidak akan dihapus saat menambah foto baru.
        </small>

        @error('foto')
            <small class="field-error">{{ $message }}</small>
        @enderror
    </div>

    @if(isset($barangTemuan) && $barangTemuan->foto->isNotEmpty())
        <div class="satpam-photo-grid">
            @foreach($barangTemuan->foto as $fotoLama)
                <div class="satpam-photo-item">
                    <img
                        src="{{ app(\App\Services\FileStorageService::class)->url($fotoLama->path_foto) }}"
                        alt="Foto barang"
                    >

                    @if($fotoLama->is_utama)
                        <span class="satpam-photo-label">Foto utama</span>
                    @endif

                    <button
                        type="submit"
                        form="foto-utama-barang-{{ $fotoLama->id_foto }}"
                        class="satpam-action satpam-action-secondary" style="background:#4b2e70!important;border:1px solid #4b2e70!important;color:#fff!important;"
                    >
                        Jadikan utama
                    </button>

                    <button
                        type="submit"
                        form="hapus-foto-barang-{{ $fotoLama->id_foto }}"
                        class="satpam-action satpam-action-danger" style="background:#b42318!important;border:1px solid #b42318!important;color:#fff!important;"
                        onclick="return confirm('Hapus foto ini saja? Data barang tidak akan dihapus.')"
                    >
                        Hapus Foto
                    </button>
                </div>
            @endforeach
        </div>
    @endif
</div>
<div class="satpam-form-actions">

    <button
        type="submit"
        class="satpam-action satpam-action-primary"
    >
        {{ isset($barangTemuan) ? 'Perbarui' : 'Simpan Barang Temuan' }}
    </button>

    <a
        href="{{ route('satpam.barang-temuan.index') }}"
        class="satpam-action satpam-action-secondary" style="background:#4b2e70!important;border:1px solid #4b2e70!important;color:#fff!important;"
    >
        Batal
    </a>

</div>
