@extends('admin.layouts.app')

@section('title', 'Tambah Satpam')
@section('heading', 'Tambah Satpam')

@section('pageStyles')
<style>
    .admin-kampus-admin-satpam-create-blade-php {
        font-family: Arial, Helvetica, sans-serif;
        color: #30283a;
    }

    .admin-kampus-admin-satpam-create-blade-php .satpam-form-card {
        box-sizing: border-box;
        width: 100%;
        max-width: 620px;
        margin: 8px auto 24px;
        padding: 28px 30px;
        border: 1px solid #e2d9eb;
        border-radius: 10px;
        background: #fff;
        box-shadow: 0 3px 12px rgba(35, 22, 49, .06);
    }

    .admin-kampus-admin-satpam-create-blade-php .satpam-form-card h1 {
        margin: 0 0 22px;
        color: #49365e;
        font-size: 23px;
        line-height: 1.3;
        font-weight: 700;
    }

    .admin-kampus-admin-satpam-create-blade-php .satpam-form-alert {
        padding: 12px 14px;
        margin: 0 0 18px;
        border: 1px solid #f0c9c5;
        border-radius: 7px;
        background: #fff1f0;
        color: #b42318;
        font-size: 13px;
        line-height: 1.6;
    }

    .admin-kampus-admin-satpam-create-blade-php .satpam-form-alert ul {
        margin: 8px 0 0;
        padding-left: 20px;
    }

    @media (max-width: 650px) {
        .admin-kampus-admin-satpam-create-blade-php .satpam-form-card {
            padding: 22px 18px;
            margin: 0 auto 18px;
        }

        .admin-kampus-admin-satpam-create-blade-php .satpam-form-card h1 {
            font-size: 21px;
        }
    }
</style>
@endsection

@section('content')
<div class="admin-kampus-page admin-kampus-admin-satpam-create-blade-php">
    <div class="satpam-form-card">
    {{-- BREADCRUMB --}}


        @if ($errors->any())
            <div class="satpam-form-alert" role="alert">
                <strong>Terjadi kesalahan:</strong>

                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            action="{{ route('admin.satpam.store') }}"
            method="POST"
        >
            @csrf

            @include('admin.satpam._form')
        </form>

    </div>
</div>
@endsection
