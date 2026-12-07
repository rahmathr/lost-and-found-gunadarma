<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="icon" type="image/png" href="{{ asset('images/gunadarma-logo.png') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $barang->nama_publik }} - Lost & Found Gundar</title>

    <style>
    .navbar-home {
        display: flex;
        gap: 10px;
        align-items: center;
        text-decoration: none;
        color: inherit;
    }

        :root {
            --brand: #7040a5;
            --brand-dark: #5b3289;
            --brand-soft: #eee7f5;
            --brand-pale: #f7f4fa;
            --text: #292333;
            --muted: #6f6878;
            --border: #ddd6e5;
            --surface: #ffffff;
            --radius: 8px;
            --shadow: 0 2px 10px rgba(43, 28, 61, .06);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            color: var(--text);
            background: #fff;
            font-size: 14px;
            line-height: 1.5;
        }

        .navbar {
            min-height: 64px;
            display: flex;
            align-items: center;
            padding: 8px clamp(16px, 2.2vw, 32px);
            background: var(--brand-soft);
            border: 0;
            border-bottom: 1px solid var(--border);
            gap: 12px;
        }

        .logo {
            width: 42px;
            height: 42px;
            flex: 0 0 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: transparent;
        }

        .logo img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .brand {
            margin-left: 0;
            font-size: 18px;
            font-weight: 700;
            white-space: nowrap;
            color: var(--text);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: clamp(18px, 3.2vw, 46px);
            margin-left: auto;
        }

        .nav-links a {
            color: var(--text);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            white-space: nowrap;
            transition: color .18s ease, background .18s ease;
        }

        .nav-links a:hover,
        .nav-links a.active { color: var(--brand); }

        .nav-links a.active { font-weight: 700; }

        .nav-links .register-button {
            padding: 10px 20px;
            border-radius: 6px;
            background: var(--brand);
            color: #fff;
            font-weight: 700;
        }

        .nav-links .register-button:hover {
            background: var(--brand-dark);
            color: #fff;
        }



        .detail-container {
            display: grid;
            grid-template-columns: minmax(0, .95fr) minmax(0, 1.05fr);
            align-items: start;
            gap: clamp(24px, 3vw, 40px);
            width: calc(100% - 40px);
            max-width: 1440px;
            margin: 24px auto 40px;
        }

        .detail-container > section { min-width: 0; }

        .main-photo {
            position: relative;
            width: 100%;
            min-height: 220px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            background: var(--brand-pale);
            color: var(--muted);
            font-size: 14px;
            touch-action: pan-y;
        }

        .main-photo img {
            display: block;
            width: 100%;
            height: auto;
            max-height: 520px;
            object-fit: contain;
            object-position: center;
            background: var(--brand-pale);
            user-select: none;
        }

        .gallery-arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            z-index: 2;
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(255,255,255,.7);
            border-radius: 50%;
            background: rgba(48, 29, 68, .75);
            color: #fff;
            font-size: 27px;
            line-height: 1;
            cursor: pointer;
            transition: background .2s, transform .2s;
        }

        .gallery-arrow:hover {
            background: rgba(48, 29, 68, .95);
        }

        .gallery-arrow:focus-visible {
            outline: 3px solid var(--brand);
            outline-offset: 3px;
        }

        .gallery-arrow.prev { left: 12px; }
        .gallery-arrow.next { right: 12px; }

        .gallery-arrow-icon {
            display: block;
            width: 11px;
            height: 11px;
            border-top: 2px solid #fff;
            border-right: 2px solid #fff;
            transform: rotate(45deg);
            margin-left: -5px;
        }

        .gallery-arrow.prev .gallery-arrow-icon {
            transform: rotate(-135deg);
            margin-left: 5px;
        }
        .thumbnail-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(92px, 1fr));
            gap: 10px;
            margin-top: 12px;
        }

        .thumbnail {
            width: 100%;
            aspect-ratio: 1 / 1;
            height: auto;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            padding: 0;
            border: 2px solid var(--border);
            border-radius: 6px;
            background: var(--brand-pale);
            cursor: pointer;
        }

        .thumbnail.active {
            border: 2px solid var(--brand);
            box-shadow: 0 0 0 2px rgba(112, 64, 165, .12);
        }

        .thumbnail:focus-visible {
            outline: 2px solid var(--brand);
            outline-offset: 3px;
        }

        .thumbnail img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            pointer-events: none;
        }

        .detail-info h1 {
            margin: 0 0 12px;
            color: var(--text);
            font-size: clamp(22px, 2.2vw, 28px);
            line-height: 1.25;
            overflow-wrap: anywhere;
        }

        .status {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 120px;
            min-height: 30px;
            padding: 5px 12px;
            margin-bottom: 18px;
            border: 1px solid #75ad66;
            border-radius: 5px;
            background: #e4f1df;
            color: #426a37;
            text-align: center;
            font-size: 12px;
            font-weight: 600;
        }

        .information-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            font-size: 14px;
        }

        .information-table th,
        .information-table td {
            padding: 11px 12px;
            border: 1px solid var(--border);
            text-align: left;
            vertical-align: top;
            overflow-wrap: anywhere;
        }

        .information-table th {
            width: 32%;
            background: var(--brand-soft);
            color: var(--text);
            font-weight: 700;
        }

        .information-table td { background: #fff; }

        .description-title {
            margin: 16px 0 8px;
            color: var(--text);
            font-size: 15px;
        }

        .description {
            min-height: 76px;
            padding: 13px 12px;
            border: 1px solid var(--border);
            border-radius: 6px;
            background: #fff;
            font-size: 14px;
            line-height: 1.65;
            overflow-wrap: anywhere;
        }

        .privacy-note {
            margin-top: 14px;
            padding: 13px 14px;
            border: 1px solid #c9b2e6;
            border-radius: 6px;
            background: var(--brand-pale);
            color: #51435f;
            font-size: 13px;
            line-height: 1.6;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 18px;
        }

        .action-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            padding: 10px 16px;
            border: 1px solid #756d7d;
            border-radius: 6px;
            color: var(--text);
            background: #fff;
            text-align: center;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: color .18s ease, border-color .18s ease, background .18s ease;
        }

        .action-primary {
            border-color: var(--brand);
            background: var(--brand);
            color: #fff;
        }

        .action-primary:hover {
            border-color: var(--brand-dark);
            background: var(--brand-dark);
        }

        .action-secondary:hover {
            border-color: var(--brand);
            background: var(--brand-pale);
            color: var(--brand);
        }

        .login-note {
            margin: 16px 2px 0;
            color: var(--muted);
            font-size: 12px;
        }

        @media (max-width: 900px) {
            .detail-container {
                grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
                gap: 22px;
            }

            .information-table { font-size: 13px; }
            .information-table th,
            .information-table td { padding: 9px 10px; }
        }

        @media (max-width: 700px) {
            .navbar {
                min-height: 0;
                padding: 10px 14px;
                flex-wrap: wrap;
            }

            .logo { width: 36px; height: 36px; flex-basis: 36px; }
            .brand { font-size: 16px; }

            .nav-links {
                width: 100%;
                justify-content: space-between;
                gap: 10px;
                margin: 6px 0 0;
            }

            .nav-links a { font-size: 12px; }
            .nav-links .register-button { padding: 8px 12px; }



            .detail-container {
                width: calc(100% - 28px);
                grid-template-columns: 1fr;
                gap: 22px;
                margin: 18px auto 28px;
            }

            .main-photo { aspect-ratio: 16 / 9; }
            .detail-info h1 { font-size: 22px; }
            .actions { flex-direction: column; }
            .action-button { width: 100%; }
        }


/* FIX: tombol Daftar selalu terlihat pada seluruh halaman publik */
.navbar > .nav-links > a.register-button,
.navbar > .nav-links > a.register-button.active,
.navbar > .nav-links > a.register-button:hover {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    box-sizing: border-box !important;
    min-width: 66px !important;
    min-height: 40px !important;
    height: 40px !important;
    margin: 0 !important;
    padding: 0 18px !important;
    background: var(--brand, #7040a5) !important;
    color: #ffffff !important;
    border: 0 !important;
    border-radius: 6px !important;
    line-height: 1 !important;
    font-weight: 700 !important;
    text-decoration: none !important;
}



        /* Perataan status universal: semua badge tetap utuh dan berada di tengah. */

        .status { display:inline-flex !important; align-items:center !important; justify-content:center !important;
            text-align:center !important; vertical-align:middle !important; box-sizing:border-box !important;
            width:max-content !important; min-width:120px !important; max-width:100% !important;
            height:auto !important; min-height:28px; padding:5px 12px !important;
            line-height:1.35 !important; white-space:normal !important; overflow-wrap:anywhere; }



/* Navigasi responsif khusus perangkat mobile */
.menu-toggle {
    display: none;
}

@media (max-width: 600px) {
    header.navbar {
        flex-wrap: wrap !important;
        align-items: center;
    }

    .navbar-home {
        flex: 0 1 auto;
        min-width: 0;
        gap: 10px;
    }

    .menu-toggle {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 40px;
        width: 40px;
        height: 40px;
        margin-left: auto;
        padding: 0;
        border: 1px solid rgba(255,255,255,.35);
        border-radius: 8px;
        background: rgba(255,255,255,.12);
        color: #fff;
        font-size: 23px;
        line-height: 1;
        cursor: pointer;
    }

    .nav-links {
        display: none !important;
        flex-direction: column !important;
        align-items: stretch !important;
        width: 100% !important;
        gap: 6px !important;
        margin: 8px 0 0 !important;
        padding: 8px !important;
        border-radius: 9px;
        background: rgba(255,255,255,.09);
    }

    .nav-links.is-open {
        display: flex !important;
    }

    .nav-links a {
        display: flex !important;
        flex: 0 0 auto !important;
        justify-content: flex-start !important;
        width: 100%;
        min-height: 38px;
        padding: 9px 12px !important;
    }
}
</style>

<link rel="stylesheet" href="{{ asset('css/lost-found-status.css') . '?v=20261119-2' }}">
<link rel="stylesheet" href="{{ asset('css/lost-found-actions.css') }}?v=20261119-1">

{{-- Breadcrumb Global --}}





<style id="mobile-navbar-unified-final">
@media (max-width: 600px) {

    /* Header mobile seragam */
    header.navbar {
        position: relative !important;
        top: auto !important;
        left: auto !important;
        right: auto !important;
        display: flex !important;
        flex-wrap: wrap !important;
        align-items: center !important;
        width: 100% !important;
        min-height: 64px !important;
        height: auto !important;
        margin: 0 !important;
        padding: 10px 14px !important;
        background: #4b2d73 !important;
        color: #fff !important;
        border: 0 !important;
        border-radius: 0 !important;
        overflow: visible !important;
        isolation: isolate !important;
        z-index: 3000 !important;
    }

    header.navbar .navbar-home {
        min-width: 0;
        max-width: calc(100% - 55px);
        color: #fff !important;
        text-decoration: none !important;
    }

    header.navbar .brand {
        color: #fff !important;
    }

    /* Tombol hamburger */
    header.navbar .menu-toggle {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        flex: 0 0 40px !important;
        width: 40px !important;
        height: 40px !important;
        margin-left: auto !important;
        position: relative !important;
        z-index: 3010 !important;
        cursor: pointer !important;
    }

    /* Panel dropdown: tidak mendorong konten */
    header.navbar > .nav-links,
    header.navbar > .nav-links:not(.is-open) {
        display: flex !important;
        flex-direction: column !important;
        align-items: stretch !important;
        gap: 6px !important;
        position: absolute !important;
        top: 100% !important;
        left: 0 !important;
        right: 0 !important;
        width: 100% !important;
        height: auto !important;
        margin: 0 !important;
        padding: 10px 14px 14px !important;
        box-sizing: border-box !important;
        background: #4b2d73 !important;
        border: 0 !important;
        border-radius: 0 0 12px 12px !important;
        box-shadow: 0 10px 22px rgba(25,15,38,.22) !important;
        z-index: 3005 !important;
        opacity: 0 !important;
        visibility: hidden !important;
        pointer-events: none !important;
        transform: translateY(-7px) !important;
        transition: opacity .20s ease, transform .20s ease, visibility .20s ease !important;
    }

    header.navbar > .nav-links.is-open {
        opacity: 1 !important;
        visibility: visible !important;
        pointer-events: auto !important;
        transform: translateY(0) !important;
    }

    /* Semua menu sama ukuran */
    header.navbar > .nav-links > a,
    header.navbar > .nav-links > a.register-button,
    header.navbar > .nav-links > a.register-button:hover,
    header.navbar > .nav-links > a.register-button.active {
        display: flex !important;
        align-items: center !important;
        justify-content: flex-start !important;
        flex: 0 0 40px !important;
        width: 100% !important;
        min-width: 100% !important;
        max-width: 100% !important;
        height: 40px !important;
        min-height: 40px !important;
        max-height: 40px !important;
        margin: 0 !important;
        padding: 0 12px !important;
        box-sizing: border-box !important;
        border: 0 !important;
        border-radius: 6px !important;
        background: rgba(255,255,255,.13) !important;
        color: #fff !important;
        font-size: 13px !important;
        line-height: 1 !important;
        text-decoration: none !important;
        position: relative !important;
        pointer-events: auto !important;
        touch-action: manipulation !important;
    }

    /* Tulisan Daftar tepat di tengah */
    header.navbar > .nav-links > a.register-button,
    header.navbar > .nav-links > a.register-button:hover,
    header.navbar > .nav-links > a.register-button.active {
        justify-content: center !important;
        text-align: center !important;
        background: #7040a5 !important;
        font-weight: 700 !important;
    }

    /* Ruang bawah agar konten tidak menempel tepi layar */
    body {
        padding-bottom: max(48px, calc(env(safe-area-inset-bottom) + 36px)) !important;
    }

    main {
        height: auto !important;
        min-height: 0 !important;
        padding-bottom: 48px !important;
    }

    .form-container {
        margin-bottom: 24px !important;
    }
}

@media (max-width: 600px) and (prefers-reduced-motion: reduce) {
    header.navbar > .nav-links {
        transition: none !important;
    }
}
</style>
<style id="mobile-navbar-desktop-visibility-fix">

/* Desktop: hamburger wajib tersembunyi */
@media (min-width: 601px) {
    header.navbar .menu-toggle {
        display: none !important;
    }
}

/* Mobile: hamburger tampil dan panel punya jarak yang cukup */
@media (max-width: 600px) {
    header.navbar .menu-toggle {
        display: inline-flex !important;
    }

    header.navbar > .nav-links {
        padding: 12px 14px 20px !important;
        gap: 8px !important;
    }

    header.navbar > .nav-links > a {
        margin: 0 !important;
    }

    header.navbar > .nav-links > a.register-button {
        margin-bottom: 4px !important;
    }
}

</style>
<style id="mobile-hamburger-icon-polish-final">

/* Desktop: tombol hamburger tidak ditampilkan */
@media (min-width: 601px) {
    header.navbar .menu-toggle {
        display: none !important;
    }
}

/* Tampilan tombol hamburger dan tombol tutup pada HP */
@media (max-width: 600px) {
    header.navbar .menu-toggle {
        appearance: none !important;
        -webkit-appearance: none !important;

        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;

        flex: 0 0 40px !important;
        width: 40px !important;
        min-width: 40px !important;
        max-width: 40px !important;
        height: 40px !important;
        min-height: 40px !important;
        max-height: 40px !important;

        margin: 0 0 0 auto !important;
        padding: 0 !important;

        background: transparent !important;
        background-color: transparent !important;
        color: #ffffff !important;

        border: 1px solid rgba(255,255,255,.45) !important;
        border-radius: 9px !important;
        box-shadow: none !important;

        font-family: Arial, sans-serif !important;
        font-size: 24px !important;
        font-weight: 400 !important;
        line-height: 1 !important;
        text-align: center !important;

        cursor: pointer !important;
        position: relative !important;
        z-index: 3010 !important;
        opacity: 1 !important;
        visibility: visible !important;
        touch-action: manipulation !important;
    }

    header.navbar .menu-toggle:focus,
    header.navbar .menu-toggle:focus-visible {
        outline: 2px solid rgba(255,255,255,.65) !important;
        outline-offset: 2px !important;
    }

    header.navbar .menu-toggle:active {
        background: rgba(255,255,255,.12) !important;
    }
}

</style>
</head>

<body>

<header class="navbar">

    <a href="{{ route('home') }}" class="navbar-home" aria-label="Kembali ke Beranda">
    <div class="logo">
        <img src="{{ asset('images/gunadarma-logo.png') }}" alt="Logo Universitas Gunadarma">
    </div>
    <div class="brand">Lost &amp; Found Gundar</div>
</a>

    <button type="button"
    class="menu-toggle"
    aria-label="Buka menu navigasi"
    aria-controls="mobile-navigation"
    aria-expanded="false">☰</button>
<nav class="nav-links" id="mobile-navigation">
        <a
            href="{{ route('home') }}"
            class="{{ request()->routeIs('home') ? 'active' : '' }}"
            {{ request()->routeIs('home') ? 'aria-current=page' : '' }}
        >Beranda</a>

        <a
            href="{{ route('public.barang.index') }}"
            class="active"
            aria-current="page"
        >Cari Barang</a>

        @if (session()->has('auth'))
            @php
                $role = session('auth.role');
                $dashboardRoute = match ($role) {
                    'super_admin' => 'dashboard.super-admin',
                    'admin_kampus' => 'dashboard.admin',
                    'satpam' => 'dashboard.satpam',
                    'pelapor' => 'dashboard.pelapor',
                    default => 'login',
                };
            @endphp

            <a href="{{ route($dashboardRoute) }}">Dashboard</a>
        @else
            <a href="{{ route('login') }}">Masuk</a>
            <a href="{{ route('register') }}" class="register-button">Daftar</a>
        @endif
    </nav>

</header>

<main class="detail-container">

    <section>

        @if($barang->foto->isNotEmpty())
            @php
                $fotoUtama = $barang->foto->firstWhere('is_utama', true)
                    ?? $barang->foto->first();
            @endphp

            <div class="main-photo" id="main-photo-gallery">
                @if($barang->foto->count() > 1)
                    <button type="button" class="gallery-arrow prev" id="gallery-prev" aria-label="Foto sebelumnya"><span class="gallery-arrow-icon"></span></button>
                    <button type="button" class="gallery-arrow next" id="gallery-next" aria-label="Foto berikutnya"><span class="gallery-arrow-icon"></span></button>
                @endif
                <img
                    id="main-gallery-image"
                    src="{{ app(\App\Services\FileStorageService::class)->url($fotoUtama->path_foto) }}"
                    alt="Foto {{ $barang->nama_publik }}"
                    data-gallery-index="0"
                >
            </div>

            @if($barang->foto->count() > 1)
                <div class="thumbnail-grid" id="thumbnail-gallery">
                    @foreach($barang->foto->sortByDesc(fn ($foto) => (int) $foto->is_utama)->values() as $index => $foto)
                        <button
                            type="button"
                            class="thumbnail {{ $foto->id_foto === $fotoUtama->id_foto ? 'active' : '' }}"
                            data-gallery-src="{{ app(\App\Services\FileStorageService::class)->url($foto->path_foto) }}"
                            data-gallery-index="{{ $index }}"
                            aria-label="Tampilkan foto {{ $index + 1 }}"
                            aria-pressed="{{ $foto->id_foto === $fotoUtama->id_foto ? 'true' : 'false' }}"
                        >
                            <img
                                src="{{ app(\App\Services\FileStorageService::class)->url($foto->path_foto) }}"
                                alt="Thumbnail foto {{ $index + 1 }}"
                            >
                        </button>
                    @endforeach
                </div>
            @endif
        @else
            <div class="main-photo">
                Foto belum tersedia
            </div>
        @endif

    </section>

    <section class="detail-info">

        <h1>{{ $barang->nama_publik }}</h1>

        <span class="status status-approved">Dipublikasikan</span>

        <table class="information-table">
            <tr>
                <th>Kategori</th>
                <td>{{ $barang->kategori }}</td>
            </tr>

            <tr>
                <th>Kampus</th>
                <td>{{ $barang->kampus->nama_kampus ?? '-' }}</td>
            </tr>

            <tr>
                <th>Tanggal Ditemukan</th>
                <td>{{ $barang->tanggal_ditemukan->translatedFormat('d M Y') }}</td>
            </tr>

            <tr>
                <th>Lokasi Ditemukan</th>
                <td>{{ $barang->lokasi_ditemukan }}</td>
            </tr>
        </table>

        <h3 class="description-title">Deskripsi Publik</h3>

        <div class="description">
            {{ $barang->deskripsi_publik ?: 'Tidak ada deskripsi tambahan.' }}
        </div>

        <div class="privacy-note">
            &#9432; Detail rahasia tidak ditampilkan. Pemilik akan diminta
            menjelaskan ciri khusus saat mengajukan klaim.
        </div>

        <div class="actions">

            <a
                href="{{ route('pelapor.klaim.show', $barang->id_barang) }}"
                class="action-button action-primary"
            >
                Ajukan Klaim Barang Ini
            </a>

            <a
                href="{{ route('pelapor.laporan-kehilangan.create') }}"
                class="action-button action-secondary"
            >
                Bukan barang saya? Buat Laporan Kehilangan
            </a>

        </div>

        @if (!session()->has('auth'))
            <p class="login-note">
                Pengunjung yang belum login akan diarahkan ke halaman Login terlebih dahulu.
            </p>
        @endif

    </section>

</main>

<script id="photo-gallery-script">
document.addEventListener('DOMContentLoaded', function () {
    const mainPhoto = document.getElementById('main-photo-gallery');
    const mainImage = document.getElementById('main-gallery-image');
    const gallery = document.getElementById('thumbnail-gallery');

    if (!mainPhoto || !mainImage || !gallery) return;

    const thumbnails = Array.from(
        gallery.querySelectorAll('[data-gallery-src]')
    );

    let activeIndex = thumbnails.findIndex(
        button => button.classList.contains('active')
    );

    if (activeIndex < 0) activeIndex = 0;

    const previousButton = document.getElementById('gallery-prev');
    const nextButton = document.getElementById('gallery-next');
    function showPhoto(index) {
        if (index < 0 || index >= thumbnails.length) return;

        activeIndex = index;

        const selected = thumbnails[index];
        mainImage.src = selected.dataset.gallerySrc;
        mainImage.alt = selected.querySelector('img')?.alt || 'Foto barang';
        mainImage.dataset.galleryIndex = String(index);

        thumbnails.forEach((button, i) => {
            const active = i === index;
            button.classList.toggle('active', active);
            button.setAttribute('aria-pressed', String(active));
        });
    }

    thumbnails.forEach((button, index) => {
        button.addEventListener('click', function () {
            showPhoto(index);
        });
    });

    let startX = 0;
    let startY = 0;

    mainPhoto.addEventListener('touchstart', function (event) {
        if (!event.touches.length) return;

        startX = event.touches[0].clientX;
        startY = event.touches[0].clientY;
    }, { passive: true });

    mainPhoto.addEventListener('touchend', function (event) {
        if (!event.changedTouches.length) return;

        const deltaX = event.changedTouches[0].clientX - startX;
        const deltaY = event.changedTouches[0].clientY - startY;

        if (Math.abs(deltaX) < 45 || Math.abs(deltaX) < Math.abs(deltaY)) {
            return;
        }

        if (deltaX < 0) {
            showPhoto((activeIndex + 1) % thumbnails.length);
        } else {
            showPhoto((activeIndex - 1 + thumbnails.length) % thumbnails.length);
        }
    }, { passive: true });

    previousButton?.addEventListener('click', function () {
        showPhoto((activeIndex - 1 + thumbnails.length) % thumbnails.length);
    });

    nextButton?.addEventListener('click', function () {
        showPhoto((activeIndex + 1) % thumbnails.length);
    });

    mainPhoto.setAttribute('tabindex', '0');

    mainPhoto.addEventListener('keydown', function (event) {
        if (event.key === 'ArrowLeft') {
            event.preventDefault();
            showPhoto((activeIndex - 1 + thumbnails.length) % thumbnails.length);
        }

        if (event.key === 'ArrowRight') {
            event.preventDefault();
            showPhoto((activeIndex + 1) % thumbnails.length);
        }
    });
    showPhoto(activeIndex);
});
</script>

<script id="mobile-menu-script">
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.menu-toggle').forEach(function (button) {
        const nav = document.getElementById(button.getAttribute('aria-controls'));
        if (!nav) return;

        function closeMenu() {
            nav.classList.remove('is-open');
            button.setAttribute('aria-expanded', 'false');
            button.setAttribute('aria-label', 'Buka menu navigasi');
            button.textContent = '☰';
        }

        button.addEventListener('click', function () {
            const isOpen = nav.classList.toggle('is-open');
            button.setAttribute('aria-expanded', String(isOpen));
            button.setAttribute(
                'aria-label',
                isOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi'
            );
            button.textContent = isOpen ? '×' : '☰';
        });

        nav.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', closeMenu);
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') closeMenu();
        });
    });
});
</script>
</body>
</html>
