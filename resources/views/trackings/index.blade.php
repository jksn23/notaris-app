@extends('layouts.app')

@section('title', 'Manajemen Tracking Dokumen')
@section('page-title', 'Manajemen Tracking Dokumen')

@section('content')

<div class="page-header">
    <div>
        <h2><i class="bi bi-diagram-3-fill me-2"></i>Manajemen Tracking Dokumen</h2>
        <p class="page-subtitle">Pantau dan perbarui status proses seluruh transaksi akta klien.</p>
    </div>
    <a href="{{ route('portal.tracking') }}" class="btn btn-outline-primary" target="_blank" id="btn-lihat-portal">
        <i class="bi bi-box-arrow-up-right me-2"></i>Buka Portal Publik
    </a>
</div>

{{-- Filter Pencarian + Filter Status Berkas --}}
<div class="card mb-4">
    <div class="card-body py-2 px-3">
        <form method="GET" action="{{ route('trackings.index') }}" class="d-flex gap-2 align-items-center flex-wrap" id="form-cari-tracking">
            <i class="bi bi-search text-muted"></i>
            <input type="text" name="search" class="form-control form-control-sm border-0 flex-grow-1"
                   placeholder="Cari kode tracking, nama klien, atau jenis akta..."
                   value="{{ request('search') }}"
                   id="input-cari-tracking"
                   style="box-shadow:none;min-width:200px;">
            <select name="status_berkas" class="form-select form-select-sm" style="max-width:200px;" id="filter-status-berkas">
                <option value="">Semua Status Berkas</option>
                @foreach(\App\Models\Tax::STATUS_BERKAS as $key => $label)
                    <option value="{{ $key }}" {{ request('status_berkas') === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-sm btn-primary" id="btn-filter-tracking">
                <i class="bi bi-funnel-fill me-1"></i>Filter
            </button>
            @if(request('search') || request('status_berkas'))
                <a href="{{ route('trackings.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-x me-1"></i>Reset
                </a>
            @endif
        </form>
    </div>
</div>

{{-- Stat strip: status berkas counts --}}
@php
    $statusCounts = \App\Models\Tax::selectRaw('status_berkas, count(*) as total')
        ->groupBy('status_berkas')
        ->pluck('total', 'status_berkas');
    $statusColorMap = [
        'menunggu_pembayaran' => ['bg' => '#dc3545', 'label' => 'Menunggu Bayar'],
        'verifikasi_berkas'   => ['bg' => '#fd7e14', 'label' => 'Verifikasi'],
        'hitung_pajak'        => ['bg' => '#0d6efd', 'label' => 'Hitung Pajak'],
        'proses_akta'         => ['bg' => '#d4af37', 'label' => 'Proses Akta'],
        'selesai'             => ['bg' => '#198754', 'label' => 'Selesai'],
    ];
@endphp
<div class="d-flex gap-2 flex-wrap mb-4">
    @foreach(\App\Models\Tax::STATUS_BERKAS as $key => $label)
    <a href="{{ route('trackings.index', ['status_berkas' => $key]) }}"
       class="d-flex align-items-center gap-2 text-decoration-none"
       style="background:white;border:1px solid #E9ECEF;border-radius:8px;padding:0.5rem 0.9rem;border-left:4px solid {{ $statusColorMap[$key]['bg'] ?? '#dee2e6' }};">
        <span style="font-size:1.1rem;font-weight:700;color:{{ $statusColorMap[$key]['bg'] ?? '#adb5bd' }};">
            {{ $statusCounts[$key] ?? 0 }}
        </span>
        <span style="font-size:0.72rem;color:#6c757d;">{{ $statusColorMap[$key]['label'] ?? $label }}</span>
    </a>
    @endforeach
</div>

<div class="card">
    <div class="card-header">
        <i class="bi bi-table me-2"></i>Daftar Transaksi Aktif
        <span class="text-muted ms-2" style="font-size:0.8rem;">({{ $taxes->total() }} data)</span>
    </div>
    <div class="card-body p-0">
        @if($taxes->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-inbox display-5 d-block mb-2"></i>
                Belum ada transaksi akta yang ditemukan.
            </div>
        @else
            <div class="table-responsive">
                <table class="table mb-0" id="tabel-tracking">
                    <thead>
                        <tr>
                            <th>Kode Tracking</th>
                            <th>Nama Klien</th>
                            <th>Jenis Akta</th>
                            <th>Total Pajak</th>
                            <th>Status Berkas</th>
                            <th>Milestone</th>
                            <th>Berkas</th>
                            <th class="text-center">Detail</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($taxes as $tax)
                        @php
                            $client    = $tax->client;
                            $lastTrack = $tax->latestTracking;
                            $berkasFilled = collect(['file_ktp','file_kk','file_npwp','file_sertifikat','file_pbb_2026'])
                                ->filter(fn($f) => $client && $client->$f)->count();

                            $sbColors = [
                                'menunggu_pembayaran' => ['bg' => 'rgba(220,53,69,0.1)',   'color' => '#dc3545'],
                                'verifikasi_berkas'   => ['bg' => 'rgba(255,127,39,0.12)', 'color' => '#fd7e14'],
                                'hitung_pajak'        => ['bg' => 'rgba(13,110,253,0.1)',  'color' => '#0a58ca'],
                                'proses_akta'         => ['bg' => 'rgba(212,175,55,0.15)', 'color' => '#b8950c'],
                                'selesai'             => ['bg' => 'rgba(25,135,84,0.12)',  'color' => '#198754'],
                            ];
                            $sbC = $sbColors[$tax->status_berkas] ?? $sbColors['menunggu_pembayaran'];
                        @endphp
                        <tr id="row-tracking-{{ $tax->id }}">
                            <td>
                                <span class="badge" style="background:#1A365D;color:#D4AF37;font-size:0.8rem;letter-spacing:0.06em;padding:0.4rem 0.65rem;">
                                    {{ $tax->kode_tracking ?? '—' }}
                                </span>
                            </td>
                            <td>
                                <strong>{{ $client->nama_lengkap ?? '—' }}</strong>
                                @if($client && $client->nik)
                                    <br><small class="text-muted" style="font-size:0.72rem;"><code>{{ $client->nik }}</code></small>
                                @endif
                            </td>
                            <td style="font-size:0.83rem;">{{ $tax->jenis_akta }}</td>
                            <td><strong>Rp {{ number_format($tax->total_pajak, 0, ',', '.') }}</strong></td>
                            <td>
                                <span class="badge" style="background:{{ $sbC['bg'] }};color:{{ $sbC['color'] }};border-radius:20px;padding:0.35rem 0.7rem;font-size:0.72rem;white-space:nowrap;">
                                    {{ $tax->label_status_berkas }}
                                </span>
                            </td>
                            <td>
                                @if($lastTrack)
                                    <span style="font-size:0.78rem;color:#6c757d;">{{ Str::limit($lastTrack->status_proses, 25) }}</span>
                                @else
                                    <span class="text-muted" style="font-size:0.8rem;">—</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div style="width:60px;height:6px;background:#E9ECEF;border-radius:3px;">
                                        <div style="height:100%;border-radius:3px;width:{{ ($berkasFilled/5)*100 }}%;background:linear-gradient(90deg,#1A365D,#D4AF37);"></div>
                                    </div>
                                    <span style="font-size:0.75rem;color:#6c757d;">{{ $berkasFilled }}/5</span>
                                </div>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('trackings.show', $tax) }}"
                                   class="btn btn-sm btn-primary"
                                   id="btn-detail-tracking-{{ $tax->id }}">
                                    <i class="bi bi-eye-fill me-1"></i>Lihat & Update
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
    @if($taxes->hasPages())
        <div class="card-body border-top pt-3">
            {{ $taxes->withQueryString()->links() }}
        </div>
    @endif
</div>

@endsection
