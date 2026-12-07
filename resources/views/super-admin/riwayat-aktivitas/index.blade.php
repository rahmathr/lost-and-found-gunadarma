@extends('super-admin.layouts.app')
@section('title', 'Riwayat Aktivitas')
@section('heading', 'Riwayat Aktivitas')

@push('styles')
<style>
.sa-content .sa-activity-page { width:100%; min-width:0; }
.sa-content .sa-description { margin:0 0 12px; }
.sa-content .sa-activity-page .lf-filter {
    display: grid !important;
    grid-template-columns: repeat(3, minmax(0, 1fr)) auto !important;
    align-items: end !important;
    gap: 12px !important;
}
.sa-content .sa-activity-page .lf-filter__field {
    min-width: 0 !important;
}
.sa-content .sa-activity-page .lf-filter__field input,
.sa-content .sa-activity-page .lf-filter__field select {
    width: 100% !important;
    min-width: 0 !important;
    min-height: 40px !important;
}
.sa-content .sa-table-wrap { overflow-x:auto; overscroll-behavior-x:contain; }
.sa-content .sa-table { min-width:850px; }
.sa-content .sa-table td { vertical-align:middle; overflow-wrap:anywhere; }
.sa-content .sa-pagination { overflow-x:auto; }
@media (max-width: 900px) { .sa-content .sa-activity-page .lf-filter { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; } }

/* FIX MOBILE FILTER RIWAYAT AKTIVITAS SUPER ADMIN */
@media (max-width: 560px) {
    .sa-activity-page form.lf-filter {
        display: grid !important;
        grid-template-columns: minmax(0, 1fr) !important;
        grid-auto-flow: row !important;
        align-items: stretch !important;
        gap: 10px !important;
        width: 100% !important;
        min-width: 0 !important;
        overflow: visible !important;
        box-sizing: border-box !important;
        padding: 12px !important;
    }

    .sa-activity-page form.lf-filter .lf-filter__field {
        display: flex !important;
        flex: 0 0 auto !important;
        flex-direction: column !important;
        width: 100% !important;
        min-width: 0 !important;
        max-width: 100% !important;
        margin: 0 !important;
        gap: 6px !important;
        box-sizing: border-box !important;
    }

    .sa-activity-page form.lf-filter .lf-filter__field input,
    .sa-activity-page form.lf-filter .lf-filter__field select {
        width: 100% !important;
        min-width: 0 !important;
        max-width: 100% !important;
        min-height: 42px !important;
        box-sizing: border-box !important;
        font-size: 16px !important;
    }

    .sa-activity-page form.lf-filter .lf-filter__actions {
        display: flex !important;
        flex-flow: row wrap !important;
        width: 100% !important;
        min-width: 0 !important;
        gap: 8px !important;
        margin: 0 !important;
    }

    .sa-activity-page form.lf-filter .lf-filter__actions button,
    .sa-activity-page form.lf-filter .lf-filter__actions a {
        flex: 1 1 0 !important;
        min-width: 0 !important;
        max-width: 100% !important;
        min-height: 42px !important;
        box-sizing: border-box !important;
        text-align: center !important;
    }

    .sa-activity-page .sa-table-wrap {
        width: 100% !important;
        max-width: 100% !important;
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch;
    }

    .sa-activity-page .sa-table {
        min-width: 850px !important;
    }

    .sa-activity-page .sa-pagination {
        max-width: 100% !important;
        overflow-x: auto !important;
    }
}
.sa-content .sa-reference {
    display: inline-flex;
    max-width: 100%;
    align-items: center;
    padding: 5px 9px;
    border: 1px solid #e2d9eb;
    border-radius: 6px;
    background: #f1edf5;
    color: #49365e;
    font-size: 12px;
    line-height: 1.4;
    overflow-wrap: anywhere;
    white-space: normal;
}
</style>
@endpush

@section('content')
<div class="sa-activity-page">
    <form action="{{ route('super-admin.riwayat-aktivitas.index') }}" method="GET" class="lf-filter">
        <div class="lf-filter__field">
            <label for="tanggal_mulai">Tanggal Mulai</label>
            <input type="date" id="tanggal_mulai" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}">
        </div>
        <div class="lf-filter__field">
            <label for="tanggal_akhir">Tanggal Akhir</label>
            <input type="date" id="tanggal_akhir" name="tanggal_akhir" value="{{ request('tanggal_akhir') }}">
        </div>
        <div class="lf-filter__field">
            <label for="jenis_tindakan">Jenis Tindakan</label>
            <select id="jenis_tindakan" name="jenis_tindakan">
                <option value="">Semua Tindakan</option>
                @foreach ($jenisTindakan as $tindakan)
                    <option value="{{ $tindakan }}" @selected(request('jenis_tindakan') === $tindakan)>{{ $tindakan }}</option>
                @endforeach
            </select>
        </div>
        <div class="lf-filter__actions">
            <button type="submit">Terapkan</button>
            <a href="{{ route('super-admin.riwayat-aktivitas.index') }}">Atur Ulang</a>
        </div>
    </form>
    <div class="sa-table-wrap"><table class="sa-table">
        <thead><tr><th>No.</th><th>Waktu</th><th>Pengguna</th><th>Peran</th><th>Tindakan</th><th>Jenis Referensi</th></tr></thead>
        <tbody>
        @forelse ($aktivitas as $item)
            <tr>
                <td>{{ $aktivitas->firstItem() + $loop->index }}</td><td>{{ $item->waktu?->format('d-m-Y H:i:s') ?? '-' }}</td>
                <td>@if ($item->id_super_admin){{ $item->superAdmin->nama ?? '-' }}@elseif ($item->id_admin){{ $item->admin->nama ?? '-' }}@elseif ($item->id_satpam){{ $item->satpam->nama ?? '-' }}@else - @endif</td>
                <td>@if ($item->id_super_admin)Super Admin @elseif ($item->id_admin)Admin @elseif ($item->id_satpam)Satpam @else Tidak diketahui @endif</td>
                <td>{{ $item->tindakan }}</td><td>
    <span class="sa-reference">
        {{ $item->referensi_tampilan ?? '—' }}
    </span>
</td>
            </tr>
        @empty <tr><td colspan="6" style="text-align:center;">Tidak ada aktivitas yang sesuai dengan filter.</td></tr> @endforelse
        </tbody>
    </table></div>
    <div class="sa-pagination">{{ $aktivitas->onEachSide(1)->links('vendor.pagination.super-admin') }}</div>
</div>
@endsection
