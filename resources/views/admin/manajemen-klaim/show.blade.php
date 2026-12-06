@extends('admin.layouts.app')

@section('title', 'Detail Verifikasi Klaim')
@section('heading', 'Detail Verifikasi Klaim')


@section('pageStyles')
<style>
    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-detail {
        width: 100%;
        min-width: 0;
        color: #30283a;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 14px;
    }

    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-detail .claim-back-row {
        margin: 0 0 18px;
    }

    /* Tombol kembali */
    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-detail .claim-back {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 40px;
        padding: 9px 15px;
        border: 1px solid #e2d9eb;
        border-radius: 7px;
        background: #f1edf5;
        color: #49365e;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        transition: background-color .18s ease;
    }

    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-detail .claim-back:hover {
        background: #e8e0ef;
    }

    /* Grid */
    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-detail .claim-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
        align-items: start;
    }

    /* Panel */
    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-detail .claim-panel {
        min-width: 0;
        overflow: hidden;
        margin: 0;
        border: 1px solid #eee8f2;
        border-radius: 10px;
        background: #fff;
        box-shadow: 0 2px 8px rgba(35, 22, 49, .05);
    }

    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-detail .claim-panel-title {
        padding: 14px 17px;
        border-bottom: 1px solid #e5ddeb;
        background: #f0eaf6;
        color: #392451;
        font-size: 15px;
        font-weight: 700;
    }

    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-detail .claim-panel-body {
        padding: 17px;
        font-size: 14px;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    /* Detail informasi */
    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-detail .claim-detail-row {
        padding: 0 0 12px;
        margin: 0 0 12px;
        border-bottom: 1px solid #eee9f2;
    }

    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-detail .claim-detail-row:last-child {
        padding-bottom: 0;
        margin-bottom: 0;
        border-bottom: 0;
    }

    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-detail .claim-label {
        display: block;
        margin: 0 0 5px;
        color: #49365e;
        font-weight: 700;
    }

    /* Keterangan privat */
    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-detail .claim-private-note {
        min-height: 110px;
        padding: 13px;
        border: 1px solid #e2dce8;
        border-radius: 7px;
        background: #faf8fc;
        color: #49365e;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }

    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-detail .claim-muted {
        color: #756d7d;
        font-size: 12px;
        line-height: 1.6;
    }

    /* Status klaim */
    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-detail .claim-current-status {
        display: inline-flex;
        align-items: center;
        max-width: 100%;
        padding: 6px 10px;
        border: 1px solid #e5b83b;
        border-radius: 6px;
        background: #fff3cd;
        color: #805b00;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.4;
        white-space: normal;
    }

    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-detail .claim-current-status.status-approved {
        border-color: #8bc99c;
        background: #e2f5e8;
        color: #21653a;
    }

    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-detail .claim-current-status.status-rejected {
        border-color: #e6a09b;
        background: #fde8e7;
        color: #9b3029;
    }

    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-detail .claim-current-status.status-pending {
        border-color: #f2c14e;
        background: #fff3cd;
        color: #805b00;
    }

    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-detail .claim-current-status.status-other {
        border-color: #d5c8e1;
        background: #f1edf5;
        color: #49365e;
    }

    /* Tombol umum */
    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-detail .btn,
    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-detail .claim-action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 40px;
        padding: 9px 15px;
        border: 1px solid #e2d9eb;
        border-radius: 7px;
        background: #f1edf5;
        color: #49365e;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 14px;
        font-weight: 600;
        line-height: 1.3;
        text-align: center;
        text-decoration: none;
        cursor: pointer;
        transition: background-color .18s ease,
                    border-color .18s ease,
                    color .18s ease;
    }

    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-detail .btn:hover {
        background: #e8e0ef;
        border-color: #d5c8e1;
    }

    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-detail .btn.primary,
    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-detail .claim-action-primary {
        border-color: #4b2d73;
        background: #4b2d73;
        color: #fff;
    }

    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-detail .btn.primary:hover,
    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-detail .claim-action-primary:hover {
        border-color: #62408b;
        background: #62408b;
        color: #fff;
    }

    /* Minta bukti tambahan */
    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-detail .claim-action-warning {
        border-color: #9a641b;
        background: #9a641b;
        color: #fff;
    }

    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-detail .claim-action-warning:hover {
        border-color: #805116;
        background: #805116;
        color: #fff;
    }

    /* Tolak klaim */
    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-detail .claim-action-danger {
        border-color: #b42318;
        background: #b42318;
        color: #fff;
    }

    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-detail .claim-action-danger:hover {
        border-color: #941f16;
        background: #941f16;
        color: #fff;
    }

    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-detail .btn:focus-visible,
    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-detail .claim-action-btn:focus-visible {
        outline: 3px solid rgba(98, 64, 139, .25);
        outline-offset: 2px;
    }

    /* Pilihan keputusan */
    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-detail .claim-decision-option {
        display: flex !important;
        align-items: center;
        gap: 12px;
        min-height: 58px;
        padding: 12px 14px;
        margin: 0 0 9px;
        border: 1px solid #ddd5e6;
        border-radius: 8px;
        background: #fff;
        color: #392451;
        font-weight: 600;
        cursor: pointer;
        transition: background-color .15s ease, border-color .15s ease;
    }

    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-detail .claim-decision-option:hover {
        border-color: #bda8d2;
        background: #f8f4fb;
    }

    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-detail .claim-decision-option input[type="radio"] {
        display: inline-block !important;
        flex: 0 0 18px;
        width: 18px !important;
        min-width: 18px;
        height: 18px !important;
        min-height: 18px !important;
        margin: 0 !important;
        padding: 0 !important;
        accent-color: #4b2d73;
        cursor: pointer;
    }

    /* Form keputusan */
    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-detail .claim-decision-form {
        display: none;
        margin-top: 15px;
    }

    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-detail .claim-decision-form.active {
        display: block;
    }

    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-detail .claim-decision-form label:not(.claim-decision-option) {
        display: block;
        margin: 0 0 7px;
        color: #392451;
        font-weight: 600;
    }

    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-detail .claim-decision-form textarea {
        display: block;
        width: 100%;
        min-height: 105px;
        padding: 11px 12px;
        border: 1px solid #d4cadd;
        border-radius: 7px;
        resize: vertical;
        background: #fff;
        color: #30283a;
        font: 14px/1.5 Arial, Helvetica, sans-serif;
    }

    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-detail .claim-decision-form textarea:focus {
        outline: none;
        border-color: #7040a5;
        box-shadow: 0 0 0 3px rgba(112, 64, 165, .12);
    }

    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-detail .claim-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
        margin-top: 13px;
    }

    /* Notifikasi */
    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-detail .claim-message {
        padding: 12px 14px;
        margin: 0 0 15px;
        border: 1px solid transparent;
        border-radius: 7px;
        line-height: 1.5;
    }

    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-detail .claim-message.success {
        border-color: #a7e7bc;
        background: #dcfce7;
        color: #166534;
    }

    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-detail .claim-message.error {
        border-color: #fecaca;
        background: #fee2e2;
        color: #991b1b;
    }

    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-detail .claim-message ul {
        padding-left: 20px;
        margin: 8px 0 0;
    }

    /* Responsif */
    @media (max-width: 850px) {
        .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-detail .claim-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 650px) {
        .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-detail .claim-panel-body {
            padding: 13px;
        }

        .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-detail .claim-actions {
            align-items: stretch;
        }

        .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-detail .claim-action-btn {
            width: 100%;
        }
    }

/* FIX MOBILE DETAIL VERIFIKASI KLAIM ADMIN */
@media (max-width: 650px) {
    .admin-kampus-admin-manajemen-klaim-show-blade-php,
    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-detail,
    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-grid {
        width: 100%;
        min-width: 0;
        max-width: 100%;
        box-sizing: border-box;
    }

    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-grid {
        grid-template-columns: minmax(0, 1fr);
        gap: 14px;
    }

    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-panel {
        width: 100%;
        min-width: 0;
        max-width: 100%;
        box-sizing: border-box;
    }

    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-panel-body {
        min-width: 0;
        overflow-wrap: anywhere;
        box-sizing: border-box;
    }

    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-back {
        max-width: 100%;
        white-space: normal;
        text-align: center;
        overflow-wrap: anywhere;
        box-sizing: border-box;
    }

    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-private-note {
        width: 100%;
        min-width: 0;
        max-width: 100%;
        box-sizing: border-box;
        overflow-wrap: anywhere;
    }

    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-decision-option {
        width: 100%;
        min-width: 0;
        box-sizing: border-box;
        overflow-wrap: anywhere;
    }

    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-decision-form,
    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-decision-form textarea {
        width: 100%;
        min-width: 0;
        max-width: 100%;
        box-sizing: border-box;
    }

    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-actions {
        width: 100%;
        min-width: 0;
        flex-direction: column;
        align-items: stretch;
    }

    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-action-btn {
        width: 100%;
        min-width: 0;
        max-width: 100%;
        box-sizing: border-box;
        white-space: normal;
        overflow-wrap: anywhere;
    }

    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-message {
        max-width: 100%;
        box-sizing: border-box;
        overflow-wrap: anywhere;
    }
}

@media (max-width: 380px) {
    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-panel-title {
        padding: 12px;
        font-size: 14px;
    }

    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-panel-body {
        padding: 12px;
    }

    .admin-kampus-admin-manajemen-klaim-show-blade-php .claim-decision-option {
        padding: 11px;
        gap: 9px;
    }
}
</style>
@endsection

@section('content')
<div class="admin-kampus-page admin-kampus-admin-manajemen-klaim-show-blade-php">
    <section class="claim-detail">
    {{-- BREADCRUMB --}}
    {{-- NOTIFIKASI BERHASIL --}}
        @if(session('success'))
            <div class="claim-message success">
                {{ session('success') }}
            </div>
        @endif

        {{-- NOTIFIKASI ERROR --}}
        @if(session('error'))
            <div class="claim-message error">
                {{ session('error') }}
            </div>
        @endif

        {{-- VALIDASI FORM --}}
        @if($errors->any())
            <div class="claim-message error">
                <strong>Periksa kembali data:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- TOMBOL KEMBALI --}}
        <p class="claim-back-row">
            <a href="{{ route('admin.manajemen-klaim.index') }}" class="claim-back">
                Kembali ke Daftar Klaim
            </a>
        </p>

        <div class="claim-grid">

            {{-- =====================================
                 DATA BARANG
            ====================================== --}}
            <div class="claim-panel">
                <div class="claim-panel-title">
                    Data Barang (Publik)
                </div>

                <div class="claim-panel-body">

                    <div class="claim-detail-row">
                        <span class="claim-label">Nama Barang</span>
                        {{ $klaim->barangDitemukan->nama_publik ?? '-' }}
                    </div>

                    <div class="claim-detail-row">
                        <span class="claim-label">Kategori</span>
                        {{ $klaim->barangDitemukan->kategori ?? '-' }}
                    </div>

                    <div class="claim-detail-row">
                        <span class="claim-label">Deskripsi</span>
                        {{ $klaim->barangDitemukan->deskripsi_publik ?? '-' }}
                    </div>

                    <div class="claim-detail-row">
                        <span class="claim-label">Tanggal Ditemukan</span>
                        {{ $klaim->barangDitemukan->tanggal_ditemukan
                            ? \Carbon\Carbon::parse($klaim->barangDitemukan->tanggal_ditemukan)->format('d M Y')
                            : '-' }}
                    </div>

                    <div class="claim-detail-row">
                        <span class="claim-label">Lokasi Ditemukan</span>
                        {{ $klaim->barangDitemukan->lokasi_ditemukan ?? '-' }}
                    </div>

                    <div class="claim-detail-row">
                        <span class="claim-label">Kampus</span>
                        {{ $klaim->barangDitemukan->kampus->nama_kampus ?? '-' }}
                    </div>

                </div>
            </div>

            {{-- =====================================
                 DATA PELAPOR
            ====================================== --}}
            <div class="claim-panel">
                <div class="claim-panel-title">
                    Data Pelapor
                </div>

                <div class="claim-panel-body">

                    <div class="claim-detail-row">
                        <span class="claim-label">Nama</span>
                        {{ $klaim->pelaporKehilangan->nama ?? '-' }}
                    </div>

                    <div class="claim-detail-row">
                        <span class="claim-label">Email</span>
                        {{ $klaim->pelaporKehilangan->email ?? '-' }}
                    </div>

                    <div class="claim-detail-row">
                        <span class="claim-label">Tanggal Klaim</span>
                        {{ $klaim->tanggal_klaim
                            ? $klaim->tanggal_klaim->format('d M Y H:i')
                            : '-' }}
                    </div>

                    <div class="claim-detail-row">
                        <span class="claim-label">Status Klaim</span>

                        <span class="claim-current-status {{ match ($klaim->status) {
                            'Disetujui', 'Diserahkan' => 'status-approved',
                            'Ditolak' => 'status-rejected',
                            'Menunggu Verifikasi' => 'status-pending',
                            default => 'status-other',
                        } }}">
                            {{ $klaim->status }}
                        </span>
                    </div>

                </div>
            </div>

            {{-- =====================================
                 KETERANGAN PRIVAT
            ====================================== --}}
            <div class="claim-panel">
                <div class="claim-panel-title">
                    Keterangan Privat dari Pelapor
                </div>

                <div class="claim-panel-body">
                    <div class="claim-private-note">{{ $klaim->keterangan_privat ?: 'Pelapor tidak memberikan keterangan.' }}</div>

                    <p class="claim-muted">
                        Informasi ini hanya untuk pemeriksaan Admin dan tidak ditampilkan kepada publik.
                    </p>
                </div>
            </div>

            {{-- =====================================
                 BUKTI TAMBAHAN
            ====================================== --}}
            <div class="claim-panel">
                <div class="claim-panel-title">
                    Bukti Tambahan dari Pelapor
                </div>

                <div class="claim-panel-body">
                    @if($klaim->bukti_tambahan)
                        <p>
                            Bukti tambahan telah dikirim oleh Pelapor.
                        </p>

                        <a
                            class="btn primary"
                            href="{{ route('admin.manajemen-klaim.bukti', $klaim->id_klaim) }}"
                        >
                            Unduh Bukti Tambahan
                        </a>
                    @else
                        <p class="claim-muted">
                            Belum ada file bukti tambahan yang dikirim.
                        </p>
                    @endif
                </div>
            </div>

            {{-- =====================================
                 KEPUTUSAN VERIFIKASI
            ====================================== --}}
            <div class="claim-panel">
                <div class="claim-panel-title">
                    Keputusan Verifikasi
                </div>

                <div class="claim-panel-body">

                    @if(in_array($klaim->status, [
                        'Menunggu Verifikasi',
                        'Perlu Bukti Tambahan'
                    ], true))

                        <p>
                            Pilih keputusan untuk klaim ini:
                        </p>

                        {{-- PILIH SETUJUI --}}
                        <label class="claim-decision-option">
                            <input
                                type="radio"
                                name="decision"
                                value="setujui"
                                checked
                                onclick="pilihKeputusan('setujui')"
                            >
                            Setujui klaim
                        </label>

                        {{-- PILIH MINTA BUKTI --}}
                        <label class="claim-decision-option">
                            <input
                                type="radio"
                                name="decision"
                                value="bukti"
                                onclick="pilihKeputusan('bukti')"
                            >
                            Minta bukti tambahan
                        </label>

                        {{-- PILIH TOLAK --}}
                        <label class="claim-decision-option">
                            <input
                                type="radio"
                                name="decision"
                                value="tolak"
                                onclick="pilihKeputusan('tolak')"
                            >
                            Tolak klaim
                        </label>

                        {{-- =================================
                             FORM SETUJUI KLAIM
                        ================================== --}}
                        <form
                            id="form-setujui"
                            class="claim-decision-form active"
                            action="{{ route('admin.manajemen-klaim.setujui', $klaim->id_klaim) }}"
                            method="POST"
                            onsubmit="return confirm('Yakin ingin menyetujui klaim ini?')"
                        >
                            @csrf

                            <label>
                                Catatan Admin (opsional)
                            </label>

                            <textarea
                                name="catatan_admin"
                                placeholder="Contoh: Bukti kepemilikan sesuai."
                            >{{ old('catatan_admin') }}</textarea>

                            <div class="claim-actions">
                                <button
                                    type="submit"
                                    class="claim-action-btn claim-action-primary"
                                >
                                    Simpan Persetujuan
                                </button>
                            </div>
                        </form>

                        {{-- =================================
                             FORM MINTA BUKTI TAMBAHAN
                        ================================== --}}
                        <form
                            id="form-bukti"
                            class="claim-decision-form"
                            action="{{ route('admin.manajemen-klaim.minta-bukti', $klaim->id_klaim) }}"
                            method="POST"
                            onsubmit="return confirm('Kirim permintaan bukti tambahan untuk klaim ini?')"
                        >
                            @csrf

                            <label>
                                Catatan Admin (wajib)
                            </label>

                            <textarea
                                name="catatan_admin"
                                minlength="5"
                                required
                                placeholder="Jelaskan bukti tambahan yang dibutuhkan."
                            >{{ old('catatan_admin') }}</textarea>

                            <div class="claim-actions">
                                <button
                                    type="submit"
                                    class="claim-action-btn claim-action-warning"
                                >
                                    Minta Bukti Tambahan
                                </button>
                            </div>
                        </form>

                        {{-- =================================
                             FORM TOLAK KLAIM
                        ================================== --}}
                        <form
                            id="form-tolak"
                            class="claim-decision-form"
                            action="{{ route('admin.manajemen-klaim.tolak', $klaim->id_klaim) }}"
                            method="POST"
                            onsubmit="return confirm('Yakin ingin menolak klaim ini?')"
                        >
                            @csrf

                            <label>
                                Alasan Penolakan (wajib)
                            </label>

                            <textarea
                                name="catatan_admin"
                                minlength="5"
                                required
                                placeholder="Jelaskan alasan penolakan klaim."
                            >{{ old('catatan_admin') }}</textarea>

                            <div class="claim-actions">
                                <button
                                    type="submit"
                                    class="claim-action-btn claim-action-danger danger"
                                >
                                    Tolak Klaim
                                </button>
                            </div>
                        </form>

                    @else

                        {{-- INFORMASI KEPUTUSAN YANG SUDAH DIPROSES --}}
                        <div class="claim-detail-row">
                            <span class="claim-label">
                                Keputusan Admin
                            </span>

                            {{ $klaim->status }}
                        </div>

                        <div class="claim-detail-row">
                            <span class="claim-label">
                                Catatan Admin
                            </span>

                            {{ $klaim->catatan_admin ?? '-' }}
                        </div>

                        <div class="claim-detail-row">
                            <span class="claim-label">
                                Admin yang Memproses
                            </span>

                            {{ $klaim->admin->nama ?? '-' }}
                        </div>

                    @endif

                </div>
            </div>

        </div>
    </section>

    {{-- =========================================
         JAVASCRIPT PILIHAN KEPUTUSAN
    ========================================== --}}
    <script>
        function pilihKeputusan(keputusan) {
            document.querySelectorAll('.claim-decision-form').forEach(form => {
                form.classList.remove('active');
            });

            const formTerpilih = document.getElementById('form-' + keputusan);

            if (formTerpilih) {
                formTerpilih.classList.add('active');
            }
        }
    </script>
</div>
@endsection
