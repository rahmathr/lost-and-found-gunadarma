@extends('super-admin.layouts.app')

@section('title', 'Kelola Akun Admin Kampus')
@section('heading', 'Kelola Akun Admin Kampus')

@push('styles')
<style>
    /* Layout dua kolom */
    .sa-admin-layout {
        display: grid;
        grid-template-columns: minmax(0, 2.2fr) minmax(310px, 1fr);
        align-items: start;
        gap: 20px;
        width: 100%;
        min-width: 0;
    }

    .sa-admin-table-section {
        min-width: 0;
    }

    /* Tombol tambah */
    .sa-admin-add {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 40px;
        margin-bottom: 12px;
        padding: 9px 16px;
        white-space: nowrap;
    }

    /* Tabel */
    .sa-admin-table-wrap {
        width: 100%;
        overflow-x: auto;
        overscroll-behavior-x: contain;
        border: 1px solid #e8e1ed;
        border-radius: 8px;
        background: #fff;
    }

    .sa-admin-table {
        width: 100%;
        min-width: 700px;
        border-collapse: collapse;
        table-layout: fixed;
        background: #fff;
        font-size: 13px;
    }

    .sa-admin-table th,
    .sa-admin-table td {
        padding: 11px 10px;
        border: 1px solid #e8e1ed;
        text-align: left;
        vertical-align: middle;
        overflow-wrap: anywhere;
    }

    .sa-admin-table th {
        background: #f1edf5;
        color: #49365e;
        font-weight: 700;
        white-space: nowrap;
    }

    .sa-admin-table tbody tr:nth-child(even) {
        background: #faf8fc;
    }

    .sa-admin-table tbody tr:hover {
        background: #f5f0fa;
    }

    .sa-admin-table th:nth-child(1),
    .sa-admin-table td:nth-child(1) {
        width: 17%;
    }

    .sa-admin-table th:nth-child(2),
    .sa-admin-table td:nth-child(2) {
        width: 25%;
    }

    .sa-admin-table th:nth-child(3),
    .sa-admin-table td:nth-child(3) {
        width: 23%;
    }

    .sa-admin-table th:nth-child(4),
    .sa-admin-table td:nth-child(4) {
        width: 20%;
    }

    .sa-admin-table th:nth-child(5),
    .sa-admin-table td:nth-child(5) {
        width: 15%;
        text-align: center;
    }

    .sa-admin-table .sa-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 58px;
        min-height: 36px;
        padding: 7px 10px;
        white-space: nowrap;
    }

    .sa-admin-empty {
        padding: 22px !important;
        text-align: center !important;
        color: #706879;
    }

    /* Pagination */
    .sa-admin-pagination {
        margin-top: 15px;
    }

    .sa-admin-pagination nav {
        display: flex;
        justify-content: center;
    }

    .sa-admin-pagination svg {
        width: 16px;
        height: 16px;
    }

    .sa-admin-pagination a,
    .sa-admin-pagination span {
        padding: 5px 9px;
    }

    /* Panel form */
    .sa-admin-form-panel {
        position: sticky;
        top: 18px;
        min-width: 0;
        padding: 20px 18px;
        border: 1px solid #e8e1ed;
        border-radius: 10px;
        background: #fff;
        box-shadow: 0 2px 8px rgba(40, 25, 55, .04);
    }

    .sa-admin-form-panel h2 {
        margin: 0 0 18px;
        color: #30243c;
        text-align: center;
        font-size: 17px;
        font-weight: 700;
    }

    .sa-admin-field {
        min-width: 0;
        margin-bottom: 15px;
    }

    .sa-admin-field label {
        display: block;
        margin-bottom: 7px;
        color: #49365e;
        font-size: 13px;
        font-weight: 600;
    }

    .sa-admin-field input,
    .sa-admin-field select {
        display: block;
        width: 100%;
        min-width: 0;
        min-height: 40px;
        padding: 9px 11px;
        border: 1px solid #d8d1df;
        border-radius: 7px;
        background: #fff;
        color: #30283a;
        font: 14px Arial, sans-serif;
        box-sizing: border-box;
    }

    .sa-admin-field input:focus,
    .sa-admin-field select:focus {
        outline: 0;
        border-color: #7040a5;
        box-shadow: 0 0 0 3px rgba(112, 64, 165, .12);
    }

    .sa-admin-field input[readonly] {
        background: #f3f0f6;
        color: #706879;
        cursor: not-allowed;
    }

    .sa-admin-field small {
        display: block;
        margin-top: 6px;
        color: #706879;
        font-size: 12px;
        line-height: 1.5;
    }

    .sa-admin-field .sa-error {
        color: #b42318;
        font-size: 12px;
    }

    /* Tombol form */
    .sa-admin-form-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 9px;
        margin-top: 18px;
    }

    .sa-admin-form-actions .sa-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 90px;
        min-height: 40px;
        padding: 9px 15px;
        white-space: nowrap;
    }

    .sa-admin-layout .sa-btn-primary {
        background: #4b2d73;
        border-color: #4b2d73;
        color: #fff;
    }

    .sa-admin-layout .sa-btn-primary:hover {
        background: #62408b;
        border-color: #62408b;
    }

    /* Pesan validasi */
    .sa-admin-validation {
        margin-bottom: 16px;
        padding: 12px 16px;
        border: 1px solid #e5b8b8;
        border-radius: 7px;
        background: #fff1f1;
        color: #8b2525;
        font-size: 13px;
    }

    .sa-admin-validation ul {
        margin: 8px 0 0;
        padding-left: 20px;
    }

    /* Tablet dan layar lebih kecil */
    @media (max-width: 1100px) {
        .sa-admin-layout {
            grid-template-columns: minmax(0, 1fr);
        }

        .sa-admin-form-panel {
            position: static;
            max-width: 650px;
        }
    }

    /* Mobile */
    @media (max-width: 600px) {
        .sa-admin-form-panel {
            padding: 17px;
        }

        .sa-admin-form-panel h2 {
            font-size: 15px;
        }

        .sa-admin-add {
            width: 100%;
        }

        .sa-admin-table {
            min-width: 780px;
        }
    }

/* FIX: Tata letak kolom dan tombol status Admin Kampus */
.sa-admin-table {
    min-width: 720px;
    table-layout: fixed;
}

.sa-admin-table th:nth-child(1),
.sa-admin-table td:nth-child(1) { width: 12%; }

.sa-admin-table th:nth-child(2),
.sa-admin-table td:nth-child(2) { width: 19%; }

.sa-admin-table th:nth-child(3),
.sa-admin-table td:nth-child(3) { width: 19%; }

.sa-admin-table th:nth-child(4),
.sa-admin-table td:nth-child(4) { width: 16%; }

.sa-admin-table th:nth-child(5),
.sa-admin-table td:nth-child(5) { width: 12%; }

.sa-admin-table th:nth-child(6),
.sa-admin-table td:nth-child(6) {
    width: 22%;
    text-align: center;
}

.sa-admin-table td:last-child > a,
.sa-admin-table td:last-child > form {
    display: flex !important;
    width: 100%;
    box-sizing: border-box;
    margin: 0 0 8px 0 !important;
}

.sa-admin-table td:last-child > a:last-child,
.sa-admin-table td:last-child > form:last-child {
    margin-bottom: 0 !important;
}

.sa-admin-table td:last-child .sa-btn {
    width: 100%;
    min-width: 0;
    min-height: 38px;
    padding: 8px 10px;
    box-sizing: border-box;
    white-space: nowrap;
}

/* FIX WARNA TOMBOL STATUS ADMIN KAMPUS */
.sa-admin-table td:last-child form button[style*="#b42318"] {
    background: #b42318 !important;
    border-color: #b42318 !important;
    color: #ffffff !important;
}

.sa-admin-table td:last-child form button[style*="#15803d"] {
    background: #15803d !important;
    border-color: #15803d !important;
    color: #ffffff !important;
}

    /* Perbaikan responsif halaman Kelola Akun Admin Kampus */
    @media (max-width: 1200px) {
        .sa-admin-layout {
            grid-template-columns: minmax(0, 1fr);
        }

        .sa-admin-table-section {
            width: 100%;
        }

        .sa-admin-form-panel {
            width: 100%;
            max-width: none;
        }

        .sa-admin-table-wrap {
            width: 100%;
        }
    }

    /* Tombol Aksi Admin Kampus: vertikal, ringkas, dan tidak terpotong */
    .sa-admin-table td:last-child {
        text-align: center;
    }

    .sa-admin-table td:last-child > a,
    .sa-admin-table td:last-child > form {
        display: flex !important;
        width: 100%;
        box-sizing: border-box;
        margin: 0 0 5px 0 !important;
    }

    .sa-admin-table td:last-child > form:last-child {
        margin-bottom: 0 !important;
    }

    .sa-admin-table td:last-child .sa-btn {
        display: inline-flex;
        width: 100% !important;
        min-width: 0;
        min-height: 30px;
        padding: 5px 6px;
        box-sizing: border-box;
        justify-content: center;
        white-space: nowrap;
        font-size: 11px;
        line-height: 1.2;
    }
    /* Perbaikan tampilan alamat email */
    .sa-admin-table th:nth-child(2),
    .sa-admin-table td:nth-child(2) {
        white-space: nowrap !important;
        overflow-wrap: normal !important;
        word-break: normal !important;
    }

    /* Email: domain selalu berada di baris kedua */
    .sa-admin-table td.sa-admin-email {
        white-space: normal !important;
        overflow-wrap: normal !important;
        word-break: normal !important;
        line-height: 1.5;
    }

    .sa-admin-table td.sa-admin-email span {
        display: block;
        white-space: nowrap;
    }
</style>
@endpush

@section('content')

    {{-- Pesan validasi --}}
    @if ($errors->any())
        <div class="sa-admin-validation">
            <strong>Periksa kembali data berikut:</strong>

            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="sa-admin-layout">

        {{-- Daftar Admin Kampus --}}
        <div class="sa-admin-table-section">

            <a
                href="{{ route('super-admin.admin-kampus.index') }}"
                class="sa-btn sa-btn-primary sa-admin-add"
            >
                + Tambah Akun Admin
            </a>

            <div class="sa-admin-table-wrap">
                <table class="sa-admin-table">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Kampus</th>
                            <th>Dibuat oleh</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($adminKampus as $admin)
                            <tr>
                                <td>{{ $admin->nama }}</td>
                                <td class="sa-admin-email">
    <span>{{ explode('@', $admin->email, 2)[0] }}</span>
    <span>{{ '@' . (explode('@', $admin->email, 2)[1] ?? '') }}</span>
</td>
                                <td>{{ $admin->kampus->nama_kampus ?? '-' }}</td>
                                <td>{{ $admin->superAdminPembuat->nama ?? '-' }}</td>
                                <td>
                                    <span class="sa-status-badge" style="display:inline-block;padding:5px 9px;border-radius:20px;font-size:12px;font-weight:600;background:{{ $admin->status_aktif ? '#dcfce7' : '#fee2e2' }};color:{{ $admin->status_aktif ? '#166534' : '#991b1b' }}">
                                        {{ $admin->status_aktif ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td>
                                    <a
                                        href="{{ route('super-admin.admin-kampus.index', ['edit' => $admin->id_admin]) }}"
                                        class="sa-btn"
                                    >
                                        Ubah
                                    </a>
                                    <form action="{{ route('super-admin.admin-kampus.status', $admin->id_admin) }}" method="POST" style="display:inline-flex;margin-left:6px" onsubmit="return confirm('Yakin ingin {{ $admin->status_aktif ? 'menonaktifkan' : 'mengaktifkan kembali' }} akun ini?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="sa-btn" style="background-color:{{ $admin->status_aktif ? '#b42318' : '#15803d' }} !important;border-color:{{ $admin->status_aktif ? '#b42318' : '#15803d' }} !important;color:#ffffff !important">
                                            {{ $admin->status_aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="sa-admin-empty">
                                    Belum ada data Admin Kampus.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="sa-admin-pagination">
                {{ $adminKampus->links() }}
            </div>

        </div>

        {{-- Form Tambah / Ubah --}}
        <div class="sa-admin-form-panel">

            <h2>
                {{ $adminTerpilih ? 'Ubah Akun Admin' : 'Tambah / Ubah Akun Admin Kampus' }}
            </h2>

            <form
                action="{{ $adminTerpilih
                    ? route('super-admin.admin-kampus.update', $adminTerpilih->id_admin)
                    : route('super-admin.admin-kampus.store') }}"
                method="POST"
            >
                @csrf

                @if ($adminTerpilih)
                    @method('PUT')
                @endif

                {{-- Nama --}}
                <div class="sa-admin-field">
                    <label for="nama">Nama *</label>

                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        value="{{ old('nama', $adminTerpilih->nama ?? '') }}"
                        placeholder="Nama lengkap"
                        maxlength="100"
                        required
                    >

                    @error('nama')
                        <small class="sa-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Email --}}
                <div class="sa-admin-field">
                    <label for="email">Email *</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $adminTerpilih->email ?? '') }}"
                        placeholder="admin@gunadarma.ac.id"
                        maxlength="150"
                        required
                    >

                    @error('email')
                        <small class="sa-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="sa-admin-field">
                    <label for="password">
                        Kata Sandi Awal
                        {{ $adminTerpilih ? '(kosongkan jika tidak diubah)' : '*' }}
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Minimal 12 karakter"
                        minlength="12"
                        {{ $adminTerpilih ? '' : 'required' }}
                    >

                    @if ($adminTerpilih)
                        <small>
                            Kosongkan jika tidak ingin mengubah kata sandi.
                        </small>
                    @endif

                    @error('password')
                        <small class="sa-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Konfirmasi Password --}}
                <div class="sa-admin-field">
                    <label for="password_confirmation">
                        Konfirmasi Kata Sandi
                    </label>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Ulangi kata sandi"
                        minlength="12"
                        {{ $adminTerpilih ? '' : 'required' }}
                    >

                    @error('password_confirmation')
                        <small class="sa-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Kampus --}}
                <div class="sa-admin-field">
                    <label for="id_kampus">Kampus yang Dikelola *</label>

                    <select name="id_kampus" id="id_kampus" required>
                        <option value="">Pilih kampus</option>

                        @foreach ($kampus as $item)
                            <option
                                value="{{ $item->id_kampus }}"
                                {{ (string) old('id_kampus', $adminTerpilih->id_kampus ?? '') === (string) $item->id_kampus ? 'selected' : '' }}
                            >
                                {{ $item->nama_kampus }}
                            </option>
                        @endforeach
                    </select>

                    @error('id_kampus')
                        <small class="sa-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Dibuat oleh --}}
                <div class="sa-admin-field">
                    <label for="dibuat_oleh">Dibuat oleh (otomatis)</label>

                    <input
                        type="text"
                        id="dibuat_oleh"
                        value="{{ $adminTerpilih
                            ? ($adminTerpilih->superAdminPembuat->nama ?? 'Tidak diketahui')
                            : ($namaSuperAdmin ?? 'Super Admin') . ' (Super Admin)' }}"
                        readonly
                    >
                </div>

                {{-- Tombol --}}
                <div class="sa-admin-form-actions">
                    <button
                        type="submit"
                        class="sa-btn sa-btn-primary"
                    >
                        Simpan
                    </button>

                    <a
                        href="{{ route('super-admin.admin-kampus.index') }}"
                        class="sa-btn"
                    >
                        Batal
                    </a>
                </div>

            </form>
        </div>

    </div>

@endsection
