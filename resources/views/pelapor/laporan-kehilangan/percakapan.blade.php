@extends('pelapor.layouts.app')

@section('title', 'Percakapan Laporan - Lost & Found Gundar')
@section('heading', 'Percakapan Laporan')
@section('active', 'laporan')

@push('styles')
<style>
    .pelapor-conversation {
        width: 100%;
        box-sizing: border-box;
    }
    .pelapor-conversation .conversation-heading {
        margin-bottom: 16px;
    }
    .pelapor-conversation .conversation-heading h2 {
        margin: 0 0 6px;
        font-size: 18px;
    }
    .pelapor-conversation .conversation-heading p {
        margin: 0;
        color: #666;
        line-height: 1.5;
    }
    .pelapor-conversation .status {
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
        vertical-align: middle;
    }
    .pelapor-conversation .status-pending {
        background: #fff4db;
        border-color: #edcf91;
        color: #80520b;
    }
    .pelapor-conversation .status-other {
        background: #f1edf5;
        border-color: #cbb9dc;
        color: #62408b;
    }
    .pelapor-conversation .status-approved {
        background: #e8f5e9;
        border-color: #a5d6a7;
        color: #256b35;
    }
    .pelapor-conversation .status-rejected {
        background: #fdecea;
        border-color: #e8b4af;
        color: #b42318;
    }
    .pelapor-conversation .conversation-box {
        border: 1px solid #e5deeb;
        border-radius: 10px;
        background: #fff;
        padding: 18px;
    }
    .pelapor-conversation .message-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-bottom: 18px;
    }
    .pelapor-conversation .message-item {
        max-width: 82%;
        padding: 12px 14px;
        border-radius: 12px;
        background: #f3f0f7;
        overflow-wrap: anywhere;
    }
    .pelapor-conversation .message-item.is-admin {
        align-self: flex-start;
    }
    .pelapor-conversation .message-item.is-pelapor {
        align-self: flex-end;
        background: #eee7f7;
    }
    .pelapor-conversation .message-meta {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 6px;
        color: #62566f;
        font-size: 12px;
        font-weight: 700;
    }
    .pelapor-conversation .message-text {
        white-space: pre-wrap;
        line-height: 1.6;
    }
    .pelapor-conversation textarea {
        width: 100%;
        min-height: 110px;
        box-sizing: border-box;
        padding: 12px;
        border: 1px solid #d8cfe2;
        border-radius: 8px;
        font: inherit;
        resize: vertical;
    }
    .pelapor-conversation .conversation-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 12px;
    }
    .pelapor-conversation .conversation-back {
        display: inline-flex;
        align-items: center;
        padding: 10px 14px;
        border: 1px solid #d8cfe2;
        border-radius: 7px;
        color: #49365e;
        text-decoration: none;
        font-weight: 600;
    }
    @media (max-width: 600px) {
        .pelapor-conversation .conversation-box { padding: 12px; }
        .pelapor-conversation .message-item { max-width: 95%; }
    }
</style>
@endpush

@section('content')
<div class="pelapor-content-panel">
<div class="pelapor-conversation">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    <div class="conversation-heading">
        <h2>{{ $laporan->nama_barang }}</h2>
        <p>
            Status laporan:
            <span class="status {{ match ($laporan->status) {
                'Diajukan' => 'status-pending',
                'Dalam Penanganan', 'Menunggu Informasi' => 'status-other',
                'Selesai' => 'status-approved',
                'Ditolak' => 'status-rejected',
                default => 'status-other',
            } }}">
                {{ $laporan->status }}
            </span>
            · {{ $laporan->kampus->nama_kampus ?? '-' }}
        </p>
    </div>

    <div class="conversation-box">
        @if($laporan->pesan->isNotEmpty())
            <div class="message-list">
                @foreach($laporan->pesan as $pesan)
                    <div class="message-item {{ $pesan->pengirim_role === 'pelapor' ? 'is-pelapor' : 'is-admin' }}">
                        <div class="message-meta">
                            <span>{{ $pesan->pengirim_role === 'pelapor' ? 'Anda' : 'Admin | ' . ($pesan->adminPengirim?->nama ?: 'Admin') }}</span>
                            <span>{{ $pesan->created_at?->translatedFormat('d M Y, H:i') ?? '-' }}</span>
                        </div>
                        <div class="message-text">{{ $pesan->pesan }}</div>
                    </div>
                @endforeach
            </div>
        @else
            <p>Belum ada pesan dalam percakapan ini.</p>
        @endif

        @if($laporan->status === 'Menunggu Informasi')
            <form
                action="{{ route('pelapor.laporan-kehilangan.balasan', $laporan->id_laporan) }}"
                method="POST">
                @csrf
                <label for="pesan">Balasan untuk Admin</label>
                <textarea
                    name="pesan"
                    id="pesan"
                    maxlength="2000"
                    required
                    placeholder="Tulis informasi atau jawaban yang diminta Admin..."
                >{{ old('pesan') }}</textarea>
                @error('pesan')
                    <p class="text-danger">{{ $message }}</p>
                @enderror
                <div class="conversation-actions">
                    <button type="submit" class="primary-button">Kirim Balasan</button>
                    <a href="{{ route('pelapor.laporan-kehilangan.index') }}" class="conversation-back">Kembali</a>
                </div>
            </form>
        @else
            <p>Balasan sudah ditutup karena status laporan bukan Menunggu Informasi. Riwayat percakapan tetap dapat dibaca.</p>
            <a href="{{ route('pelapor.laporan-kehilangan.index') }}" class="conversation-back" style="margin-top: 14px;">Kembali ke Laporan Saya</a>
        @endif
    </div>
</div>
</div>
@endsection
