<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Status pelacakan dokumen akta Anda — Notaris Marcellino Vincentcio.">
    <title>Status Dokumen {{ $kode }} — Notaris Marcellino Vincentcio</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
    <style>
        body { background: #F4F6F9; }
        .portal-header {
            background: linear-gradient(135deg, #1A365D 0%, #244a80 100%);
            padding: 1.25rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .portal-header .brand { display: flex; align-items: center; gap: 0.75rem; }
        .portal-header .logo-box {
            width: 48px; height: 36px; /* 4:3 */
            background: #D4AF37;
            border-radius: 5px;
            display: flex; align-items: center; justify-content: center;
            font-family: 'Lora', serif;
            font-size: 1.1rem; font-weight: 700; color: #1A365D;
        }
        .portal-header .brand-name { font-family: 'Lora', serif; font-size: 0.9rem; font-weight: 700; color: white; }
        .portal-header .brand-sub { font-size: 0.7rem; color: rgba(255,255,255,0.6); }

        /* ── Timeline ────────────────────────────── */
        .timeline { position: relative; padding: 0.5rem 0; }
        .timeline::before {
            content: '';
            position: absolute;
            left: 20px;
            top: 0; bottom: 0;
            width: 2px;
            background: #E9ECEF;
        }
        .timeline-item {
            display: flex;
            align-items: flex-start;
            gap: 1.1rem;
            margin-bottom: 1.5rem;
            position: relative;
        }
        .timeline-dot {
            width: 42px; height: 42px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            position: relative;
            z-index: 1;
            font-size: 1rem;
            transition: all 0.3s;
        }
        .timeline-dot.done {
            background: #1A365D;
            color: #D4AF37;
            box-shadow: 0 0 0 4px rgba(26,54,93,0.15);
        }
        .timeline-dot.pending {
            background: #E9ECEF;
            color: #adb5bd;
            border: 2px dashed #dee2e6;
        }
        .timeline-dot.current {
            background: #D4AF37;
            color: #1A365D;
            box-shadow: 0 0 0 4px rgba(212,175,55,0.25);
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0%, 100% { box-shadow: 0 0 0 4px rgba(212,175,55,0.25); }
            50%       { box-shadow: 0 0 0 8px rgba(212,175,55,0.1); }
        }
        .timeline-body { flex: 1; padding-top: 0.5rem; }
        .timeline-title { font-weight: 600; font-size: 0.9rem; color: #1A365D; margin: 0; }
        .timeline-title.pending { color: #adb5bd; font-weight: 400; }
        .timeline-meta { font-size: 0.75rem; color: #6c757d; margin-top: 0.1rem; }
        .timeline-note {
            background: #f8f9fa;
            border-radius: 5px;
            padding: 0.5rem 0.75rem;
            font-size: 0.8rem;
            color: #495057;
            margin-top: 0.4rem;
            border-left: 3px solid #D4AF37;
        }

        /* ── Upload Section ──────────────────────── */
        .upload-item {
            border: 1px solid #E9ECEF;
            border-radius: 6px;
            padding: 0.85rem 1rem;
            margin-bottom: 0.6rem;
            transition: all 0.2s;
        }
        .upload-item.uploaded { border-color: rgba(25,135,84,0.3); background: rgba(25,135,84,0.04); }
        .upload-item-label { font-size: 0.85rem; font-weight: 600; color: #1A365D; }
        .upload-item-status { font-size: 0.75rem; }
        .status-uploaded { color: #198754; }
        .status-missing  { color: #dc3545; }
        .overall-progress {
            height: 8px;
            background: #E9ECEF;
            border-radius: 4px;
            overflow: hidden;
        }
        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #1A365D, #D4AF37);
            border-radius: 4px;
            transition: width 0.5s ease;
        }
    </style>
</head>
<body>

{{-- Header --}}
<header class="portal-header">
    <div class="brand">
        <div class="logo-box">N</div>
        <div>
            <div class="brand-name">Notaris Marcellino Vincentcio</div>
            <div class="brand-sub">Portal Pelacakan Dokumen Publik</div>
        </div>
    </div>
    <a href="{{ route('portal.tracking') }}" class="btn btn-sm"
       style="background:rgba(255,255,255,0.1);color:white;border-color:rgba(255,255,255,0.2);font-size:0.8rem;">
        <i class="bi bi-arrow-left me-1"></i>Lacak Kode Lain
    </a>
</header>

<div class="container py-4" style="max-width:1000px;">

    {{-- Flash Success Upload --}}
    @if(session('upload_success'))
        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('upload_success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Info Banner --}}
    <div class="card mb-4" style="border-left: 4px solid #D4AF37 !important;">
        <div class="card-body py-3">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div style="font-size:0.72rem;letter-spacing:0.06em;text-transform:uppercase;color:#6c757d;">Kode Pelacakan</div>
                    <div style="font-family:'Lora',serif;font-size:1.4rem;font-weight:700;color:#1A365D;letter-spacing:0.1em;">
                        {{ $kode }}
                    </div>
                    <div style="font-size:0.85rem;color:#495057;margin-top:0.2rem;">
                        <strong>{{ $tax->client->nama_lengkap ?? '—' }}</strong>
                        &nbsp;·&nbsp; {{ $tax->jenis_akta }}
                        &nbsp;·&nbsp; Rp {{ number_format($tax->nilai_transaksi, 0, ',', '.') }}
                    </div>
                </div>
                <div class="col-md-4 text-md-end mt-2 mt-md-0">
                    @php
                        $statusBerkasColors = [
                            'menunggu_pembayaran' => ['bg' => '#dc3545',   'icon' => 'bi-hourglass'],
                            'verifikasi_berkas'   => ['bg' => '#fd7e14',   'icon' => 'bi-search'],
                            'hitung_pajak'        => ['bg' => '#0d6efd',   'icon' => 'bi-cpu-fill'],
                            'proses_akta'         => ['bg' => '#D4AF37',   'icon' => 'bi-pen-fill'],
                            'selesai'             => ['bg' => '#198754',   'icon' => 'bi-check-circle-fill'],
                        ];
                        $sbLabel = \App\Models\Tax::STATUS_BERKAS[$tax->status_berkas] ?? 'Sedang Diproses';
                        $sbStyle = $statusBerkasColors[$tax->status_berkas] ?? ['bg' => '#D4AF37', 'icon' => 'bi-hourglass-split'];
                    @endphp
                    <span class="badge" style="background:{{ $sbStyle['bg'] }};color:white;padding:0.5rem 1rem;font-size:0.8rem;border-radius:20px;font-weight:700;">
                        <i class="bi {{ $sbStyle['icon'] }} me-1"></i>{{ $sbLabel }}
                    </span>
                </div>
            </div>

            {{-- ── Alur Status Berkas Mini Stepper ────────────────────── --}}
            @php
                $allSB      = \App\Models\Tax::STATUS_BERKAS;
                $sbKeys     = array_keys($allSB);
                $curSBIdx   = array_search($tax->status_berkas, $sbKeys);
            @endphp
            <div class="d-flex align-items-center gap-0 mt-3 overflow-auto pb-1">
                @foreach($allSB as $sbKey => $sbLbl)
                @php
                    $sIdx   = array_search($sbKey, $sbKeys);
                    $sDone  = $sIdx < $curSBIdx;
                    $sCur   = $sIdx === $curSBIdx;
                @endphp
                <div class="d-flex flex-column align-items-center flex-shrink-0" style="min-width:80px;position:relative;">
                    @if(!$loop->first)
                    <div style="position:absolute;top:14px;right:50%;width:100%;height:2px;background:{{ $sDone || $sCur ? '#1A365D' : '#dee2e6' }};z-index:0;"></div>
                    @endif
                    <div style="
                        width:30px;height:30px;border-radius:50%;display:flex;align-items:center;justify-content:center;
                        z-index:1;font-size:0.75rem;position:relative;
                        {{ $sCur  ? 'background:#D4AF37;color:#1A365D;box-shadow:0 0 0 3px rgba(212,175,55,0.25);' : '' }}
                        {{ $sDone ? 'background:#1A365D;color:#D4AF37;' : '' }}
                        {{ (!$sDone && !$sCur) ? 'background:#E9ECEF;color:#adb5bd;border:2px dashed #dee2e6;' : '' }}
                    ">
                        @if($sDone) <i class="bi bi-check-lg"></i>
                        @elseif($sCur) <i class="bi bi-arrow-right-circle-fill"></i>
                        @else {{ $sIdx + 1 }}
                        @endif
                    </div>
                    <div style="font-size:0.6rem;text-align:center;margin-top:0.25rem;color:{{ $sCur ? '#1A365D' : ($sDone ? '#495057' : '#adb5bd') }};font-weight:{{ $sCur ? '700' : '400' }};max-width:70px;line-height:1.2;">
                        {{ $sbLbl }}
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>


    <div class="row g-4">

        {{-- ── Kolom Kiri: Timeline Progress ──────────────────── --}}
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header">
                    <i class="bi bi-diagram-3-fill me-2"></i>Riwayat Proses Dokumen
                </div>
                <div class="card-body">

                    @php
                        $progressPct = count($doneStatus) > 0
                            ? round((count($doneStatus) / count($allStatus)) * 100)
                            : 0;
                    @endphp

                    {{-- Progress Bar --}}
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span style="font-size:0.78rem;color:#6c757d;">Progres Keseluruhan</span>
                            <span style="font-size:0.78rem;font-weight:700;color:#1A365D;">{{ $progressPct }}%</span>
                        </div>
                        <div class="overall-progress">
                            <div class="progress-fill" style="width:{{ $progressPct }}%;"></div>
                        </div>
                    </div>

                    <div class="timeline mt-3">
                        @foreach($allStatus as $idx => $status)
                            @php
                                $isDone    = in_array($status, $doneStatus);
                                $isCurrent = $isDone && ($status === end($doneStatus));
                                $trackEntry = $tax->trackings->firstWhere('status_proses', $status);
                                $dotClass  = $isDone ? ($isCurrent ? 'current' : 'done') : 'pending';
                                $dotIcon   = $isDone ? 'bi-check-lg' : 'bi-circle';
                            @endphp
                            <div class="timeline-item">
                                <div class="timeline-dot {{ $dotClass }}">
                                    @if($isCurrent)
                                        <i class="bi bi-arrow-right-circle-fill"></i>
                                    @elseif($isDone)
                                        <i class="bi bi-check-lg"></i>
                                    @else
                                        <span style="font-size:0.75rem;font-weight:700;">{{ $idx + 1 }}</span>
                                    @endif
                                </div>
                                <div class="timeline-body">
                                    <p class="timeline-title {{ !$isDone ? 'pending' : '' }}">
                                        {{ $status }}
                                    </p>
                                    @if($isDone && $trackEntry)
                                        <div class="timeline-meta">
                                            <i class="bi bi-clock me-1"></i>
                                            {{ $trackEntry->created_at->isoFormat('dddd, D MMMM YYYY — HH:mm') }} WIB
                                            @if($trackEntry->updated_oleh)
                                                &nbsp;·&nbsp; Oleh: {{ $trackEntry->updated_oleh }}
                                            @endif
                                        </div>
                                        @if($trackEntry->keterangan)
                                            <div class="timeline-note">
                                                {{ $trackEntry->keterangan }}
                                            </div>
                                        @endif
                                    @else
                                        <div class="timeline-meta">Menunggu pemrosesan</div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- ── Kolom Kanan: Upload Berkas ──────────────────────── --}}
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <span><i class="bi bi-folder-fill me-2"></i>Unggah Kelengkapan Berkas</span>
                    @php
                        $client = $tax->client;
                        $berkasList = [
                            'ktp'          => ['label' => 'Kartu Tanda Penduduk (KTP)', 'icon' => 'bi-person-vcard-fill'],
                            'kk'           => ['label' => 'Kartu Keluarga (KK)',         'icon' => 'bi-people-fill'],
                            'npwp'         => ['label' => 'NPWP Wajib Pajak',           'icon' => 'bi-receipt-cutoff'],
                            'sertifikat'   => ['label' => 'Sertifikat Tanah',            'icon' => 'bi-file-earmark-text-fill'],
                            'pbb_2026'     => ['label' => 'SPPT PBB Tahun 2026',        'icon' => 'bi-building-fill'],
                        ];
                        $totalBerkas     = count($berkasList);
                        $uploadedCount   = collect($berkasList)->filter(fn($b,$k) => $client->{'file_'.$k})->count();
                        $berkasProgress  = round(($uploadedCount / $totalBerkas) * 100);
                    @endphp
                    <span style="font-size:0.75rem;color:#6c757d;">{{ $uploadedCount }}/{{ $totalBerkas }} berkas</span>
                </div>
                <div class="card-body">

                    {{-- Alert error upload (tampil jika ada) --}}
                    @if($errors->any())
                        <div class="alert alert-danger" style="font-size:0.82rem;border-radius:6px;">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <strong>Unggah Gagal:</strong> {{ $errors->first() }}
                        </div>
                    @endif

                    <p style="font-size:0.82rem;color:#6c757d;margin-bottom:1rem;">
                        Unggah dokumen asli dalam format <strong>PDF, JPG, atau PNG</strong> (maks. 2 MB per berkas).
                    </p>

                    {{-- Progress Berkas --}}
                    <div class="mb-3">
                        <div class="overall-progress">
                            <div class="progress-fill" style="width:{{ $berkasProgress }}%;"></div>
                        </div>
                        <div style="font-size:0.72rem;color:#6c757d;margin-top:0.3rem;">{{ $berkasProgress }}% kelengkapan berkas diunggah</div>
                    </div>

                    @foreach($berkasList as $key => $info)
                        @php
                            $fileField   = 'file_' . $key;
                            $isUploaded  = !empty($client->$fileField);
                        @endphp
                        <div class="upload-item {{ $isUploaded ? 'uploaded' : '' }}">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi {{ $info['icon'] }}" style="color:{{ $isUploaded ? '#198754' : '#1A365D' }};font-size:1rem;"></i>
                                    <div>
                                        <div class="upload-item-label">{{ $info['label'] }}</div>
                                        @if($isUploaded)
                                            <div class="upload-item-status status-uploaded">
                                                <i class="bi bi-check-circle-fill me-1"></i>Berkas telah diunggah
                                                &nbsp;
                                                <a href="{{ Storage::url($client->$fileField) }}" target="_blank"
                                                   style="color:#198754;font-size:0.72rem;">
                                                    <i class="bi bi-eye me-1"></i>Lihat
                                                </a>
                                            </div>
                                        @else
                                            <div class="upload-item-status status-missing">
                                                <i class="bi bi-x-circle-fill me-1"></i>Belum diunggah
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <button class="btn btn-sm"
                                        style="font-size:0.75rem;border:1px solid #E9ECEF;color:#1A365D;"
                                        type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#collapse-{{ $key }}">
                                    <i class="bi bi-upload me-1"></i>
                                    {{ $isUploaded ? 'Perbarui' : 'Unggah' }}
                                </button>
                            </div>
                            <div class="collapse {{ session('upload_error_key') == $key || session('upload_success_key') == $key ? 'show' : '' }}" id="collapse-{{ $key }}">
                                <form action="{{ route('portal.upload') }}" method="POST" enctype="multipart/form-data"
                                      id="form-upload-{{ $key }}">
                                    @csrf
                                    <input type="hidden" name="kode_tracking" value="{{ $kode }}">
                                    <input type="hidden" name="jenis_berkas"  value="{{ $key }}">
                                    <div class="input-group input-group-sm mt-1">
                                        <input type="file"
                                               name="berkas"
                                               class="form-control"
                                               accept=".pdf,.jpg,.jpeg,.png"
                                               id="file-{{ $key }}"
                                               required>
                                        <button type="submit" class="btn btn-primary btn-sm"
                                                id="btn-submit-upload-{{ $key }}">
                                            <i class="bi bi-cloud-upload-fill me-1"></i>Kirim
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <p class="text-center mt-4" style="font-size:0.72rem;color:#adb5bd;">
        Halaman ini diperbarui secara otomatis setiap kali staf kami memperbarui status dokumen Anda.<br>
        © {{ date('Y') }} Kantor Notaris Marcellino Vincentcio, S.H., M.Kn.
    </p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
