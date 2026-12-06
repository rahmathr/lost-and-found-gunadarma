@extends('admin.layouts.app')

@section('title', 'Proses Laporan Kehilangan')
@section('heading', 'Proses Laporan Kehilangan')

@section('pageStyles')
<style>
    .admin-kampus-admin-laporan-kehilangan-show-blade-php {
        font-family: Arial, Helvetica, sans-serif;
        color: #333;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .content {
        padding: 20px;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .panel {
        margin-top: 18px;
        background: #fff;
        border: 1px solid #e2d9eb;
        border-radius: 8px;
        overflow: hidden;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .panel-title {
        padding: 13px 16px;
        background: #f1edf5;
        border-bottom: 1px solid #e2d9eb;
        color: #49365e;
        font-size: 14px;
        font-weight: 700;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .panel-body {
        padding: 20px;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
        gap: 25px;
        align-items: start;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .info {
        font-size: 14px;
        line-height: 1.8;
        overflow-wrap: anywhere;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .info p {
        margin-top: 12px;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php label {
        display: block;
        margin: 14px 0 7px;
        color: #49365e;
        font-size: 13px;
        font-weight: 600;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php select,
    .admin-kampus-admin-laporan-kehilangan-show-blade-php textarea {
        display: block;
        width: 100%;
        min-height: 42px;
        padding: 10px 12px;
        border: 1px solid #d8d0df;
        border-radius: 7px;
        background: #fff;
        color: #333;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 14px;
        box-sizing: border-box;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php select:focus,
    .admin-kampus-admin-laporan-kehilangan-show-blade-php textarea:focus {
        outline: none;
        border-color: #4b2d73;
        box-shadow: 0 0 0 3px rgba(75, 45, 115, .12);
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php textarea {
        min-height: 120px;
        resize: vertical;
        line-height: 1.5;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .btn,
    .admin-kampus-admin-laporan-kehilangan-show-blade-php button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 40px;
        padding: 9px 15px;
        border: 1px solid transparent;
        border-radius: 7px;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 14px;
        font-weight: 600;
        line-height: 1.4;
        text-decoration: none;
        cursor: pointer;
        box-sizing: border-box;
        transition: background-color .2s ease, border-color .2s ease;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .btn-secondary {
        background: #f1edf5;
        border-color: #e2d9eb;
        color: #49365e;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .btn-secondary:hover {
        background: #e7dfef;
        border-color: #cbb9dc;
        color: #49365e;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .primary {
        width: 100%;
        background: #4b2d73;
        border-color: #4b2d73;
        color: #fff;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .primary:hover {
        background: #62408b;
        border-color: #62408b;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .alert {
        padding: 12px 14px;
        margin-bottom: 15px;
        border: 1px solid transparent;
        border-radius: 7px;
        font-size: 14px;
        line-height: 1.5;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .success {
        background: #e8f5e9;
        border-color: #a5d6a7;
        color: #256b35;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .error {
        background: #fdecea;
        border-color: #e8b4af;
        color: #b42318;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .error ul {
        margin: 0;
        padding-left: 20px;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .status {
        display: inline-flex;
        align-items: center;
        max-width: 100%;
        padding: 5px 10px;
        border: 1px solid transparent;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.4;
        overflow-wrap: anywhere;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .status-pending {
        background: #fff4db;
        border-color: #edcf91;
        color: #80520b;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .status-other {
        background: #f1edf5;
        border-color: #cbb9dc;
        color: #62408b;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .status-approved {
        background: #e8f5e9;
        border-color: #a5d6a7;
        color: #256b35;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .status-rejected {
        background: #fdecea;
        border-color: #e8b4af;
        color: #b42318;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .photo-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 12px;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .photo-link {
        display: block;
        width: 120px;
        height: 120px;
        overflow: hidden;
        border: 1px solid #e2d9eb;
        border-radius: 7px;
        background: #faf9fc;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .photo-link img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .2s ease;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .photo-link:hover img {
        transform: scale(1.05);
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .photo-empty {
        color: #777;
        font-size: 13px;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .actions {
        display: flex;
        gap: 10px;
        margin-top: 20px;
    }

    @media (max-width: 750px) {
        .admin-kampus-admin-laporan-kehilangan-show-blade-php .grid {
            grid-template-columns: 1fr;
            gap: 22px;
        }
    }

    @media (max-width: 520px) {
        .admin-kampus-admin-laporan-kehilangan-show-blade-php .content {
            padding: 12px;
        }

        .admin-kampus-admin-laporan-kehilangan-show-blade-php .panel-body {
            padding: 14px;
        }

        .admin-kampus-admin-laporan-kehilangan-show-blade-php .actions {
            flex-direction: column;
        }

        .admin-kampus-admin-laporan-kehilangan-show-blade-php .actions button {
            width: 100%;
        }

        .admin-kampus-admin-laporan-kehilangan-show-blade-php .photo-link {
            width: 100px;
            height: 100px;
        }
    }

/* FIX MOBILE DETAIL LAPORAN KEHILANGAN ADMIN */
@media (max-width: 520px) {
    .admin-kampus-admin-laporan-kehilangan-show-blade-php {
        width: 100%;
        min-width: 0;
        max-width: 100%;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .content {
        width: 100%;
        min-width: 0;
        max-width: 100%;
        padding: 12px;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .panel,
    .admin-kampus-admin-laporan-kehilangan-show-blade-php .panel-body,
    .admin-kampus-admin-laporan-kehilangan-show-blade-php .grid,
    .admin-kampus-admin-laporan-kehilangan-show-blade-php .info {
        width: 100%;
        min-width: 0;
        max-width: 100%;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .panel-body {
        padding: 14px;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .info,
    .admin-kampus-admin-laporan-kehilangan-show-blade-php .info p {
        overflow-wrap: anywhere;
        word-break: normal;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php select,
    .admin-kampus-admin-laporan-kehilangan-show-blade-php textarea {
        width: 100%;
        min-width: 0;
        max-width: 100%;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .photo-grid {
        width: 100%;
        min-width: 0;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .photo-link {
        flex: 0 0 100px;
        max-width: 100%;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php > .content > .btn {
        max-width: 100%;
        white-space: normal;
        overflow-wrap: anywhere;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .actions {
        width: 100%;
        min-width: 0;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .actions button {
        width: 100%;
        min-width: 0;
        max-width: 100%;
    }
}

@media (max-width: 380px) {
    .admin-kampus-admin-laporan-kehilangan-show-blade-php .content {
        padding: 10px;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .panel-body {
        padding: 12px;
    }

    .admin-kampus-admin-laporan-kehilangan-show-blade-php .photo-link {
        flex-basis: 90px;
        width: 90px;
        height: 90px;
    }
}
</style>
@endsection

@section('content')
<div class="admin-kampus-page admin-kampus-admin-laporan-kehilangan-show-blade-php">
    <section class="content">
    {{-- BREADCRUMB --}}
    @if(session('success'))
            <div class="alert success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert error">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <a href="{{ route('admin.laporan-kehilangan.index') }}" class="btn btn-secondary">
            Kembali ke Daftar
        </a>

        <div class="panel">
            <div class="panel-title">
                Detail Laporan Kehilangan
            </div>

            <div class="panel-body">
                <div class="grid">

                    <div class="info">
                        <strong>Informasi Laporan</strong>

                        <p>
                            Pelapor:
                            {{ $laporan->pelapor->nama ?? '-' }}
                            <br>

                            Barang:
                            {{ $laporan->nama_barang }}
                            <br>

                            Deskripsi:
                            {{ $laporan->deskripsi ?? '-' }}
                            <br>

                            Tanggal Hilang:
                            {{ $laporan->tanggal_hilang
                                ? \Carbon\Carbon::parse($laporan->tanggal_hilang)->format('d M Y')
                                : '-' }}
                            <br>

                            Lokasi:
                            {{ $laporan->lokasi_hilang ?? '-' }}
                            <br>

                            Kampus:
                            {{ $laporan->kampus->nama_kampus ?? '-' }}
                            <br>

                            Status:
                            <span class="status {{ match ($laporan->status) {
                                'Diajukan' => 'status-pending',
                                'Dalam Penanganan', 'Menunggu Informasi' => 'status-other',
                                'Selesai' => 'status-approved',
                                'Ditolak' => 'status-rejected',
                                default => 'status-other',
                            } }}">
                                {{ $laporan->status }}
                            </span>
                        </p>
                    </div>

                    <div class="info">
                        <strong>Foto Barang yang Hilang</strong>

                        @if($laporan->foto->isNotEmpty())
                            <div class="photo-grid">
                                @foreach($laporan->foto as $fotoLaporan)
                                    <a
                                        class="photo-link"
                                        href="{{ route('admin.laporan-kehilangan.foto', [
                                            'id' => $laporan->id_laporan,
                                            'foto' => $fotoLaporan->id_foto_laporan
                                        ]) }}"
                                        target="_blank"
                                        rel="noopener">

                                        <img
                                            src="{{ route('admin.laporan-kehilangan.foto', [
                                                'id' => $laporan->id_laporan,
                                                'foto' => $fotoLaporan->id_foto_laporan
                                            ]) }}"
                                            alt="Foto barang hilang">
                                    </a>
                                @endforeach
                            </div>
                        @else
                            <p class="photo-empty">
                                Belum ada foto yang diunggah.
                            </p>
                        @endif
                    </div>

                    <div>
                        <form
                            action="{{ route('admin.laporan-kehilangan.update', $laporan->id_laporan) }}"
                            method="POST">

                            @csrf
                            @method('PUT')

                            <strong>Perbarui Status Laporan</strong>

                            <label for="status">
                                Status
                            </label>

                            <select name="status" id="status" required>
                                @foreach($daftarStatus as $status)
                                    <option
                                        value="{{ $status }}"
                                        @selected(old('status', $laporan->status) === $status)>
                                        {{ $status }}
                                    </option>
                                @endforeach
                            </select>

                            <label for="catatan_admin">
                                Catatan Admin
                            </label>

                            <textarea
                                name="catatan_admin"
                                id="catatan_admin"
                                maxlength="2000"
                                placeholder="Catatan internal (opsional)"
                            >{{ old('catatan_admin', $laporan->catatan_admin) }}</textarea>

                            <div class="actions">
                                <button type="submit" class="primary">
                                    Perbarui Laporan
                                </button>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>

    </section>
</div>
@endsection
