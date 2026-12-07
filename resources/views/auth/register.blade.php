<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="icon" type="image/png" href="{{ asset('images/gunadarma-logo.png') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Lost & Found Gundar</title>

    <style>
        *{box-sizing:border-box}
        html,body{width:100%;min-height:100%;margin:0!important;padding:0!important}
        body{display:block;font-family:Arial,sans-serif;color:#30283a;background:#f7f5fa;overflow-x:hidden}
        header.navbar{display:flex!important;position:fixed!important;top:0!important;left:0!important;right:0!important;width:100%!important;margin:0!important;padding-top:10px;padding-bottom:10px;border:0;border-radius:0;z-index:1000;}
        .navbar{min-height:70px;display:flex;align-items:center;gap:12px;padding:10px 28px;background:#4b2d73;color:#fff;box-shadow:0 2px 8px rgba(35,22,49,.12)}
        .navbar-home {
            display: flex;
            align-items: center;
            gap: 10px;
            flex: 0 0 auto;
            color: inherit;
            text-decoration: none;
        }
        .logo {width:44px;height:44px;flex:0 0 44px;display:flex;align-items:center;justify-content:center}
        .logo img{width:100%;height:100%;object-fit:contain;display:block;background:transparent}
        .brand{font-size:16px;font-weight:700;white-space:nowrap;color:#fff}
        .nav-links{display:flex;align-items:center;gap:12px;margin-left:auto}
        .nav-links a{display:inline-flex;align-items:center;justify-content:center;min-height:38px;padding:9px 13px;color:#f4edf9;text-decoration:none;font-size:14px;border-radius:6px}
        .nav-links a:hover,.nav-links a.active{background:#7040a5;color:#fff}
        .nav-links .register-button{background:#fff;color:#4b2d73;font-weight:700}
        .nav-links .register-button:hover{background:#eee7f5;color:#392451}
        main{width:100%;padding:104px 16px 48px}
        .form-container{width:min(100%,480px);margin:0 auto;padding:28px 30px;background:#fff;border:1px solid #eee8f2;border-radius:12px;box-shadow:0 6px 22px rgba(35,22,49,.08)}
        .form-title{margin:0;text-align:center;color:#392451;font-size:23px;line-height:1.3}
        .subtitle{margin:9px 0 24px;text-align:center;color:#716879;font-size:14px;line-height:1.5}
        .form-group{margin-bottom:18px}
        label{display:block;margin:0 0 7px;color:#393142;font-size:14px;font-weight:600}
        input[type=text],input[type=email],input[type=password]{display:block;width:100%;height:44px;padding:10px 12px;border:1px solid #d4cddc;border-radius:6px;background:#fff;color:#30283a;font-family:Arial,sans-serif;font-size:14px}
        input:focus{outline:2px solid rgba(112,64,165,.16);border-color:#7040a5}
        .agreement{display:flex;align-items:flex-start;gap:9px;margin:17px 0 20px;color:#4b4452;font-size:14px;line-height:1.5}
        .agreement input{width:17px;height:17px;flex:0 0 17px;margin:1px 0 0;accent-color:#7040a5}
        .agreement label{margin:0;font-size:14px;font-weight:400}
        .submit-button{display:flex;align-items:center;justify-content:center;width:100%;min-height:44px;padding:11px 16px;border:0;border-radius:6px;background:#4b2d73;color:#fff;font-size:14px;font-weight:700;cursor:pointer}
        .submit-button:hover{background:#6b5a7d}
        .form-footer{margin-top:20px;text-align:center;color:#62596b;font-size:14px}
        .form-footer a{color:#7040a5;font-weight:700;text-decoration:none}
        .form-footer a:hover{text-decoration:underline}
        .alert-success,.alert-error{padding:12px 14px;margin-bottom:18px;border-radius:7px;font-size:14px;line-height:1.5}
        .alert-success{border:1px solid #a8d5ae;background:#effaf0;color:#256b35}
        .alert-error{border:1px solid #efb5b5;background:#fff2f2;color:#a12626}
        .input-error{margin-top:5px;color:#b42318;font-size:13px}
        .field-hint{margin:6px 0 0;color:#716879;font-size:12px;line-height:1.45}
        @media(max-width:600px){.navbar{padding:10px 14px;flex-wrap:wrap}.brand{font-size:14px}.nav-links{width:100%;margin:4px 0 0;gap:6px}.nav-links a{flex:1;padding:8px 7px;font-size:13px}main{padding:128px 12px 32px}.form-container{padding:23px 18px}.form-title{font-size:21px}}

/* FIX: tombol Daftar harus selalu terlihat di navbar autentikasi */
.navbar > .nav-links > a.register-button,
.navbar > .nav-links > a.register-button.active,
.navbar > .nav-links > a.register-button:hover {
    background: #7040a5 !important;
    color: #ffffff !important;
    border-radius: 6px !important;
    font-weight: 700 !important;
}

</style>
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
<style id="mobile-auth-top-spacing-final">
@media (max-width: 600px) {
    main {
        padding-top: 16px !important;
        padding-left: 12px !important;
        padding-right: 12px !important;
        padding-bottom: 48px !important;
        height: auto !important;
        min-height: 0 !important;
        box-sizing: border-box !important;
    }

    main .form-container {
        margin-top: 0 !important;
        margin-bottom: 24px !important;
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

        <button type="button" class="menu-toggle"
    aria-label="Buka menu navigasi"
    aria-controls="mobile-navigation"
    aria-expanded="false">☰</button>
<nav class="nav-links" id="mobile-navigation">
            <a href="{{ url('/') }}">Beranda</a>
            <a href="{{ route('public.barang.index') }}">Cari Barang</a>
            <a href="{{ route('login') }}">Masuk</a>
            <a href="{{ route('register') }}" class="register-button active">Daftar</a>
        </nav>

    </header>

    <main>

        <div class="form-container">

            <h1 class="form-title">Daftar Akun Pelapor Kehilangan</h1>

            <p class="subtitle">
                Buat akun untuk melaporkan kehilangan dan mengajukan klaim
            </p>

            @if ($errors->any())
                <div class="alert-error">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('register.process') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>

                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        placeholder="Masukkan nama lengkap"
                        value="{{ old('nama') }}"
                        maxlength="100"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="email">Email</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="nama@gmail.com"
                        value="{{ old('email') }}"
                        maxlength="150"
                        required
                    >
                    <p class="field-hint">Gunakan alamat Gmail aktif dengan domain @gmail.com.</p>
                </div>

                <div class="form-group">
                    <label for="password">Kata Sandi</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Minimal 8 karakter"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password_confirmation">
                        Konfirmasi Kata Sandi
                    </label>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Ulangi kata sandi"
                        required
                    >
                </div>

                <div class="agreement">
                    <input
                        type="checkbox"
                        id="persetujuan"
                        name="persetujuan"
                        value="1"
                        required
                    >

                    <label for="persetujuan">
                        Saya menyetujui ketentuan penggunaan sistem
                    </label>
                </div>

                <button type="submit" class="submit-button">
                    Daftar
                </button>

            </form>

            <div class="form-footer">
                Sudah punya akun?
                <a href="{{ route('login') }}">Masuk</a>
            </div>

        </div>

    </main>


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

<script id="mobile-menu-script">
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.menu-toggle').forEach(function (button) {
        const nav = document.getElementById(
            button.getAttribute('aria-controls')
        );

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
