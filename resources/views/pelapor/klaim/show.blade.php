@extends('pelapor.layouts.app')

@section('title', 'Pengajuan Klaim Barang - Lost & Found Gundar')
@section('heading', 'Pengajuan Klaim Barang')
@section('active', 'barang')

@push('styles')
<style>
    /* Perapian checkbox persetujuan klaim */
    .pelapor-content-panel .checkbox {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-top: 17px;
        cursor: pointer;
        line-height: 1.5;
    }

    .pelapor-content-panel .checkbox input[type="checkbox"] {
        flex: 0 0 16px;
        width: 16px;
        height: 16px;
        margin: 2px 0 0;
        accent-color: #512d78;
        cursor: pointer;
    }

    .pelapor-content-panel .checkbox span {
        display: block;
        line-height: 1.5;
    }

    /* FIX MOBILE PENGAJUAN KLAIM PELAPOR */
    @media (max-width: 600px) {
        .pelapor-page-surface > .pelapor-content-panel {
            width: 100% !important;
            max-width: 100% !important;
            min-width: 0 !important;
            padding: 12px !important;
            box-sizing: border-box !important;
            overflow: hidden !important;
        }

        .pelapor-content-panel > h2 {
            font-size: 19px !important;
            overflow-wrap: anywhere !important;
        }

        .pelapor-content-panel .content {
            display: grid !important;
            grid-template-columns: minmax(0, 1fr) !important;
            gap: 13px !important;
            width: 100% !important;
            min-width: 0 !important;
        }

        .pelapor-content-panel .panel {
            width: 100% !important;
            max-width: 100% !important;
            min-width: 0 !important;
            box-sizing: border-box !important;
        }

        .pelapor-content-panel .panel-title {
            overflow-wrap: anywhere !important;
        }

        .pelapor-content-panel .product-content {
            display: flex !important;
            flex-direction: column !important;
            width: 100% !important;
            min-width: 0 !important;
            gap: 10px !important;
        }

        .pelapor-content-panel .product-image {
            width: 100% !important;
            max-width: 100% !important;
            min-width: 0 !important;
            height: 180px !important;
            box-sizing: border-box !important;
        }

        .pelapor-content-panel .product-image img {
            display: block !important;
            width: 100% !important;
            max-width: 100% !important;
            height: 100% !important;
            object-fit: contain !important;
        }

        .pelapor-content-panel .product-name,
        .pelapor-content-panel .product-info {
            max-width: 100% !important;
            min-width: 0 !important;
            overflow-wrap: anywhere !important;
            line-height: 1.6 !important;
        }

        .pelapor-content-panel form {
            width: 100% !important;
            max-width: 100% !important;
            min-width: 0 !important;
            box-sizing: border-box !important;
        }

        .pelapor-content-panel textarea,
        .pelapor-content-panel input[type="file"] {
            display: block !important;
            width: 100% !important;
            max-width: 100% !important;
            min-width: 0 !important;
            box-sizing: border-box !important;
            font-size: 16px !important;
        }

        .pelapor-content-panel textarea {
            min-height: 110px !important;
        }

        .pelapor-content-panel input[type="file"] {
            height: auto !important;
            min-height: 42px !important;
            padding: 9px !important;
            overflow: hidden !important;
        }

        .pelapor-content-panel .info {
            width: 100% !important;
            max-width: 100% !important;
            padding: 11px !important;
            overflow-wrap: anywhere !important;
        }

        .pelapor-content-panel .checkbox {
            width: 100% !important;
            min-width: 0 !important;
            align-items: flex-start !important;
            gap: 9px !important;
            overflow-wrap: anywhere !important;
        }

        .pelapor-content-panel .checkbox span {
            min-width: 0 !important;
            overflow-wrap: anywhere !important;
        }

        .pelapor-content-panel .buttons {
            display: flex !important;
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 9px !important;
            width: 100% !important;
            min-width: 0 !important;
        }

        .pelapor-content-panel .buttons button,
        .pelapor-content-panel .buttons a,
        .pelapor-content-panel > a.btn {
            display: flex !important;
            justify-content: center !important;
            align-items: center !important;
            width: 100% !important;
            max-width: 100% !important;
            min-width: 0 !important;
            min-height: 42px !important;
            margin: 0 !important;
            padding: 10px 12px !important;
            box-sizing: border-box !important;
            text-align: center !important;
            white-space: normal !important;
            overflow-wrap: anywhere !important;
        }

        .pelapor-content-panel .alert,
        .pelapor-content-panel .field-error {
            max-width: 100% !important;
            box-sizing: border-box !important;
            overflow-wrap: anywhere !important;
        }
    }

    @media (max-width: 360px) {
        .pelapor-page-surface > .pelapor-content-panel {
            padding: 10px !important;
        }

        .pelapor-content-panel .product-image {
            height: 160px !important;
        }

        .pelapor-content-panel .panel {
            padding: 11px !important;
        }
    }
        /* lf-klaim-spacing-v1-start */
        .pelapor-content-panel form .form-help {
            display: block !important;
            margin-top: 8px !important;
            margin-bottom: 0 !important;
            line-height: 1.55 !important;
        }
        .pelapor-content-panel form label[for="keterangan_privat"] {
            display: block !important;
            margin-top: 20px !important;
        }
        /* lf-klaim-spacing-v1-end */
</style>
@endpush

@section('content')
<div class="pelapor-content-panel">




    @if (session('error'))
        <div class="alert error">{{ session('error') }}</div>
    @endif

    @if (session('success'))
        <div class="alert success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert error">
            <strong>Periksa kembali formulir:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($sudahMengklaim)

        <div class="alert success">
            Kamu sudah pernah mengajukan klaim untuk barang ini.
            Status:
            <span class="status {{ match ($klaim->status) {
                'Disetujui', 'Diserahkan' => 'status-approved',
                'Ditolak' => 'status-rejected',
                'Menunggu Verifikasi' => 'status-pending',
                default => 'status-other',
            } }}">{{ $klaim->status }}</span>
        </div>

        @if ($klaim->catatan_admin)
            <div class="alert error">
                <strong>Catatan Admin:</strong><br>
                {{ $klaim->catatan_admin }}
            </div>
        @endif

        @if ($klaim->status === 'Perlu Bukti Tambahan')
            <div class="alert alert-info">
                <strong>Admin meminta bukti tambahan.</strong>
                <p style="margin:8px 0 0;">
                    Buka detail klaim melalui menu Laporan dan Klaim Saya
                    untuk mengunggah bukti yang diminta Admin.
                </p>
            </div>

            <div class="buttons" style="margin:15px 0;">
                <a href="{{ route('pelapor.laporan-kehilangan.index') }}" class="primary">
                    Buka Laporan dan Klaim Saya
                </a>
            </div>
        @elseif ($klaim->bukti_tambahan)
            <p>
                Bukti tambahan sudah dikirim dan menunggu pemeriksaan Admin.
            </p>
        @endif

        <a href="{{ route('pelapor.klaim.riwayat') }}" class="btn">
            Lihat Riwayat Klaim
        </a>

    @else

        <div class="content">

            {{-- Panel Barang yang Diklaim --}}
            <section class="panel">

                <div class="panel-title">
                    Barang yang Diklaim
                </div>

                <div class="product-content">

                    <div class="product-image">

                        @php
                            $fotoUtama = $barangTemuan->foto->firstWhere('is_utama', true)
                                ?? $barangTemuan->foto->first();
                        @endphp

                        @if ($fotoUtama)
                            <img
                                src="{{ app(\App\Services\FileStorageService::class)->url($fotoUtama->path_foto) }}"
                                alt="Foto {{ $barangTemuan->nama_publik }}"
                                style="width:100%;height:100%;max-height:220px;object-fit:contain;border-radius:8px;"
                            >
                        @else
                            <span>Foto tidak tersedia</span>
                        @endif

                    </div>

                    <div class="product-name">
                        {{ $barangTemuan->nama_publik }}
                    </div>

                    <div class="product-info">
                        Kategori: {{ $barangTemuan->kategori }}<br>

                        Kampus:
                        {{ $barangTemuan->kampus->nama_kampus ?? '-' }}<br>

                        Ditemukan:
                        {{ $barangTemuan->tanggal_ditemukan->translatedFormat('d M Y') }}<br>

                        Lokasi:
                        {{ $barangTemuan->lokasi_ditemukan }}
                    </div>

                </div>
            </section>

            {{-- Panel Formulir Bukti Kepemilikan --}}
            <section class="panel form-panel">

                <h3>Bukti Kepemilikan</h3>

                <form
                    action="{{ route('pelapor.klaim.store', $barangTemuan->id_barang) }}"
                    method="POST"
                >

                    @csrf

                    <label for="id_laporan">Hubungkan dengan Laporan Kehilangan (Opsional)</label>
                    <select name="id_laporan" id="id_laporan">
                        <option value="">Tidak menghubungkan laporan kehilangan</option>
                        @foreach($laporanTersedia as $laporanPilihan)
                            <option
                                value="{{ $laporanPilihan->id_laporan }}"
                                @selected((string) old('id_laporan') === (string) $laporanPilihan->id_laporan)
                            >
                                {{ $laporanPilihan->nama_barang }} | {{ $laporanPilihan->tanggal_hilang?->translatedFormat('d M Y') }}
                            </option>
                        @endforeach
                    </select>

                    @if($laporanTersedia->isEmpty())
                        <small class="form-help">
                            Tidak ada laporan kehilangan yang dapat dihubungkan untuk barang dari kampus ini. Kamu tetap dapat mengajukan klaim tanpa menghubungkan laporan.
                        </small>
                    @else
                        <small class="form-help">
                            Hanya laporan milik kamu dari kampus yang sama dan belum selesai atau ditolak yang ditampilkan.
                        </small>
                    @endif

                    @error('id_laporan')
                        <div class="field-error">{{ $message }}</div>
                    @enderror

                    <label for="keterangan_privat">
                        Keterangan Privat *
                    </label>

                    <textarea
                        name="keterangan_privat"
                        id="keterangan_privat"
                        minlength="10"
                        required
                        placeholder="Jelaskan ciri khusus, isi barang, atau detail lain yang hanya diketahui pemilik..."
                    >{{ old('keterangan_privat') }}</textarea>

                    @error('keterangan_privat')
                        <div class="field-error">{{ $message }}</div>
                    @enderror

                    {{-- Informasi privasi --}}
                    <div
                        class="info"
                        style="
                            display: flex;
                            align-items: flex-start;
                            gap: 8px;
                            margin-top: 9px;
                            padding: 13px 15px;
                            border-radius: 8px;
                            line-height: 1.6;
                            box-sizing: border-box;
                        "
                    >
                        <span style="flex-shrink: 0; margin-top: 1px;">
                            &#9432;
                        </span>

                        <span>
                            Keterangan ini hanya dilihat Admin
                            untuk verifikasi dan tidak ditampilkan ke publik.
                        </span>
                    </div>

                    {{-- Persetujuan --}}
                    <label
                        class="checkbox"
                        style="margin-top: 17px;"
                    >
                        <input
                            type="checkbox"
                            name="persetujuan"
                            value="1"
                            required
                            @checked(old('persetujuan'))
                        >

                        <span>
                            Saya menyatakan barang ini adalah milik saya
                            dan keterangan di atas benar.
                        </span>
                    </label>

                    @error('persetujuan')
                        <div class="field-error">{{ $message }}</div>
                    @enderror

                    {{-- Tombol --}}
                    <div class="buttons">

                        <button type="submit" class="primary">
                            Ajukan Klaim
                        </button>

                        <a
                            href="{{ route('pelapor.klaim.index') }}"
                            class="btn"
                        >
                            Batal
                        </a>

                    </div>

                </form>

            </section>

        </div>

    @endif

</div>
@endsection
