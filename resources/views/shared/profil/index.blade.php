@extends($layout)

@section('title', 'Profil Akun - Lost & Found Gundar')
@section('heading', 'Profil Akun')

@section('content')
<div class="profil-akun-page">
    <style>
        .profil-akun-page { max-width: 850px; margin: 0 auto; }
        .profil-card {
            background: #fff; border: 1px solid #e8e2ed;
            border-radius: 12px; padding: 22px; margin-bottom: 20px;
        }
        .profil-card h2 { margin: 0 0 18px; font-size: 18px; color: #392451; }
        .profil-field { margin-bottom: 16px; }
        .profil-name-form { margin-bottom: 16px; }
        .profil-field label { display: block; margin-bottom: 7px; font-weight: 600; }
        .profil-field input {
            width: 100%; box-sizing: border-box; padding: 11px 12px;
            border: 1px solid #d9d2e1; border-radius: 7px; font-size: 14px;
        }
        .profil-field input[readonly] { background: #f5f3f7; color: #6b5a7d; }
        .profil-help { color: #746b7c; font-size: 12px; margin-top: 6px; }
        .profil-submit {
            display: inline-flex; padding: 11px 17px; border: 0;
            border-radius: 7px; background: #4b2d73; color: white;
            font-weight: 600; cursor: pointer;
        }
        .profil-alert {
            padding: 12px 14px; border-radius: 8px; margin-bottom: 16px;
        }
        .profil-success { background: #eaf7ee; color: #216738; }
        .profil-error { background: #fff0f0; color: #a12626; }
        .profil-error ul { margin: 6px 0 0; padding-left: 20px; }
        .profil-password-wrap { position: relative; }
        .profil-password-wrap input { padding-right: 46px; }
        .profil-toggle {
            position: absolute; right: 8px; top: 50%; transform: translateY(-50%);
            display: inline-flex; align-items: center; justify-content: center;
            width: 34px; height: 34px; padding: 0;
            border: 0; border-radius: 6px; background: transparent;
            color: #6b5a7d; cursor: pointer;
        }
        .profil-toggle:hover { background: #f1ebf7; }
        .profil-toggle:focus-visible { outline: 2px solid #7040a5; outline-offset: 1px; }
        .profil-toggle {
            color: #6b5a7d;
        }
        .profil-toggle svg {
            display: block;
            width: 21px !important;
            height: 21px !important;
            min-width: 21px;
            min-height: 21px;
            flex-shrink: 0;
            pointer-events: none;
        }
    </style>

    @if(session('success'))
        <div class="profil-alert profil-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="profil-alert profil-error">
            <strong>Periksa kembali data yang dimasukkan.</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="profil-card">
        <h2>Informasi Akun</h2>

        @if($canEditIdentity)
            <form method="POST" action="{{ route($rolePrefix . '.profil.identitas') }}" class="profil-name-form">
                @csrf
                @method('PUT')

                <div class="profil-field">
                    <label for="nama">Nama Lengkap</label>
                    <input id="nama" name="nama" type="text"
                           value="{{ old('nama', $account->nama) }}"
                           maxlength="100" required>
                </div>

                <div class="profil-field">
                    <label for="email">Alamat Email</label>
                    <input id="email" name="email" type="email"
                           value="{{ old('email', $account->email) }}"
                           maxlength="150" required>
                    <div class="profil-help">Gunakan email resmi @gunadarma.ac.id. Email harus unik dan digunakan untuk login.</div>
                </div>

                <button class="profil-submit" type="submit">Simpan Perubahan Identitas</button>
            </form>
        @elseif($canEditName)
            <form method="POST" action="{{ route($rolePrefix . '.profil.nama') }}" class="profil-name-form">
                @csrf
                @method('PUT')

                <div class="profil-field">
                    <label for="nama">Nama Lengkap</label>
                    <input id="nama" name="nama" type="text"
                           value="{{ old('nama', $account->nama) }}"
                           maxlength="100" required>
                </div>
                <button class="profil-submit" type="submit">Simpan Perubahan Nama</button>
            </form>
        @else
            <div class="profil-field">
                <label>Nama Lengkap</label>
                <input type="text" value="{{ $account->nama }}" readonly>
            </div>
        @endif

        @if(!$canEditIdentity)
            <div class="profil-field">
                <label>Alamat Email</label>
                <input type="email" value="{{ $account->email }}" readonly>
                <div class="profil-help">Alamat email tidak dapat diubah melalui halaman ini.</div>
            </div>
        @endif

        @if($campus)
            <div class="profil-field">
                <label>Kampus</label>
                <input type="text" value="{{ $campus }}" readonly>
            </div>
        @endif

        <div class="profil-field">
            <label>Peran Akun</label>
            <input type="text" value="{{ $roleLabel }}" readonly>
        </div>
    </div>

    <div class="profil-card">
        <h2>Ganti Kata Sandi</h2>

        <form method="POST" action="{{ route($rolePrefix . '.profil.password') }}">
            @csrf
            @method('PUT')

            <div class="profil-field">
                <label for="password_sekarang">Kata Sandi Saat Ini</label>
                <div class="profil-password-wrap">
                    <input id="password_sekarang" name="password_sekarang"
                        type="password" data-lf-toggle-ready="1" autocomplete="current-password" required>
                    <button class="profil-toggle" type="button"
                        data-target="password_sekarang" aria-label="Tampilkan kata sandi"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.5 12s3.5-6.5 9.5-6.5 9.5 6.5 9.5 6.5-3.5 6.5-9.5 6.5S2.5 12 2.5 12Z"></path><circle cx="12" cy="12" r="2.5" fill="currentColor" stroke="none"></circle></svg></button>
                </div>
            </div>

            <div class="profil-field">
                <label for="password_baru">Kata Sandi Baru</label>
                <div class="profil-password-wrap">
                    <input id="password_baru" name="password_baru"
                        type="password" data-lf-toggle-ready="1" minlength="8" autocomplete="new-password" required>
                    <button class="profil-toggle" type="button"
                        data-target="password_baru" aria-label="Tampilkan kata sandi"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.5 12s3.5-6.5 9.5-6.5 9.5 6.5 9.5 6.5-3.5 6.5-9.5 6.5S2.5 12 2.5 12Z"></path><circle cx="12" cy="12" r="2.5" fill="currentColor" stroke="none"></circle></svg></button>
                </div>
                <div class="profil-help">Minimal 8 karakter.</div>
            </div>

            <div class="profil-field">
                <label for="password_baru_confirmation">Konfirmasi Kata Sandi Baru</label>
                <div class="profil-password-wrap">
                    <input id="password_baru_confirmation"
                        name="password_baru_confirmation" type="password" data-lf-toggle-ready="1"
                        minlength="8" autocomplete="new-password" required>
                    <button class="profil-toggle" type="button"
                        data-target="password_baru_confirmation"
                        aria-label="Tampilkan kata sandi"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.5 12s3.5-6.5 9.5-6.5 9.5 6.5 9.5 6.5-3.5 6.5-9.5 6.5S2.5 12 2.5 12Z"></path><circle cx="12" cy="12" r="2.5" fill="currentColor" stroke="none"></circle></svg></button>
                </div>
            </div>

            <button class="profil-submit" type="submit">Perbarui Kata Sandi</button>
        </form>
    </div>
</div>

<script>
document.querySelectorAll('.profil-toggle').forEach(function(button) {
    button.addEventListener('click', function() {
        const input = document.getElementById(this.dataset.target);
        if (!input) return;

        const visible = input.type === 'password';
        input.type = visible ? 'text' : 'password';
        this.innerHTML = visible
            ? '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3l18 18"></path><path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"></path><path d="M9.9 5.2A11.4 11.4 0 0 1 12 5c6.4 0 10 7 10 7a15.8 15.8 0 0 1-3.2 4.1"></path><path d="M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7c1.1 0 2.1-.2 3-.5"></path></svg>'
            : '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.5 12s3.5-6.5 9.5-6.5 9.5 6.5 9.5 6.5-3.5 6.5-9.5 6.5S2.5 12 2.5 12Z"></path><circle cx="12" cy="12" r="2.5" fill="currentColor" stroke="none"></circle></svg>';
        this.setAttribute(
            'aria-label',
            visible ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'
        );
    });
});
</script>
@endsection