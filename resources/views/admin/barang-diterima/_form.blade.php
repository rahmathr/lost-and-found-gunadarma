<div class="field">
    <label for="sumber_penerimaan">Sumber Penerimaan (Otomatis)</label>

    <input
        type="text"
        id="sumber_penerimaan"
        value="Langsung - Admin Kampus yang sedang login"
        readonly
    >

    <small style="color:#777;">
        Sistem mencatat identitas Admin berdasarkan akun yang sedang login.
    </small>
</div>

<div class="field">
    <label for="nama_publik">Nama Publik Barang *</label>

    <input
        type="text"
        id="nama_publik"
        name="nama_publik"
        value="{{ old('nama_publik', $barangTemuan->nama_publik ?? '') }}"
        maxlength="150"
        placeholder="Mis. Flashdisk 32GB"
        required
    >

    @error('nama_publik')
        <div class="error">{{ $message }}</div>
    @enderror
</div>

<div class="field">
    <label for="kategori">Kategori *</label>

    <select id="kategori" name="kategori" required>
        <option value="">Pilih kategori</option>
        @foreach (config('kategori_barang') as $kategori)
            <option
                value="{{ $kategori }}"
                @selected(old('kategori', $barangTemuan->kategori ?? '') === $kategori)
            >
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
        <div class="error">{{ $message }}</div>
    @enderror
</div>

<div class="field">
    <label for="deskripsi_publik">Deskripsi Publik *</label>

    <textarea
        id="deskripsi_publik"
        name="deskripsi_publik"
        maxlength="1000"
        placeholder="Deskripsi umum tanpa membocorkan ciri khusus..."
        required
    >{{ old('deskripsi_publik', $barangTemuan->deskripsi_publik ?? '') }}</textarea>

    @error('deskripsi_publik')
        <div class="error">{{ $message }}</div>
    @enderror
</div>

<div class="date-location-grid">

    <div class="field">
        <label for="tanggal_ditemukan">Tanggal Ditemukan *</label>

        <input
            type="date"
            id="tanggal_ditemukan"
            name="tanggal_ditemukan"
            value="{{ old('tanggal_ditemukan', isset($barangTemuan) && $barangTemuan->tanggal_ditemukan ? \Carbon\Carbon::parse($barangTemuan->tanggal_ditemukan)->format('Y-m-d') : '') }}"
            required
        >

        @error('tanggal_ditemukan')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>

    <div class="field">
        <label for="lokasi_ditemukan">Lokasi Ditemukan *</label>

        <input
            type="text"
            id="lokasi_ditemukan"
            name="lokasi_ditemukan"
            value="{{ old('lokasi_ditemukan', $barangTemuan->lokasi_ditemukan ?? '') }}"
            maxlength="180"
            placeholder="Mis. Kantin"
            required
        >

        @error('lokasi_ditemukan')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>

</div>

<div class="field photo-upload-field">
    <label for="foto">Foto Barang (maksimal 4 foto, masing-masing 5 MB)</label>

    <input
        type="file"
        id="foto"
        name="foto[]"
        accept="image/jpeg,image/png,image/webp"
        multiple
    >

    <small style="display:block;color:#666;margin-top:5px;">
        Format JPG, PNG, atau WebP. Foto yang sudah ada tetap dipertahankan.
    </small>

    @error('foto')
        <div class="error">{{ $message }}</div>
    @enderror
</div>

@if(isset($barangTemuan) && $barangTemuan->foto->isNotEmpty())
    <div class="existing-photos">
        @foreach($barangTemuan->foto as $fotoLama)
            <div class="existing-photo-item">
                <img
                    src="{{ app(\App\Services\FileStorageService::class)->url($fotoLama->path_foto) }}"
                    alt="Foto barang"
                    class="existing-photo-image"
                >

                @if($fotoLama->is_utama)
                    <small class="main-photo-label">Foto utama</small>
                @else
                    <small class="main-photo-label">Foto barang</small>
                @endif

                <div class="photo-actions">
                    <button
                        type="submit"
                        form="foto-utama-barang-{{ $fotoLama->id_foto }}"
                        class="photo-action photo-primary"
                        style="background:#4b2e70!important;border:1px solid #4b2e70!important;color:#fff!important;"
                    >
                        Jadikan Utama
                    </button>

                    <button
                        type="submit"
                        form="hapus-foto-barang-{{ $fotoLama->id_foto }}"
                        class="photo-action btn-delete"
                        style="background:#b42318!important;border:1px solid #b42318!important;color:#fff!important;"
                        onclick="return confirm('Hapus foto ini saja? Data barang tidak akan dihapus.')"
                    >
                        Hapus Foto
                    </button>
                </div>
            </div>
        @endforeach
    </div>
@endif
<div class="actions">
    <button type="submit" class="primary">
        Simpan Barang
    </button>

    <a href="{{ route('admin.barang-diterima.index') }}" class="btn">
        Batal
    </a>
</div>
