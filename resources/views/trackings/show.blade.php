@extends('layouts.app')

@section('title', 'Detail Tracking — ' . ($tax->kode_tracking ?? ''))
@section('page-title', 'Detail Tracking Dokumen')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.min.css" />
<style>
    #map-picker { height: 280px; border-radius: 6px; z-index: 1; }
</style>
@endpush

@section('content')

@php
    $client  = $tax->client;
    $berkasList = [
        'ktp'        => ['label' => 'KTP',         'icon' => 'bi-person-vcard-fill'],
        'kk'         => ['label' => 'KK',           'icon' => 'bi-people-fill'],
        'npwp'       => ['label' => 'NPWP',         'icon' => 'bi-receipt-cutoff'],
        'sertifikat' => ['label' => 'Sertifikat',   'icon' => 'bi-file-earmark-text-fill'],
        'pbb_2026'   => ['label' => 'PBB 2026',     'icon' => 'bi-building-fill'],
    ];
@endphp

<div class="page-header">
    <div>
        <h2>
            <span style="font-family:'Lora',serif;color:#1A365D;font-size:1.3rem;">{{ $tax->kode_tracking ?? '—' }}</span>
            <span class="text-muted" style="font-size:1rem;font-family:'Inter',sans-serif;font-weight:400;margin-left:0.5rem;">
                — {{ $client->nama_lengkap ?? '—' }}
            </span>
        </h2>
        <p class="page-subtitle">{{ $tax->jenis_akta }} · Rp {{ number_format($tax->nilai_transaksi, 0, ',', '.') }}</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('portal.tracking') }}" class="btn btn-outline-primary" target="_blank" id="btn-simulasi-portal">
            <i class="bi bi-box-arrow-up-right me-2"></i>Lihat dari Sisi Pemohon
        </a>
        <a href="{{ route('trackings.index') }}" class="btn btn-outline-secondary" id="btn-kembali-tracking">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>
</div>

<div class="row g-4">

    {{-- ── Kolom Kiri: Timeline Visual + Update Status ─────── --}}
    <div class="col-lg-7">

        {{-- Timeline Progress --}}
        <div class="card mb-4">
            <div class="card-header">
                <i class="bi bi-diagram-3-fill me-2"></i>Riwayat & Progres Status Proses
            </div>
            <div class="card-body">
                @php
                    $progressPct = count($doneStatus) > 0
                        ? round((count($doneStatus) / count($allStatus)) * 100)
                        : 0;
                @endphp

                {{-- Progress Bar --}}
                <div class="mb-4">
                    <div class="d-flex justify-content-between mb-1">
                        <span style="font-size:0.78rem;color:#6c757d;">Progres Penyelesaian</span>
                        <span style="font-size:0.85rem;font-weight:700;color:#1A365D;">{{ $progressPct }}%</span>
                    </div>
                    <div style="height:10px;background:#E9ECEF;border-radius:5px;overflow:hidden;">
                        <div style="height:100%;border-radius:5px;width:{{ $progressPct }}%;background:linear-gradient(90deg,#1A365D,#D4AF37);transition:width 0.5s;"></div>
                    </div>
                </div>

                {{-- Timeline --}}
                <div style="position:relative;padding:0 0 0 0.5rem;">
                    <div style="position:absolute;left:20px;top:0;bottom:0;width:2px;background:#E9ECEF;"></div>
                    @foreach($allStatus as $idx => $status)
                        @php
                            $isDone     = in_array($status, $doneStatus);
                            $isCurrent  = $isDone && ($status === end($doneStatus));
                            $trackEntry = $tax->trackings->firstWhere('status_proses', $status);
                        @endphp
                        <div style="display:flex;align-items:flex-start;gap:1rem;margin-bottom:1.5rem;position:relative;">
                            {{-- Dot --}}
                            <div style="
                                width:42px;height:42px;border-radius:50%;
                                display:flex;align-items:center;justify-content:center;
                                flex-shrink:0;position:relative;z-index:1;font-size:1rem;
                                {{ $isDone ? ($isCurrent ? 'background:#D4AF37;color:#1A365D;box-shadow:0 0 0 5px rgba(212,175,55,0.2);' : 'background:#1A365D;color:#D4AF37;') : 'background:#E9ECEF;color:#adb5bd;border:2px dashed #dee2e6;' }}
                            ">
                                @if($isCurrent) <i class="bi bi-arrow-right-circle-fill"></i>
                                @elseif($isDone) <i class="bi bi-check-lg"></i>
                                @else <span style="font-size:0.75rem;font-weight:700;">{{ $idx + 1 }}</span>
                                @endif
                            </div>
                            {{-- Content --}}
                            <div style="flex:1;padding-top:0.5rem;">
                                <div style="font-weight:600;font-size:0.9rem;color:{{ $isDone ? '#1A365D' : '#adb5bd' }};">
                                    {{ $status }}
                                </div>
                                @if($isDone && $trackEntry)
                                    <div style="font-size:0.75rem;color:#6c757d;margin-top:0.1rem;">
                                        <i class="bi bi-clock me-1"></i>
                                        {{ $trackEntry->created_at->isoFormat('D MMM YYYY, HH:mm') }} WIB
                                        · Oleh: {{ $trackEntry->updated_oleh }}
                                    </div>
                                    @if($trackEntry->keterangan)
                                        <div style="background:#f8f9fa;border-left:3px solid #D4AF37;border-radius:4px;padding:0.5rem 0.75rem;font-size:0.8rem;margin-top:0.4rem;">
                                            {{ $trackEntry->keterangan }}
                                        </div>
                                    @endif
                                    {{-- Tombol hapus entri --}}
                                    <form action="{{ route('trackings.destroy-entry', $trackEntry) }}" method="POST"
                                          class="d-inline mt-1"
                                          onsubmit="return confirm('Konfirmasi: Apakah Anda yakin ingin menghapus entri status ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-link p-0 text-danger"
                                                style="font-size:0.72rem;"
                                                id="btn-hapus-entry-{{ $trackEntry->id }}">
                                            <i class="bi bi-trash me-1"></i>Hapus Entri
                                        </button>
                                    </form>
                                @else
                                    <div style="font-size:0.75rem;color:#adb5bd;">Menunggu pemrosesan</div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Form Update Status --}}
        <div class="card">
            <div class="card-header">
                <i class="bi bi-plus-circle-fill me-2"></i>Tambahkan Pembaruan Status
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger" style="font-size:0.85rem;">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ $errors->first() }}
                    </div>
                @endif
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" style="font-size:0.85rem;">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form action="{{ route('trackings.update-status', $tax) }}" method="POST" id="form-update-status" novalidate>
                    @csrf
                    <div class="mb-3">
                        <label for="status_proses" class="form-label">
                            Status Proses Baru <span class="text-danger">*</span>
                        </label>
                        <select name="status_proses" id="status_proses" class="form-select" required>
                            <option value="" disabled selected>— Pilih Status Terbaru —</option>
                            @foreach($allStatus as $status)
                                @php $alreadyDone = in_array($status, $doneStatus); @endphp
                                <option value="{{ $status }}" {{ $alreadyDone ? 'disabled' : '' }}>
                                    {{ $status }}{{ $alreadyDone ? ' (Telah Dicatat)' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="keterangan" class="form-label">Catatan Tambahan (Opsional)</label>
                        <textarea name="keterangan" id="keterangan" class="form-control" rows="3"
                                  placeholder="Contoh: Berkas sertifikat sedang dalam proses verifikasi di kantor BPN Kota..."
                                  maxlength="500"></textarea>
                        <small class="text-muted">Catatan ini akan terlihat oleh pemohon di portal publik.</small>
                    </div>
                    <button type="submit" class="btn btn-primary" id="btn-simpan-status">
                        <i class="bi bi-save-fill me-2"></i>Simpan Pembaruan Status
                    </button>
                </form>
            </div>
        </div>

        {{-- ── Panel Status Berkas (Alur Proses Dokumen) ──────── --}}
        <div class="card mt-4">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="bi bi-layers-fill me-2"></i>Status Alur Berkas</span>
                @php
                    $statusBerkasColors = [
                        'menunggu_pembayaran' => ['bg' => 'rgba(220,53,69,0.1)',  'color' => '#dc3545', 'icon' => 'bi-hourglass'],
                        'verifikasi_berkas'   => ['bg' => 'rgba(255,193,7,0.12)', 'color' => '#856404', 'icon' => 'bi-search'],
                        'hitung_pajak'        => ['bg' => 'rgba(13,110,253,0.1)', 'color' => '#0a58ca', 'icon' => 'bi-cpu-fill'],
                        'proses_akta'         => ['bg' => 'rgba(212,175,55,0.15)','color' => '#b8950c', 'icon' => 'bi-pen-fill'],
                        'selesai'             => ['bg' => 'rgba(25,135,84,0.12)', 'color' => '#198754', 'icon' => 'bi-check-circle-fill'],
                    ];
                    $sc = $statusBerkasColors[$tax->status_berkas] ?? $statusBerkasColors['menunggu_pembayaran'];
                @endphp
                <span class="badge" style="background:{{ $sc['bg'] }};color:{{ $sc['color'] }};font-size:0.78rem;padding:0.4rem 0.8rem;border-radius:20px;">
                    <i class="bi {{ $sc['icon'] }} me-1"></i>{{ $tax->label_status_berkas }}
                </span>
            </div>
            <div class="card-body">

                {{-- Step Indicator Visual --}}
                @php
                    $allStatusBerkas = \App\Models\Tax::STATUS_BERKAS;
                    $statusKeys      = array_keys($allStatusBerkas);
                    $currentIdx      = array_search($tax->status_berkas, $statusKeys);
                @endphp
                <div class="d-flex align-items-center gap-0 mb-4 overflow-auto pb-1">
                    @foreach($allStatusBerkas as $key => $label)
                    @php
                        $idx    = array_search($key, $statusKeys);
                        $isDone = $idx < $currentIdx;
                        $isCur  = $idx === $currentIdx;
                    @endphp
                    <div class="d-flex flex-column align-items-center flex-shrink-0" style="min-width:90px;position:relative;">
                        {{-- Connector line --}}
                        @if(!$loop->first)
                        <div style="position:absolute;top:17px;right:50%;width:100%;height:2px;background:{{ ($isDone || $isCur) ? '#1A365D' : '#dee2e6' }};z-index:0;"></div>
                        @endif
                        {{-- Circle --}}
                        <div style="
                            width:36px;height:36px;border-radius:50%;display:flex;align-items:center;justify-content:center;
                            z-index:1;font-size:0.85rem;position:relative;
                            {{ $isCur  ? 'background:#D4AF37;color:#1A365D;box-shadow:0 0 0 4px rgba(212,175,55,0.25);' : '' }}
                            {{ $isDone ? 'background:#1A365D;color:#D4AF37;' : '' }}
                            {{ (!$isDone && !$isCur) ? 'background:#E9ECEF;color:#adb5bd;border:2px dashed #dee2e6;' : '' }}
                        ">
                            @if($isDone) <i class="bi bi-check-lg"></i>
                            @elseif($isCur) <i class="bi bi-arrow-right-circle-fill"></i>
                            @else <span style="font-size:0.7rem;font-weight:700;">{{ $idx + 1 }}</span>
                            @endif
                        </div>
                        <div style="font-size:0.65rem;text-align:center;margin-top:0.3rem;color:{{ $isCur ? '#1A365D' : ($isDone ? '#495057' : '#adb5bd') }};font-weight:{{ $isCur ? '700' : '400' }};max-width:80px;line-height:1.2;">
                            {{ $label }}
                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- Form Update Status Berkas --}}
                <form action="{{ route('gis.update-status-berkas', $tax) }}" method="POST" id="form-status-berkas">
                    @csrf
                    <div class="d-flex gap-2 align-items-end flex-wrap">
                        <div class="flex-grow-1">
                            <label for="status_berkas" class="form-label mb-1" style="font-size:0.8rem;">Perbarui Status Alur Berkas</label>
                            <select name="status_berkas" id="status_berkas" class="form-select form-select-sm">
                                @foreach(\App\Models\Tax::STATUS_BERKAS as $key => $label)
                                    <option value="{{ $key }}" {{ $tax->status_berkas === $key ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm" id="btn-update-status-berkas">
                            <i class="bi bi-arrow-repeat me-1"></i>Perbarui
                        </button>
                    </div>
                    <small class="text-muted d-block mt-2" style="font-size:0.72rem;">
                        <i class="bi bi-info-circle me-1"></i>Status ini ditampilkan sebagai warna marker di Peta GIS dan ringkasan pada portal pemohon.
                    </small>
                </form>
            </div>
        </div>

        {{-- ── Panel GIS: Location Picker ─────────────────────── --}}

        @if(in_array($tax->jenis_akta, \App\Models\Tax::JENIS_TANAH))
        <div class="card mt-4">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="bi bi-map-fill me-2"></i>Lokasi Tanah — GIS Map Picker</span>
                @if($tax->latitude && $tax->longitude)
                    <span class="badge" style="background:rgba(25,135,84,0.1);color:#198754;font-size:0.72rem;"><i class="bi bi-geo-alt-fill me-1"></i>Terpetakan</span>
                @else
                    <span class="badge" style="background:rgba(220,53,69,0.1);color:#dc3545;font-size:0.72rem;"><i class="bi bi-geo-alt me-1"></i>Belum Dipetakan</span>
                @endif
            </div>
            <div class="card-body">
                <p style="font-size:0.82rem;color:#6c757d;margin-bottom:0.75rem;">
                    <i class="bi bi-info-circle me-1"></i>Klik pada peta untuk menjatuhkan pin lokasi tanah. Koordinat akan tersimpan otomatis ke dalam form.
                </p>
                {{-- Mini Leaflet Map Picker --}}
                <div id="map-picker" class="mb-3"></div>

                <form action="{{ route('gis.update-koordinat', $tax) }}" method="POST" id="form-koordinat" novalidate>
                    @csrf
                    <div class="row g-2 mb-2">
                        <div class="col-md-3">
                            <label class="form-label" style="font-size:0.78rem;">Latitude</label>
                            <input type="text" name="latitude" id="input-lat" class="form-control form-control-sm"
                                   value="{{ $tax->latitude ?? '' }}" placeholder="1.5273957"
                                   required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" style="font-size:0.78rem;">Longitude</label>
                            <input type="text" name="longitude" id="input-lng" class="form-control form-control-sm"
                                   value="{{ $tax->longitude ?? '' }}" placeholder="124.9560762"
                                   required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" style="font-size:0.78rem;">Luas Tanah (m²)</label>
                            <input type="number" name="luas_tanah" class="form-control form-control-sm"
                                   value="{{ $tax->luas_tanah ?? '' }}" placeholder="500" min="0" step="0.01">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" style="font-size:0.78rem;">Alamat Notaris</label>
                            <input type="text" class="form-control form-control-sm text-muted" value="Kantor Notaris & PPAT" readonly style="background-color:#e9ecef;">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" style="font-size:0.78rem;">Alamat / Keterangan Lokasi Tanah</label>
                        <input type="text" name="alamat_lokasi_tanah" class="form-control form-control-sm"
                               value="{{ $tax->alamat_lokasi_tanah ?? '' }}"
                               placeholder="Contoh: Desa Cimande, Kec. Caringin, Kab. Bogor">
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm" id="btn-simpan-koordinat">
                        <i class="bi bi-geo-alt-fill me-1"></i>Simpan Koordinat ke GIS
                    </button>
                    <a href="{{ route('gis.index') }}" class="btn btn-sm btn-outline-secondary ms-2">
                        <i class="bi bi-map me-1"></i>Lihat Peta GIS
                    </a>
                </form>
            </div>
        </div>
        @endif
    </div>

    {{-- ── Kolom Kanan: Info Klien & Berkas ───────────────── --}}
    <div class="col-lg-5">

        {{-- Info Klien (KTP Lengkap) --}}
        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-person-fill me-2"></i>Informasi Klien</div>
            <div class="card-body" style="font-size:0.85rem;">
                <table class="table table-borderless mb-0" style="font-size:0.85rem;">
                    <tr><td style="color:#6c757d;padding:0.3rem 0;width:42%;">Nama Lengkap</td><td style="padding:0.3rem 0;"><strong>{{ $client->nama_lengkap ?? '—' }}</strong></td></tr>
                    <tr><td style="color:#6c757d;padding:0.3rem 0;">NIK</td><td style="padding:0.3rem 0;"><code>{{ $client->nik ?? '—' }}</code></td></tr>
                    <tr><td style="color:#6c757d;padding:0.3rem 0;">No. KK</td><td style="padding:0.3rem 0;"><code>{{ $client->no_kk ?? '—' }}</code></td></tr>
                    <tr><td style="color:#6c757d;padding:0.3rem 0;">TTL</td><td style="padding:0.3rem 0;">{{ $client->tempat_lahir ?? '—' }}, {{ $client->tanggal_lahir ? $client->tanggal_lahir->format('d/m/Y') : '—' }}</td></tr>
                    <tr><td style="color:#6c757d;padding:0.3rem 0;">Jenis Kelamin</td><td style="padding:0.3rem 0;">{{ $client->jenis_kelamin ?? '—' }}</td></tr>
                    <tr><td style="color:#6c757d;padding:0.3rem 0;">Alamat</td><td style="padding:0.3rem 0;">{{ $client->alamat ?? '—' }}</td></tr>
                    <tr><td style="color:#6c757d;padding:0.3rem 0;">Agama</td><td style="padding:0.3rem 0;">{{ $client->agama ?? '—' }}</td></tr>
                    <tr><td style="color:#6c757d;padding:0.3rem 0;">Status Kawin</td><td style="padding:0.3rem 0;">{{ $client->status_perkawinan ?? '—' }}</td></tr>
                    <tr><td style="color:#6c757d;padding:0.3rem 0;">Pekerjaan</td><td style="padding:0.3rem 0;">{{ $client->pekerjaan ?? '—' }}</td></tr>
                    <tr><td style="color:#6c757d;padding:0.3rem 0;">Kewarganegaraan</td><td style="padding:0.3rem 0;">{{ $client->kewarganegaraan ?? 'WNI' }}</td></tr>
                    <tr><td style="color:#6c757d;padding:0.3rem 0;">NPWP</td><td style="padding:0.3rem 0;">{{ $client->npwp ?? '—' }}</td></tr>
                    <tr><td style="color:#6c757d;padding:0.3rem 0;">Sertifikat</td><td style="padding:0.3rem 0;">{{ $client->sertifikat ?? '—' }}</td></tr>
                    <tr><td style="color:#6c757d;padding:0.3rem 0;">PBB 2026</td><td style="padding:0.3rem 0;">{{ $client->pbb_2026 ?? '—' }}</td></tr>
                    <tr>
                        <td style="color:#6c757d;padding:0.3rem 0;">Status NPWP</td>
                        <td style="padding:0.3rem 0;">
                            @if($client->status_npwp)
                                <span class="badge-npwp-on"><i class="bi bi-check-circle-fill me-1"></i>Memiliki</span>
                            @else
                                <span class="badge-npwp-off"><i class="bi bi-x-circle-fill me-1"></i>Tidak Memiliki</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        {{-- Berkas yang Diunggah --}}
        <div class="card">
            <div class="card-header"><i class="bi bi-folder-fill me-2"></i>Berkas Diunggah Pemohon</div>
            <div class="card-body">
                @foreach($berkasList as $key => $info)
                    @php
                        $fileField  = 'file_' . $key;
                        $isUploaded = $client && !empty($client->$fileField);
                    @endphp
                    <div class="d-flex align-items-center justify-content-between py-2"
                         style="border-bottom:1px solid #E9ECEF;">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi {{ $info['icon'] }}" style="color:{{ $isUploaded ? '#198754' : '#dee2e6' }};font-size:1rem;"></i>
                            <span style="font-size:0.85rem;font-weight:500;">{{ $info['label'] }}</span>
                        </div>
                        @if($isUploaded)
                            <a href="{{ Storage::url($client->$fileField) }}" target="_blank"
                               class="btn btn-sm btn-outline-primary"
                               id="btn-lihat-berkas-{{ $key }}"
                               style="font-size:0.75rem;">
                                <i class="bi bi-eye-fill me-1"></i>Lihat
                            </a>
                        @else
                            <span style="font-size:0.72rem;color:#adb5bd;"><i class="bi bi-dash me-1"></i>Belum Diunggah</span>
                        @endif
                    </div>
                @endforeach

                <div class="mt-3 pt-1">
                    <div style="font-size:0.75rem;color:#6c757d;margin-bottom:0.35rem;">Bagikan Kode Tracking ke Pemohon:</div>
                    <div class="input-group input-group-sm">
                        <input type="text" class="form-control"
                               value="{{ $tax->kode_tracking }}"
                               id="input-kode-copy"
                               readonly
                               style="font-weight:700;letter-spacing:0.1em;background:#f8f9fa;">
                        <button class="btn btn-outline-primary" type="button" id="btn-copy-kode"
                                onclick="copyKode()">
                            <i class="bi bi-clipboard" id="icon-copy"></i>
                        </button>
                    </div>
                    <small class="text-muted d-block mt-1" style="font-size:0.72rem;">
                        URL Portal:
                        <a href="{{ route('portal.tracking') }}" target="_blank" style="color:#1A365D;">
                            {{ url('/layanan/lacak') }}
                        </a>
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.min.js"></script>
<script>
function copyKode() {
    const input = document.getElementById('input-kode-copy');
    navigator.clipboard.writeText(input.value).then(() => {
        const icon = document.getElementById('icon-copy');
        icon.className = 'bi bi-clipboard-check';
        setTimeout(() => { icon.className = 'bi bi-clipboard'; }, 2000);
    });
}

// ── Map Picker (hanya untuk jenis akta tanah) ─────────────────────────
@if(in_array($tax->jenis_akta, \App\Models\Tax::JENIS_TANAH))
(function () {
    const existingLat = {{ $tax->latitude ?? 1.5273957802024025 }};
    const existingLng = {{ $tax->longitude ?? 124.95607629568426 }};
    const hasCoord    = {{ $tax->latitude ? 'true' : 'false' }};

    const mapPicker = L.map('map-picker').setView([existingLat, existingLng], 14);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '© OpenStreetMap Contributors'
    }).addTo(mapPicker);

    let marker = L.marker([existingLat, existingLng]).addTo(mapPicker);
    if (!hasCoord) {
        marker.bindPopup('Lokasi Default (Kantor Notaris)').openPopup();
    } else {
        marker.bindPopup('Lokasi dipilih').openPopup();
    }

    mapPicker.on('click', function (e) {
        const { lat, lng } = e.latlng;
        document.getElementById('input-lat').value = lat.toFixed(7);
        document.getElementById('input-lng').value = lng.toFixed(7);

        if (marker) marker.remove();
        marker = L.marker([lat, lng]).addTo(mapPicker).bindPopup('Lokasi dipilih').openPopup();
    });

    function updateMapFromInput() {
        const lat = parseFloat(document.getElementById('input-lat').value);
        const lng = parseFloat(document.getElementById('input-lng').value);
        if (!isNaN(lat) && !isNaN(lng)) {
            if (marker) marker.remove();
            marker = L.marker([lat, lng]).addTo(mapPicker).bindPopup('Lokasi dipilih').openPopup();
            mapPicker.setView([lat, lng], 15);
        }
    }

    document.getElementById('input-lat').addEventListener('input', updateMapFromInput);
    document.getElementById('input-lng').addEventListener('input', updateMapFromInput);
})();
@endif
</script>
@endpush
