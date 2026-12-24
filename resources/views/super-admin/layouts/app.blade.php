<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('images/gunadarma-logo.png') }}">
    <title>@yield('title', 'Super Admin - Lost &amp; Found')</title>

    <style>
        * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            min-height: 100%;
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            color: #333;
        }

        .sa-shell {
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sa-sidebar {
            position: fixed;
            z-index: 1000;
            top: 0;
            bottom: 0;
            left: 0;
            width: 220px;
            height: 100vh;
            overflow-y: auto;
            background: #4b2d73;
            color: #fff;
            padding: 25px 10px 20px;
        }

        /* LOGO DAN IDENTITAS */
        .sa-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 5px;
            margin: 0 0 30px;
            color: #fff;
        }

        .sa-logo {
            width: 42px;
            height: 42px;
            flex: 0 0 42px;
            border: 1px solid #aaa;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 10px;
            font-weight: 400;
            border: 0;
        }

        .sa-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }

        .sa-brand-name {
            color: #fff;
            font-size: 13px;
            line-height: 1.3;
            font-weight: 700;
        }

        .sa-brand-role {
            margin-top: 4px;
            color: #ccc;
            font-size: 10px;
            font-weight: 400;
        }

        /* NAVIGASI */
        .sa-nav {
            display: block;
            width: 100%;
            margin-top: 15px;
            padding: 0;
        }

        .sa-nav a {
            display: block;
            width: 100%;
            padding: 12px 10px;
            margin: 0 0 5px;
            color: #fff;
            background: transparent;
            text-decoration: none;
            border: 0;
            border-radius: 0;
            font: 13px Arial, sans-serif;
            line-height: 1.25;
        }

        .sa-nav a:hover,
        .sa-nav a.active {
            background: #7040a5;
            color: #fff;
        }

        /* TOMBOL KELUAR */
        .sa-sidebar form {
            display: block;
            margin: 15px 0 0;
            padding: 0;
        }

        .sa-sidebar form button {
            display: block;
            width: 100%;
            padding: 12px 10px;
            margin: 0;
            border: 0;
            border-radius: 0;
            background: transparent;
            color: #fff;
            text-align: left;
            cursor: pointer;
            font: 13px Arial, sans-serif;
            box-shadow: none;
        }

        .sa-sidebar form button:hover {
            background: #5c328b;
        }

        /* KONTEN UTAMA */
        .sa-main {
            min-height: 100vh;
            margin-left: 220px;
            min-width: 0;
        }

        /* HEADER */
        .sa-topbar {
            min-height: 56px;
            padding: 17px 24px;
            background: #eee7f5;
            border-bottom: 1px solid #c9b2e6;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .sa-topbar h1 {
            margin: 0;
            font-size: 20px;
            font-weight: 700;
        }

        .sa-user {
            font-size: 12px;
            color: #555;
            text-align: right;
        }

        /* AREA KONTEN */
        .sa-content {
            padding: 20px;
            min-width: 0;
        }

        .sa-card {
            background: #fff;
            border: 1px solid #ccc;
            padding: 18px;
            margin-bottom: 18px;
        }

        .sa-card h2,
        .sa-card h3 {
            margin: 0 0 15px;
        }

        .sa-description {
            margin: 0 0 18px;
            color: #666;
            line-height: 1.5;
        }

        .sa-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 9px;
            margin-bottom: 15px;
        }

        /* TOMBOL */
        .sa-btn {
            display: inline-block;
            padding: 10px 14px;
            border: 1px solid #777;
            border-radius: 4px;
            background: #fff;
            color: #333;
            text-decoration: none;
            text-align: center;
            cursor: pointer;
            font: 13px Arial, sans-serif;
        }

        .sa-btn-primary {
            background: #7040a5;
            border-color: #7040a5;
            color: #fff;
        }

        .sa-btn-primary:hover {
            background: #5c328b;
        }

        .sa-btn-danger {
            background: #b42318;
            border-color: #b42318;
            color: #fff;
        }

        .sa-btn-secondary {
            background: #eee;
        }

        /* ALERT */
        .sa-alert {
            padding: 11px 13px;
            margin: 0 0 15px;
            border: 1px solid #b7d7b9;
            background: #eef8ef;
            color: #245b2a;
        }

        .sa-alert-error {
            border-color: #e5b8b8;
            background: #fff1f1;
            color: #8b2525;
        }

        /* TABEL */
        .sa-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .sa-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            background: #fff;
        }

        .sa-table th,
        .sa-table td {
            padding: 11px 10px;
            border: 1px solid #ccc;
            text-align: left;
            vertical-align: top;
        }

        .sa-table th {
            background: #eee7f5;
            font-weight: 700;
            white-space: nowrap;
        }

        .sa-table tbody tr:nth-child(even) {
            background: #f8f8f8;
        }

        /* FORM */
        .sa-form-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 15px;
            max-width: 760px;
        }

        .sa-field label {
            display: block;
            margin-bottom: 6px;
            font-size: 13px;
            font-weight: 700;
        }

        .sa-field input,
        .sa-field select,
        .sa-field textarea {
            width: 100%;
            max-width: 100%;
            padding: 10px 11px;
            border: 1px solid #aaa;
            border-radius: 4px;
            background: #fff;
            color: #333;
            font: 13px Arial, sans-serif;
        }

        .sa-field textarea {
            min-height: 105px;
            resize: vertical;
        }

        .sa-error {
            margin: 5px 0 0;
            color: #b42318;
            font-size: 12px;
        }

        .sa-pagination {
            margin-top: 18px;
        }

        /* FILTER */
        .sa-filter {
            display: flex;
            flex-wrap: wrap;
            align-items: end;
            gap: 12px;
            padding: 15px;
            margin-bottom: 16px;
            background: #f8f8f8;
            border: 1px solid #ccc;
        }

        .sa-filter .sa-field {
            min-width: 170px;
        }

        /* RESPONSIVE */
        @media (max-width: 700px) {
            .sa-sidebar {
                width: 190px;
                padding: 18px 8px;
            }

            .sa-main {
                margin-left: 190px;
            }

            .sa-brand {
                font-size: 15px;
            }

            .sa-nav a {
                font-size: 12px;
                padding: 10px 7px;
            }

            .sa-content {
                padding: 10px;
            }

            .sa-topbar {
                padding: 13px;
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>

    @stack('styles')


<style>
/* Standar visual Super Admin: tipografi, panel, tabel, tombol, dan formulir */
html,body{background:#f7f5fa;color:#30283a}
.sa-sidebar{background:#4b2d73}
.sa-logo{background:transparent;border:0}
.sa-logo img{background:transparent;object-fit:contain}
.sa-brand-name{font-size:15px}
.sa-brand-role{font-size:12px}
.sa-nav a,.sa-sidebar form button{font-size:14px;line-height:1.4;border-radius:6px}
.sa-nav a{padding:11px 12px;margin-bottom:5px}
.sa-nav a:hover,.sa-nav a.active,.sa-sidebar form button:hover{background:#7040a5}
.sa-main{background:#f7f5fa}
.sa-topbar{min-height:64px;padding:16px 26px;background:#fff;border-bottom:1px solid #eee8f2}
.sa-topbar h1{font-size:21px;line-height:1.35;color:#30283a}
.sa-user{font-size:13px;color:#62596b}
.sa-content{padding:24px 26px 34px}
.sa-card{background:#fff;border:1px solid #eee8f2;border-radius:10px;padding:22px 24px;margin-bottom:20px;box-shadow:0 2px 8px rgba(35,22,49,.05)}
.sa-card h2,.sa-card h3{font-size:18px;line-height:1.4;color:#30283a}
.sa-description{font-size:14px;line-height:1.6;color:#62596b}
.sa-actions{gap:9px}
.sa-btn{display:inline-flex;align-items:center;justify-content:center;min-height:38px;padding:9px 14px;border:1px solid #ddd6e5;border-radius:6px;background:#f4f1f7;color:#393142;text-decoration:none;text-align:center;font:600 14px Arial,sans-serif}
.sa-btn-primary{background:#4b2d73;border-color:#4b2d73;color:#fff}
.sa-btn-primary:hover{background:#6b5a7d;border-color:#6b5a7d}
.sa-btn-danger{background:#b42318;border-color:#b42318;color:#fff}
.sa-btn-secondary{background:#eef0f4;border-color:#e1dce8;color:#393142}
.sa-alert{padding:13px 15px;border:1px solid #b7d7b9;border-radius:7px;font-size:14px;line-height:1.5}
.sa-alert-error{border-color:#e5b8b8;background:#fff1f1;color:#8b2525}
.sa-table{font-size:14px!important;border-collapse:collapse}
.sa-table th,.sa-table td{padding:12px 13px;border:1px solid #e5e1e9;text-align:left;vertical-align:middle;font-size:14px;line-height:1.45}
.sa-table th{background:#f2edf7;color:#30283a}
.sa-table tbody tr:nth-child(even){background:#faf8fc}
.sa-table tbody tr:hover{background:#f6f1fa}
.sa-form-grid{gap:17px;max-width:820px}
.sa-field label{display:block;margin-bottom:7px;font-size:14px;font-weight:600;color:#393142}
.sa-field input,.sa-field select,.sa-field textarea{min-height:42px;padding:10px 12px;border:1px solid #d4cddc;border-radius:6px;background:#fff;color:#30283a;font:14px Arial,sans-serif}
.sa-field textarea{min-height:115px}
.sa-error{font-size:13px;line-height:1.45}
.sa-filter{padding:17px;background:#faf8fc;border:1px solid #eee8f2;border-radius:8px}
.sa-filter .sa-field{min-width:190px}
.sa-filter .sa-field input,.sa-filter .sa-field select{min-width:190px}
.sa-pagination{font-size:14px}
.sa-pagination a,.sa-pagination span{font-size:13px}
.sa-admin-table{font-size:14px!important}
.sa-admin-table th,.sa-admin-table td{padding:12px 10px;font-size:14px;line-height:1.45;border-color:#e5e1e9}
.sa-admin-table th{background:#f2edf7;color:#30283a}
.sa-admin-form-panel{min-height:0;padding:22px;border:1px solid #eee8f2;border-radius:9px;background:#fff;box-shadow:0 2px 8px rgba(35,22,49,.05)}
.sa-admin-form-panel h2{font-size:18px}
.sa-admin-field label{font-size:14px}
.sa-admin-field input,.sa-admin-field select{height:42px;padding:10px 12px;font:14px Arial,sans-serif}
.sa-admin-field small,.sa-admin-field .sa-error{font-size:13px;line-height:1.45}
.sa-admin-validation{padding:13px 16px;border-radius:7px;font-size:14px;line-height:1.5}
.sa-form-actions{display:flex;flex-wrap:wrap;gap:9px;margin-top:18px}
.sa-form-actions .sa-btn{min-height:42px}
@media(max-width:900px){
 .sa-admin-layout{grid-template-columns:1fr!important}
 .sa-admin-form-panel{min-height:0}
}
@media(max-width:700px){
 .sa-sidebar{width:190px;padding:16px 8px}
 .sa-main{margin-left:190px}
 .sa-content{padding:14px 12px 24px}
 .sa-topbar{padding:13px 14px;gap:8px}
 .sa-topbar h1{font-size:18px}
 .sa-user{font-size:12px}
 .sa-card{padding:17px 14px}
 .sa-nav a,.sa-sidebar form button{font-size:13px}
 .sa-table{min-width:680px}
}
</style>


    <style>
        .sa-main { margin-left:248px !important; }
        /* Standar sidebar lintas role: ukuran, tipografi, kategori, dan interaksi */
        .sa-sidebar {
            width:248px !important; min-width:248px !important; max-width:248px !important;
            box-sizing:border-box !important; padding:16px 12px 14px !important;
            background:#4b2d73 !important; color:#fff !important;
            font-family:Arial,sans-serif !important;
        }
        .sa-brand {
            min-height:72px !important; padding:0 4px 14px !important; margin:0 0 14px !important;
            display:flex !important; align-items:center !important; gap:11px !important;
            border-bottom:1px solid rgba(255,255,255,.16) !important;
            color:#fff !important; box-sizing:border-box !important;
        }
        .sa-logo {
            width:42px !important; height:42px !important; min-width:42px !important;
            flex:0 0 42px !important; object-fit:contain !important;
        }
        .sa-sidebar .admin-brand-text, .sa-sidebar .pelapor-brand strong,
        .sa-sidebar .sa-brand-name {
            color:#fff !important; font-size:14px !important; line-height:1.35 !important;
            font-weight:700 !important;
        }
        .sa-sidebar .admin-brand small, .sa-sidebar .pelapor-brand small,
        .sa-sidebar .sa-brand-role {
            display:block !important; margin-top:3px !important; color:#e6d9f3 !important;
            font-size:11px !important; line-height:1.35 !important; font-weight:400 !important;
        }
        .sa-nav {
            display:flex !important; flex-direction:column !important; align-items:stretch !important;
            gap:0 !important; width:100% !important; margin:0 !important; padding:0 !important;
            min-width:0 !important;
        }
        .sa-sidebar .nav-group {
            display:flex !important; flex-direction:column !important; gap:3px !important;
            margin:0 0 12px !important; padding:0 !important;
        }
        .sa-sidebar .nav-group-title {
            padding:7px 10px 5px !important; margin:0 !important;
            color:#d8c8e8 !important; font-size:10px !important; line-height:1.3 !important;
            font-weight:700 !important; letter-spacing:.09em !important;
            text-transform:uppercase !important;
        }
        .sa-nav a, .sa-nav button {
            display:flex !important; align-items:center !important; width:100% !important;
            min-height:40px !important; box-sizing:border-box !important;
            padding:9px 11px !important; margin:0 !important;
            border:0 !important; border-radius:7px !important;
            background:transparent !important; color:#f8f5fb !important;
            text-align:left !important; text-decoration:none !important;
            font-family:Arial,sans-serif !important; font-size:13px !important;
            font-weight:500 !important; line-height:1.35 !important;
            white-space:normal !important; cursor:pointer !important;
            transition:background .15s ease,color .15s ease !important;
        }
        .sa-nav a:hover, .sa-nav a.active, .sa-nav button:hover {
            background:#7040a5 !important; color:#fff !important;
        }
        .sa-sidebar .sidebar-logout {
            display:block !important; width:100% !important; margin:12px 0 0 !important;
            padding:12px 0 0 !important; border-top:1px solid rgba(255,255,255,.16) !important;
        }
        .sa-sidebar > form:not(.sidebar-logout) {
            display:block !important; width:100% !important; margin:12px 0 0 !important;
            padding:12px 0 0 !important; border-top:1px solid rgba(255,255,255,.16) !important;
        }
        .sa-sidebar .sidebar-logout button, .sa-sidebar > form:not(.sidebar-logout) button {
            display:flex !important; align-items:center !important; width:100% !important;
            min-height:40px !important; padding:9px 11px !important; margin:0 !important;
            border:0 !important; border-radius:7px !important; background:transparent !important;
            color:#f8f5fb !important; text-align:left !important; cursor:pointer !important;
            font:500 13px/1.35 Arial,sans-serif !important; box-shadow:none !important;
        }
        .sa-sidebar .sidebar-logout button:hover, .sa-sidebar > form:not(.sidebar-logout) button:hover {
            background:#7040a5 !important; color:#fff !important;
        }
        @media(max-width:760px) {
            .sa-sidebar {
                position:relative !important; top:auto !important; bottom:auto !important; left:auto !important;
                width:100% !important; min-width:0 !important; max-width:none !important;
                height:auto !important; min-height:0 !important; max-height:none !important;
                overflow:visible !important; padding:12px !important;
            }
            .sa-nav { display:grid !important; grid-template-columns:repeat(auto-fit,minmax(145px,1fr)) !important; gap:8px !important; }
            .sa-sidebar .nav-group { margin:0 0 8px !important; }
            .sa-sidebar .nav-group-title { padding:5px 8px !important; }
            .sa-sidebar .sidebar-logout, .sa-sidebar > form:not(.sidebar-logout) {
                margin-top:8px !important; padding-top:8px !important;
            }
            .sa-main { margin-left:0 !important; }
        }
    </style>



    <style>
        /* Pagination riwayat aktivitas Super Admin */
        .sa-content .sa-pagination { margin-top:18px; }
        .sa-content .sa-pagination-nav { display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:12px 18px; width:100%; font-family:Arial,sans-serif; }
        .sa-content .sa-pagination-info { color:#64748b; font-size:13px; line-height:1.5; }
        .sa-content .sa-pagination-list { display:flex; flex-wrap:wrap; align-items:center; gap:6px; }
        .sa-content .sa-pagination-list a, .sa-content .sa-pagination-list span { box-sizing:border-box; }
        .sa-content .sa-page-control, .sa-content .sa-page-number { display:inline-flex; align-items:center; justify-content:center; min-height:34px; padding:0 11px; border:1px solid #e2d8ec; border-radius:8px; background:#fff; color:#5b347d; font-size:13px; font-weight:600; line-height:1; text-decoration:none; transition:background .15s ease,border-color .15s ease,color .15s ease; }
        .sa-content .sa-page-number { min-width:34px; padding:0 9px; }
        .sa-content a.sa-page-control:hover, .sa-content a.sa-page-number:hover { border-color:#8b5ab5; background:#f7f1fc; color:#4b246e; }
        .sa-content .sa-page-number.is-active { border-color:#7040a5; background:#7040a5; color:#fff; cursor:default; }
        .sa-content .sa-page-control.is-disabled, .sa-content .sa-page-ellipsis { color:#a1a1aa; cursor:not-allowed; }
        .sa-content .sa-page-control.is-disabled { background:#f8fafc; border-color:#e5e7eb; }
        @media(max-width:600px) { .sa-content .sa-pagination-nav { align-items:flex-start; flex-direction:column; } .sa-content .sa-pagination-list { gap:5px; } }
            /* Standar tombol hapus Super Admin */
        .sa-content button.btn-delete,
        .sa-content .btn-delete {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            min-width: 76px !important;
            min-height: 38px !important;
            padding: 8px 13px !important;
            border: 1px solid #b42318 !important;
            border-radius: 6px !important;
            background: #c62828 !important;
            color: #fff !important;
            font-family: Arial, sans-serif !important;
            font-size: 13px !important;
            font-weight: 600 !important;
            line-height: 1.2 !important;
            text-decoration: none !important;
            cursor: pointer !important;
            box-shadow: none !important;
        }
        .sa-content button.btn-delete:hover,
        .sa-content .btn-delete:hover {
            background: #a91f1f !important;
            border-color: #941b1b !important;
            color: #fff !important;
        }
        .sa-content button.btn-delete:focus-visible,
        .sa-content .btn-delete:focus-visible {
            outline: 3px solid rgba(198,40,40,.25) !important;
            outline-offset: 2px !important;
        }

    </style>

    <link rel="stylesheet" href="{{ asset('css/lostfound-filters.css') }}">
    <link rel="stylesheet" href="{{ asset('css/lost-found-status.css') }}">
    <link rel="stylesheet" href="{{ asset('css/lost-found-sidebar-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('css/lost-found-actions.css') }}?v=20261119-1">

    {{-- Breadcrumb Global --}}
<style>

/* Password toggle control: scoped so it cannot inherit global button sizing */
button.lf-password-toggle,
button.lf-password-toggle:hover,
button.lf-password-toggle:focus,
button.lf-password-toggle:focus-visible {
 position:absolute!important;right:6px!important;z-index:20!important;
 display:inline-flex!important;align-items:center!important;justify-content:center!important;
 width:34px!important;min-width:34px!important;max-width:34px!important;
 height:32px!important;min-height:32px!important;max-height:32px!important;
 margin:0!important;padding:0!important;border:0!important;border-radius:5px!important;
 background:transparent!important;box-shadow:none!important;color:#6b5a7d!important;
 text-align:center!important;line-height:1!important;cursor:pointer!important;
}
button.lf-password-toggle:hover{background:#f1ebf7!important}
button.lf-password-toggle:focus-visible{outline:2px solid #7040a5!important;outline-offset:1px!important}
button.lf-password-toggle svg{display:block!important;width:21px!important;height:21px!important;min-width:21px!important;min-height:21px!important;stroke:currentColor!important;pointer-events:none!important}

</style>

<style>
/* FIX MOBILE OFFCANVAS SUPER ADMIN */
.sa-mobile-menu-toggle,
.sa-sidebar-overlay {
    display: none;
}

@media (max-width: 760px) {
    .sa-sidebar {
        position: fixed !important;
        top: 0 !important;
        bottom: 0 !important;
        left: 0 !important;
        width: min(280px, 85vw) !important;
        min-width: 0 !important;
        max-width: 280px !important;
        height: 100vh !important;
        height: 100dvh !important;
        max-height: 100dvh !important;
        overflow-x: hidden !important;
        overflow-y: auto !important;
        box-sizing: border-box !important;
        z-index: 1201 !important;
        transform: translateX(-105%) !important;
        transition: transform .25s ease !important;
        box-shadow: 4px 0 18px rgba(0,0,0,.18) !important;
    }

    .sa-sidebar.is-open {
        transform: translateX(0) !important;
    }

    .sa-sidebar-overlay {
        display: block !important;
        position: fixed !important;
        inset: 0 !important;
        z-index: 1200 !important;
        background: rgba(20,12,30,.48) !important;
        opacity: 0 !important;
        visibility: hidden !important;
        pointer-events: none !important;
        transition: opacity .25s ease, visibility .25s ease !important;
    }

    .sa-sidebar-overlay.is-visible {
        opacity: 1 !important;
        visibility: visible !important;
        pointer-events: auto !important;
    }

    .sa-main {
        width: 100% !important;
        min-width: 0 !important;
        margin: 0 !important;
    }

    .sa-topbar {
        display: flex !important;
        flex-direction: row !important;
        align-items: center !important;
        justify-content: flex-start !important;
        gap: 12px !important;
        min-height: 60px !important;
        padding: 10px 14px !important;
    }

    .sa-mobile-menu-toggle {
        display: inline-flex !important;
        flex: 0 0 40px !important;
        width: 40px !important;
        height: 40px !important;
        padding: 9px !important;
        flex-direction: column !important;
        justify-content: center !important;
        align-items: center !important;
        gap: 5px !important;
        border: 1px solid #e5dced !important;
        border-radius: 8px !important;
        background: #fff !important;
        cursor: pointer !important;
    }

    .sa-mobile-menu-toggle span {
        display: block !important;
        width: 19px !important;
        height: 2px !important;
        border-radius: 2px !important;
        background: #4b2d73 !important;
    }

    .sa-topbar h1 {
        min-width: 0 !important;
        margin: 0 !important;
        font-size: 17px !important;
        overflow-wrap: anywhere !important;
    }

    .sa-user {
        margin-left: auto !important;
        font-size: 12px !important;
        text-align: right !important;
    }

    body.sa-sidebar-open {
        overflow: hidden !important;
    }
}

/* FIX TINGGI PENUH SIDEBAR SUPER ADMIN */
@media (max-width: 760px) {
    .sa-sidebar {
        top: 0 !important;
        bottom: 0 !important;
        left: 0 !important;
        height: auto !important;
        min-height: 100vh !important;
        min-height: 100dvh !important;
        max-height: none !important;
        box-sizing: border-box !important;
    }

    .sa-sidebar-overlay {
        inset: 0 !important;
    }
}
</style>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.css">
    <style>
        .flatpickr-alt-input {
            cursor: pointer;
            background-color: #fff;
            box-sizing: border-box;
        }
        .flatpickr-calendar {
            z-index: 9999;
        }
    </style>
    <style>
        /* lf-ui-polish-v1: panah dropdown select tidak mepet */
        html body select:not([multiple]):not([size]):not(.flatpickr-monthDropdown-months) {
            -webkit-appearance: none !important;
            -moz-appearance: none !important;
            appearance: none !important;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%233f344d' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E") !important;
            background-repeat: no-repeat !important;
            background-position: right 14px center !important;
            background-size: 16px 16px !important;
            padding-right: 42px !important;
            cursor: pointer;
        }
        html body select:not([multiple]):not([size]):not(.flatpickr-monthDropdown-months)::-ms-expand {
            display: none;
        }
        html body select:not([multiple]):not([size]):not(.flatpickr-monthDropdown-months):disabled {
            cursor: not-allowed;
        }
        /* lf-ui-polish-v1: tombol Ubah & Nonaktifkan/Aktifkan sejajar ke samping */
        html body .sa-admin-action-cell,
        html body td:has(.sa-kampus-row-actions) {
            white-space: nowrap !important;
        }
        html body .sa-admin-row-actions {
            display: inline-flex !important;
            flex-wrap: nowrap !important;
            align-items: center !important;
            gap: 8px !important;
            white-space: nowrap !important;
        }
        html body .sa-admin-row-actions form {
            display: inline-flex !important;
            align-items: center !important;
            margin: 0 !important;
            flex: 0 0 auto !important;
        }
        html body .sa-admin-row-actions .sa-btn {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: auto !important;
            min-width: 0 !important;
            height: 36px !important;
            min-height: 36px !important;
            margin: 0 !important;
            padding: 0 12px !important;
            white-space: nowrap !important;
            font-size: 13px !important;
            line-height: 1 !important;
            box-sizing: border-box !important;
            flex: 0 0 auto !important;
        }
    </style>
    <style>
        /* lf-ui-polish-v4: rapikan kolom Aksi tabel Admin */
        html body .sa-admin-table-wrap .sa-admin-table {
            width: 100% !important;
            min-width: 820px !important;
            table-layout: auto !important;
        }
        html body .sa-admin-table-wrap .sa-admin-table th,
        html body .sa-admin-table-wrap .sa-admin-table td {
            width: auto !important;
        }
        html body .sa-admin-table-wrap .sa-admin-table th:last-child,
        html body .sa-admin-table-wrap .sa-admin-table td:last-child,
        html body .sa-admin-table-wrap .sa-admin-table td.sa-admin-action-cell {
            width: 1% !important;
            white-space: nowrap !important;
            text-align: center !important;
            overflow: visible !important;
        }
        html body .sa-admin-table-wrap .sa-admin-row-actions {
            display: inline-flex !important;
            flex-direction: row !important;
            flex-wrap: nowrap !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 8px !important;
            width: auto !important;
            white-space: nowrap !important;
        }
        html body .sa-admin-table-wrap .sa-admin-row-actions > a,
        html body .sa-admin-table-wrap .sa-admin-row-actions > form {
            display: inline-flex !important;
            flex: 0 0 auto !important;
            width: auto !important;
            min-width: 0 !important;
            margin: 0 !important;
        }
        html body .sa-admin-table-wrap .sa-admin-row-actions .sa-btn {
            display: inline-flex !important;
            flex: 0 0 auto !important;
            align-items: center !important;
            justify-content: center !important;
            width: auto !important;
            min-width: 0 !important;
            max-width: none !important;
            height: 36px !important;
            min-height: 36px !important;
            padding: 0 14px !important;
            margin: 0 !important;
            font-size: 13px !important;
            line-height: 1 !important;
            white-space: nowrap !important;
            box-sizing: border-box !important;
        }
    </style>
</head>

<body>
    <div class="sa-shell">

        @include('super-admin.partials.sidebar')
        <div class="sa-sidebar-overlay" id="saSidebarOverlay" aria-hidden="true"></div>

        <main class="sa-main">

            <header class="sa-topbar">
                <button type="button" class="sa-mobile-menu-toggle"
                    id="saMobileMenuToggle" aria-controls="saSidebar"
                    aria-expanded="false" aria-label="Buka menu navigasi">
                    <span></span><span></span><span></span>
                </button>
                <h1>@yield('heading', 'Super Admin')</h1>

                <div class="sa-user">
                    {{ session('auth.nama', 'Super Admin') }} | Super Admin
                </div>
            </header>

            <section class="sa-content">

                @if (session('success'))
                    <div class="sa-alert">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="sa-alert sa-alert-error">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')

            </section>
        </main>
    </div>

<script id="lf-password-toggle-script">
(function(){
 function icon(show){return show
 ? '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3l18 18"></path><path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"></path><path d="M9.9 5.2A11.4 11.4 0 0 1 12 5c6.4 0 10 7 10 7a15.8 15.8 0 0 1-3.2 4.1"></path><path d="M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7c1.1 0 2.1-.2 3-.5"></path></svg>'
 : '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.5 12s3.5-6.5 9.5-6.5 9.5 6.5 9.5 6.5-3.5 6.5-9.5 6.5S2.5 12 2.5 12Z"></path><circle cx="12" cy="12" r="2.5" fill="currentColor" stroke="none"></circle></svg>';}
 function init(){
  document.querySelectorAll('input[type="password"]:not([data-lf-toggle-ready])').forEach(function(input){
   var parent=input.parentElement;if(!parent)return;
   input.dataset.lfToggleReady='1';
   if(getComputedStyle(parent).position==='static')parent.style.position='relative';
   input.style.setProperty('padding-right','48px','important');
   var b=document.createElement('button');b.type='button';b.className='lf-password-toggle';
   b.setAttribute('aria-label','Tampilkan kata sandi');b.setAttribute('aria-pressed','false');b.innerHTML=icon(false);
   b.addEventListener('click',function(){var show=input.type==='password';input.type=show?'text':'password';b.innerHTML=icon(show);b.setAttribute('aria-label',show?'Sembunyikan kata sandi':'Tampilkan kata sandi');b.setAttribute('aria-pressed',show?'true':'false');input.focus();});
   parent.appendChild(b);
   function place(){b.style.setProperty('top',(input.offsetTop+Math.max(0,(input.offsetHeight-32)/2))+'px','important');}
   place();window.addEventListener('resize',place);
  });
 }
 if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init);else init();
})();
</script>


<script id="super-admin-mobile-sidebar-script">
(function () {
    const sidebar = document.querySelector('.sa-sidebar');
    const toggle = document.getElementById('saMobileMenuToggle');
    const overlay = document.getElementById('saSidebarOverlay');

    if (!sidebar || !toggle || !overlay) return;


    function openMenu() {
        sidebar.scrollTop = 0;
        sidebar.classList.add('is-open');
        overlay.classList.add('is-visible');
        document.body.classList.add('sa-sidebar-open');
        toggle.setAttribute('aria-expanded', 'true');
        toggle.setAttribute('aria-label', 'Tutup menu navigasi');
    }

    function closeMenu() {
        sidebar.classList.remove('is-open');
        overlay.classList.remove('is-visible');
        document.body.classList.remove('sa-sidebar-open');
        toggle.setAttribute('aria-expanded', 'false');
        toggle.setAttribute('aria-label', 'Buka menu navigasi');
    }

    toggle.addEventListener('click', function () {
        if (sidebar.classList.contains('is-open')) {
            closeMenu();
        } else {
            openMenu();
        }
    });

    overlay.addEventListener('click', closeMenu);

    sidebar.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', closeMenu);
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeMenu();
    });

    window.addEventListener('resize', function () {
        if (window.innerWidth > 760) closeMenu();
    });
})();
</script>

@include('shared.confirmation-modal')
    <script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/l10n/id.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof flatpickr !== 'function') {
                return;
            }
            if (flatpickr.l10ns && flatpickr.l10ns.id) {
                flatpickr.localize(flatpickr.l10ns.id);
            }

            document.querySelectorAll('input[type="date"]').forEach(function (el) {
                if (el._flatpickr) {
                    return;
                }

                var isRequired = el.hasAttribute('required');
                var originalPlaceholder = el.getAttribute('placeholder') || 'Pilih tanggal';
                var originalAriaLabel = el.getAttribute('aria-label');

                flatpickr(el, {
                    dateFormat: 'Y-m-d',
                    altInput: true,
                    altFormat: 'd M Y',
                    altInputClass: 'flatpickr-alt-input',
                    allowInput: true,
                    disableMobile: true,
                    minDate: el.getAttribute('min') || undefined,
                    maxDate: el.getAttribute('max') || undefined,
                    onReady: function (selectedDates, dateStr, instance) {
                        var visible = instance.altInput;
                        if (!visible) {
                            return;
                        }

                        visible.setAttribute('autocomplete', 'off');
                        visible.setAttribute('placeholder', originalPlaceholder);
                        if (originalAriaLabel) {
                            visible.setAttribute('aria-label', originalAriaLabel);
                        }

                        // Pindahkan validasi HTML5 required ke input yang terlihat
                        if (isRequired) {
                            el.required = false;
                            visible.required = true;
                        }

                        // Cegah ketikan tanggal acak; Backspace/Delete mengosongkan tanggal
                        visible.addEventListener('keydown', function (e) {
                            if (e.key === 'Tab' || e.key === 'Enter' || e.key === 'Escape') {
                                return;
                            }
                            if (e.key === 'Backspace' || e.key === 'Delete') {
                                e.preventDefault();
                                instance.clear();
                                el.dispatchEvent(new Event('input', { bubbles: true }));
                                return;
                            }
                            e.preventDefault();
                        });

                        // Klik pada <label for="..."> membuka kalender
                        if (el.id) {
                            var label = document.querySelector('label[for="' + el.id.replace(/"/g, '\\"') + '"]');
                            if (label) {
                                label.addEventListener('click', function (e) {
                                    e.preventDefault();
                                    instance.open();
                                });
                            }
                        }
                    },
                    onChange: function () {
                        // Picu event input agar pratinjau JS (mis. create.blade.php) ikut terbarui
                        el.dispatchEvent(new Event('input', { bubbles: true }));
                    }
                });
            });
        });
    </script>
</body>
</html>
