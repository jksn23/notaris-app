@extends('layouts.app')

@section('title', 'Kalkulator Pajak — Forward Chaining')
@section('page-title', 'Kalkulator Pajak PPh Final')

@section('content')

<div class="page-header">
    <div>
        <h2><i class="bi bi-cpu-fill me-2"></i>Mesin Kalkulasi Pajak — Algoritma Forward Chaining</h2>
        <p class="page-subtitle">Masukkan parameter fakta transaksi untuk menjalankan inferensi PPh Final Pasal 4 Ayat 2.</p>
    </div>
</div>

<div class="row g-4">
    {{-- ── Panel Input Fakta ─────────────────────────────── --}}
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header">
                <i class="bi bi-input-cursor-text me-2"></i>Parameter Fakta Transaksi
            </div>
            <div class="card-body">
                <form action="{{ route('calculator.calculate') }}" method="POST" id="form-kalkulator" novalidate>
                    @csrf

                    {{-- Pilih Klien --}}
                    <div class="mb-4">
                        <label for="client_id" class="form-label">
                            Pilih Klien <span class="text-danger">*</span>
                        </label>
                        <select name="client_id" id="client_id" class="form-select" required>
                            <option value="" disabled selected>— Pilih Klien dari Basis Data —</option>
                            @foreach($clients as $c)
                                <option value="{{ $c->id }}"
                                    data-npwp="{{ $c->status_npwp ? 'ya' : 'tidak' }}"
                                    {{ (isset($request) && $request->client_id == $c->id) ? 'selected' : '' }}>
                                    {{ $c->nama_lengkap }}
                                    ({{ $c->status_npwp ? 'Memiliki NPWP' : 'Tanpa NPWP' }})
                                </option>
                            @endforeach
                        </select>
                        {{-- Status NPWP Otomatis --}}
                        <div id="status-npwp-info" class="mt-2 d-none">
                            <small class="fw-semibold" id="teks-status-npwp"></small>
                        </div>
                    </div>


                    {{-- Nilai Transaksi --}}
                    <div class="mb-4">
                        <label for="nilai_transaksi" class="form-label">
                            Nominal Nilai Transaksi (NJOP / Riil) <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text" style="background:var(--color-primary);color:white;border-color:var(--color-primary);">Rp</span>
                            <input type="number"
                                   name="nilai_transaksi"
                                   id="nilai_transaksi"
                                   class="form-control"
                                   placeholder="Contoh: 500000000"
                                   min="1"
                                   step="1000"
                                   value="{{ isset($request) ? $request->nilai_transaksi : '' }}"
                                   required>
                        </div>
                        <small class="text-muted" id="preview-nilai"></small>
                    </div>

                    <hr style="border-color:var(--color-border);">

                    <button type="submit" class="btn btn-primary w-100 py-2" id="btn-hitung-pajak">
                        <i class="bi bi-cpu-fill me-2"></i>
                        Jalankan Mesin Inferensi — Hitung Pajak
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- ── Panel Output Konklusi ────────────────────────── --}}
    <div class="col-lg-7">

        @if(isset($result))
            @if($result['success'])
                {{-- ── Hasil Sukses ──────────────────────────── --}}
                <div class="tax-result-panel animate-fade" id="panel-hasil-pajak">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="rule-tag">{{ $result['rule_id'] }}</span>
                        <span style="font-size:0.82rem;color:var(--color-text-muted);">Aturan Tereksekusi (Fired)</span>
                    </div>

                    <h3 style="font-family:var(--font-heading);color:var(--color-primary);font-size:1rem;margin-bottom:0.25rem;">
                        {{ $result['jenis_akta'] }}
                    </h3>
                    <p style="color:var(--color-text-muted);font-size:0.85rem;">
                        Klien: <strong>{{ $client->nama_lengkap }}</strong>
                        &nbsp;|&nbsp;
                        NPWP: {{ $client->status_npwp ? '<span class="badge-npwp-on">Memiliki</span>' : '<span class="badge-npwp-off">Tidak Memiliki</span>' }}
                    </p>

                    <hr class="gold-divider">

                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <div style="background:rgba(26,54,93,0.04);border-radius:var(--radius);padding:0.9rem 1rem;">
                                <div style="font-size:0.72rem;text-transform:uppercase;letter-spacing:0.05em;color:var(--color-text-muted);">Nilai Transaksi</div>
                                <div style="font-family:var(--font-heading);font-size:1.1rem;color:var(--color-primary);font-weight:700;">
                                    Rp {{ number_format($result['nilai_transaksi'], 0, ',', '.') }}
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div style="background:rgba(212,175,55,0.1);border-radius:var(--radius);padding:0.9rem 1rem;">
                                <div style="font-size:0.72rem;text-transform:uppercase;letter-spacing:0.05em;color:var(--color-text-muted);">Tarif PPh Final</div>
                                <div style="font-family:var(--font-heading);font-size:1.1rem;color:#b8950c;font-weight:700;">
                                    {{ $result['tarif'] }}%
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Total Pajak --}}
                    <div style="background:var(--color-primary);border-radius:var(--radius);padding:1.2rem 1.5rem;" class="mb-3">
                        <div style="font-size:0.72rem;text-transform:uppercase;letter-spacing:0.06em;color:rgba(255,255,255,0.65);">Total Kewajiban PPh Final Pasal 4 Ayat 2</div>
                        <div class="total-nominal" style="color:var(--color-secondary);">
                            Rp {{ number_format($result['total_pajak'], 0, ',', '.') }}
                        </div>
                    </div>

                    {{-- Dasar Hukum --}}
                    <div style="background:rgba(26,54,93,0.04);border-radius:var(--radius);padding:1rem;" class="mb-3">
                        <div style="font-size:0.72rem;font-weight:600;color:var(--color-primary);margin-bottom:0.4rem;">
                            <i class="bi bi-book-fill me-1"></i>Landasan Peraturan Perundang-undangan:
                        </div>
                        <p style="font-size:0.85rem;color:var(--color-text);margin:0;line-height:1.5;">
                            {{ $result['dasar'] }}
                        </p>
                    </div>

                    {{-- Catatan NPWP --}}
                    <div class="alert alert-info" style="font-size:0.82rem;border-radius:var(--radius);">
                        <i class="bi bi-info-circle-fill me-2"></i>{{ $result['catatan_npwp'] }}
                    </div>

                    {{-- Kode Tracking --}}
                    @if(isset($result['kode_tracking']))
                    <div style="background:rgba(212,175,55,0.1);border:1px solid rgba(212,175,55,0.3);border-radius:var(--radius);padding:1rem 1.25rem;margin-bottom:1rem;">
                        <div style="font-size:0.72rem;text-transform:uppercase;letter-spacing:0.06em;color:#b8950c;margin-bottom:0.3rem;">
                            <i class="bi bi-qr-code me-1"></i>Kode Pelacakan Dokumen (Berikan kepada Pemohon)
                        </div>
                        <div style="font-family:'Lora',serif;font-size:1.5rem;font-weight:700;color:#1A365D;letter-spacing:0.15em;">
                            {{ $result['kode_tracking'] }}
                        </div>
                        <small style="font-size:0.75rem;color:#6c757d;">
                            Pemohon dapat menggunakan kode ini di:
                            <a href="{{ route('portal.tracking') }}" target="_blank" style="color:#1A365D;font-weight:600;">
                                {{ url('/layanan/lacak') }}
                            </a>
                        </small>
                    </div>
                    @endif

                    <div class="d-flex gap-2 flex-wrap">
                        <a href="{{ route('documents.index') }}" class="btn btn-gold" id="btn-lihat-dokumen">
                            <i class="bi bi-file-earmark-text-fill me-2"></i>Lihat Dokumen Kuitansi
                        </a>
                        @if(isset($result['kode_tracking']))
                        <a href="{{ route('trackings.index') }}" class="btn btn-outline-primary" id="btn-ke-tracking">
                            <i class="bi bi-diagram-3-fill me-2"></i>Kelola Tracking
                        </a>
                        @endif
                        <a href="{{ route('calculator.index') }}" class="btn btn-outline-secondary" id="btn-hitung-ulang">
                            <i class="bi bi-arrow-counterclockwise me-2"></i>Hitung Transaksi Baru
                        </a>
                    </div>
                </div>

            @else
                {{-- ── Hasil Gagal ───────────────────────────── --}}
                <div class="alert alert-danger" id="panel-hasil-gagal">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <strong>Inferensi Gagal:</strong> {{ $result['message'] }}
                </div>
            @endif

        @else
            {{-- ── State Awal (Belum Dihitung) ──────────────── --}}
            <div class="card h-100 d-flex align-items-center justify-content-center"
                 style="min-height:300px;" id="panel-awal-kalkulator">
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-cpu display-4 d-block mb-3" style="color:var(--color-primary);opacity:0.3;"></i>
                    <h5 style="font-family:var(--font-heading);color:var(--color-primary);opacity:0.5;">Mesin Inferensi Siap</h5>
                    <p style="font-size:0.85rem;">
                        Isi parameter fakta di sebelah kiri, kemudian tekan<br>
                        <strong>"Jalankan Mesin Inferensi"</strong> untuk memulai kalkulasi.
                    </p>
                </div>
            </div>
        @endif
    </div>
</div>

@endsection

@push('scripts')
<script>
// ── Auto-tampilkan status NPWP saat klien dipilih ─────────
document.getElementById('client_id').addEventListener('change', function () {
    const opt  = this.options[this.selectedIndex];
    const npwp = opt.dataset.npwp;
    const info = document.getElementById('status-npwp-info');
    const teks = document.getElementById('teks-status-npwp');

    info.classList.remove('d-none');
    if (npwp === 'ya') {
        teks.innerHTML = '<i class="bi bi-check-circle-fill me-1" style="color:#198754;"></i><span style="color:#198754;">Klien terdeteksi memiliki NPWP yang valid.</span>';
    } else {
        teks.innerHTML = '<i class="bi bi-x-circle-fill me-1" style="color:#dc3545;"></i><span style="color:#dc3545;">Klien terdeteksi tidak memiliki NPWP.</span>';
    }
});

// ── Preview nilai transaksi dalam format rupiah ───────────
document.getElementById('nilai_transaksi').addEventListener('input', function () {
    const val = parseInt(this.value);
    const prev = document.getElementById('preview-nilai');
    if (val > 0) {
        prev.textContent = '→ ' + val.toLocaleString('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 });
    } else {
        prev.textContent = '';
    }
});
</script>
@endpush
