<style>
    .satpam-form-shared .satpam-form-field {
        margin: 0 0 17px;
    }

    .satpam-form-shared .satpam-form-field label {
        display: block;
        margin: 0 0 7px;
        color: #392451;
        font-size: 14px;
        line-height: 1.4;
        font-weight: 600;
    }

    .satpam-form-shared .satpam-form-field input {
        box-sizing: border-box;
        display: block;
        width: 100%;
        min-height: 42px;
        padding: 10px 12px;
        margin: 0;
        border: 1px solid #d4cadd;
        border-radius: 6px;
        background: #fff;
        color: #30283a;
        font: 14px Arial, Helvetica, sans-serif;
        transition: border-color .15s ease, box-shadow .15s ease;
    }

    .satpam-form-shared .satpam-form-field input:focus {
        outline: none;
        border-color: #4b2d73;
        box-shadow: 0 0 0 3px rgba(75, 45, 115, .12);
    }

    .satpam-form-shared .satpam-password-wrapper {
        position: relative;
        width: 100%;
    }

    .satpam-form-shared .satpam-password-wrapper input {
        padding-right: 46px;
    }

    .satpam-form-shared .satpam-password-toggle {
        position: absolute;
        top: 50%;
        right: 5px;
        display: inline-flex;
        width: 34px;
        height: 34px;
        align-items: center;
        justify-content: center;
        padding: 0;
        transform: translateY(-50%);
        border: 0;
        border-radius: 5px;
        background: transparent;
        color: #756d7d;
        cursor: pointer;
    }

    .satpam-form-shared .satpam-password-toggle:hover {
        background: #f1edf5;
        color: #4b2d73;
    }

    .satpam-form-shared .satpam-password-toggle:focus-visible {
        outline: 2px solid #4b2d73;
        outline-offset: 2px;
    }

    .satpam-form-shared .satpam-password-toggle svg {
        width: 21px;
        height: 21px;
        fill: none;
        stroke: currentColor;
        stroke-width: 1.8;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .satpam-form-shared .satpam-form-help {
        display: block;
        margin-top: 6px;
        color: #756d7d;
        font-size: 12px;
        line-height: 1.45;
    }

    .satpam-form-shared .satpam-form-error {
        display: block;
        margin-top: 6px;
        color: #b42318;
        font-size: 12px;
    }

    .satpam-form-shared .satpam-form-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 9px;
        margin-top: 4px;
    }

    .satpam-form-shared .satpam-form-button,
    .satpam-form-shared .satpam-form-cancel {
        display: inline-flex;
        min-height: 40px;
        align-items: center;
        justify-content: center;
        padding: 9px 15px;
        border: 1px solid;
        border-radius: 7px;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
    }

    .satpam-form-shared .satpam-form-button {
        border-color: #4b2d73;
        background: #4b2d73;
        color: #fff;
    }

    .satpam-form-shared .satpam-form-button:hover {
        border-color: #62408b;
        background: #62408b;
    }

    .satpam-form-shared .satpam-form-cancel {
        border-color: #d9d2df;
        background: #f1edf5;
        color: #49365e;
    }

    .satpam-form-shared .satpam-form-cancel:hover {
        background: #e8def1;
    }

    @media (max-width: 650px) {
        .satpam-form-shared .satpam-form-actions {
            align-items: stretch;
        }

        .satpam-form-shared .satpam-form-actions > * {
            flex: 1 1 auto;
        }
    }

/* FIX MOBILE FORM SATPAM ADMIN */
@media (max-width: 650px) {
    .satpam-form-shared,
    .satpam-form-shared .satpam-form-field,
    .satpam-form-shared .satpam-password-wrapper {
        width: 100%;
        min-width: 0;
        max-width: 100%;
        box-sizing: border-box;
    }

    .satpam-form-shared .satpam-form-field input {
        width: 100%;
        min-width: 0;
        max-width: 100%;
        box-sizing: border-box;
        font-size: 16px;
    }

    .satpam-form-shared .satpam-form-help,
    .satpam-form-shared .satpam-form-error {
        overflow-wrap: anywhere;
    }

    .satpam-form-shared .satpam-form-actions {
        width: 100%;
        min-width: 0;
        flex-direction: column;
        align-items: stretch;
    }

    .satpam-form-shared .satpam-form-actions > * {
        width: 100%;
        min-width: 0;
        max-width: 100%;
        box-sizing: border-box;
    }
}

@media (max-width: 380px) {
    .satpam-form-shared .satpam-form-field label {
        font-size: 13px;
    }

    .satpam-form-shared .satpam-form-button,
    .satpam-form-shared .satpam-form-cancel {
        min-height: 42px;
        padding: 10px 12px;
    }
}
</style>

<div class="satpam-form-shared">

    <div class="satpam-form-field">
        <label for="nama">Nama Satpam</label>

        <input
            type="text"
            name="nama"
            id="nama"
            value="{{ old('nama', $satpam->nama ?? '') }}"
            maxlength="100"
            autocomplete="name"
            required
        >

        @error('nama')
            <small class="satpam-form-error">{{ $message }}</small>
        @enderror
    </div>

    <div class="satpam-form-field">
        <label for="email">Email</label>

        <input
            type="email"
            name="email"
            id="email"
            value="{{ old('email', $satpam->email ?? '') }}"
            maxlength="150"
            placeholder="Masukkan email Gunadarma"
            autocomplete="username"
            required
        >

        @error('email')
            <small class="satpam-form-error">{{ $message }}</small>
        @enderror
    </div>

    <div class="satpam-form-field">
        <label for="password">Kata Sandi</label>

        <div class="satpam-password-wrapper">
            <input
                type="password"
                name="password"
                id="password"
                minlength="12"
                autocomplete="{{ isset($satpam) ? 'new-password' : 'new-password' }}"
                {{ isset($satpam) ? '' : 'required' }}
            >


        </div>

        @if (isset($satpam))
            <small class="satpam-form-help">
                Kosongkan jika tidak ingin mengubah password.
            </small>
        @else
            <small class="satpam-form-help">
                Kata sandi minimal 12 karakter dan wajib mengandung huruf, angka, serta simbol.
            </small>
        @endif

        @error('password')
            <small class="satpam-form-error">{{ $message }}</small>
        @enderror
    </div>

    <div class="satpam-form-field">
        <label for="password_confirmation">Konfirmasi Kata Sandi</label>

        <div class="satpam-password-wrapper">
            <input
                type="password"
                name="password_confirmation"
                id="password_confirmation"
                minlength="12"
                autocomplete="new-password"
            >


        </div>
    </div>

    <div class="satpam-form-actions">
        <button type="submit" class="satpam-form-button">
            {{ isset($satpam) ? 'Perbarui' : 'Tambah Satpam' }}
        </button>

        <a href="{{ route('admin.satpam.index') }}" class="satpam-form-cancel">
            Batal
        </a>
    </div>

</div>
