@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

{{-- ── Metric Cards ─────────────────────────────────────── --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="metric-card">
            <div class="metric-icon bg-navy">
                <i class="bi bi-people-fill"></i>
            </div>
            <div>
                <p class="metric-value">{{ number_format($totalKlien) }}</p>
                <p class="metric-label">Total Klien Terdaftar</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="metric-card">
            <div class="metric-icon bg-gold">
                <i class="bi bi-file-earmark-check-fill"></i>
            </div>
            <div>
                <p class="metric-value">{{ number_format($totalAktaBulanIni) }}</p>
                <p class="metric-label">Akta Diproses Bulan Ini</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="metric-card">
            <div class="metric-icon bg-green">
                <i class="bi bi-cash-coin"></i>
            </div>
            <div>
                <p class="metric-value" style="font-size:1.1rem;">
                    Rp {{ number_format($totalPajakDikelola, 0, ',', '.') }}
                </p>
                <p class="metric-label">Total Estimasi Pajak Dikelola</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="metric-card">
            <div class="metric-icon" style="background:rgba(212,175,55,0.15);">
                <i class="bi bi-check-circle-fill" style="color:#D4AF37;"></i>
            </div>
            <div>
                <p class="metric-value">{{ number_format($totalSelesai) }}</p>
                <p class="metric-label">Berkas Selesai / Tuntas</p>
            </div>
        </div>
    </div>
</div>

{{-- ── Status Berkas Summary Strip ──────────────────────── --}}
@php
    $statusPalette = [
        'menunggu_pembayaran' => ['color' => '#dc3545', 'label' => 'Menunggu Bayar'],
        'verifikasi_berkas'   => ['color' => '#fd7e14', 'label' => 'Verifikasi Berkas'],
        'hitung_pajak'        => ['color' => '#0d6efd', 'label' => 'Hitung Pajak'],
        'proses_akta'         => ['color' => '#d4af37', 'label' => 'Proses Akta'],
        'selesai'             => ['color' => '#198754', 'label' => 'Selesai'],
    ];
@endphp
<div class="d-flex gap-3 flex-wrap mb-4">
    @foreach($statusSummary as $key => $count)
    <a href="{{ route('trackings.index', ['status_berkas' => $key]) }}"
       class="d-flex align-items-center gap-2 text-decoration-none"
       style="background:white;border:1px solid #E9ECEF;border-left:4px solid {{ $statusPalette[$key]['color'] ?? '#dee2e6' }};border-radius:8px;padding:0.5rem 1rem;">
        <span style="font-size:1.2rem;font-weight:700;color:{{ $statusPalette[$key]['color'] ?? '#6c757d' }};">{{ $count }}</span>
        <span style="font-size:0.72rem;color:#6c757d;">{{ $statusPalette[$key]['label'] ?? $key }}</span>
    </a>
    @endforeach
</div>

{{-- ── 5 Transaksi Terakhir ─────────────────────────────── --}}
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <span><i class="bi bi-clock-history me-2"></i>Lima Transaksi Akta Terbaru</span>
        <a href="{{ route('trackings.index') }}" class="btn btn-sm btn-outline-primary" id="btn-lihat-semua">
            Lihat Selengkapnya
        </a>
    </div>
    <div class="card-body p-0">
        @if($transaksiTerbaru->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-inbox display-5 d-block mb-2"></i>
                Belum ada transaksi yang tercatat dalam sistem.
            </div>
        @else
            <div class="table-responsive">
                <table class="table mb-0" id="tabel-transaksi-terbaru">
                    <thead>
                        <tr>
                            <th>Nama Klien</th>
                            <th>Jenis Akta</th>
                            <th>Nilai Transaksi</th>
                            <th>Total Pajak</th>
                            <th>Tanggal</th>
                            <th>Status Berkas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transaksiTerbaru as $tx)
                        @php
                            $sbColors = [
                                'menunggu_pembayaran' => ['bg' => 'rgba(220,53,69,0.1)',   'fc' => '#dc3545'],
                                'verifikasi_berkas'   => ['bg' => 'rgba(255,127,39,0.12)', 'fc' => '#fd7e14'],
                                'hitung_pajak'        => ['bg' => 'rgba(13,110,253,0.1)',  'fc' => '#0a58ca'],
                                'proses_akta'         => ['bg' => 'rgba(212,175,55,0.15)', 'fc' => '#b8950c'],
                                'selesai'             => ['bg' => 'rgba(25,135,84,0.12)',  'fc' => '#198754'],
                            ];
                            $sc = $sbColors[$tx->status_berkas] ?? $sbColors['menunggu_pembayaran'];
                        @endphp
                        <tr>
                            <td><strong>{{ $tx->client->nama_lengkap ?? '-' }}</strong></td>
                            <td style="font-size:0.83rem;">{{ $tx->jenis_akta }}</td>
                            <td>Rp {{ number_format($tx->nilai_transaksi, 0, ',', '.') }}</td>
                            <td><strong>Rp {{ number_format($tx->total_pajak, 0, ',', '.') }}</strong></td>
                            <td>{{ $tx->created_at->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge" style="background:{{ $sc['bg'] }};color:{{ $sc['fc'] }};border-radius:20px;padding:0.3rem 0.65rem;font-size:0.72rem;">
                                    {{ $tx->label_status_berkas }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

@endsection
