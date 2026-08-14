@extends('layouts.app')

@section('title', 'Manajemen Kuitansi & Dokumen')
@section('page-title', 'Manajemen Kuitansi & Dokumen')

@section('content')

<!-- Header Halaman -->
<div class="page-header mb-4">
    <div>
        <h2 class="mb-1 d-flex align-items-center gap-2">
            <i class="bi bi-file-earmark-text-fill text-primary"></i>
            Manajemen Kuitansi &amp; Dokumen
        </h2>
        <p class="page-subtitle mb-0">Penerbitan, pengarsipan, dan pencetakan kuitansi pembayaran serta surat serah terima berkas client.</p>
    </div>
</div>

<!-- Cards Ringkasan Stat -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="metric-card">
            <div class="metric-icon bg-navy">
                <i class="bi bi-files"></i>
            </div>
            <div>
                <h3 class="metric-value">{{ $documents->total() }}</h3>
                <p class="metric-label">Total Dokumen Terbit</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="metric-card">
            <div class="metric-icon bg-gold">
                <i class="bi bi-receipt"></i>
            </div>
            <div>
                <h3 class="metric-value">{{ \App\Models\Document::where('jenis_dokumen', 'kuitansi')->count() }}</h3>
                <p class="metric-label">Kuitansi Pembayaran</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="metric-card">
            <div class="metric-icon bg-green">
                <i class="bi bi-file-earmark-check"></i>
            </div>
            <div>
                <h3 class="metric-value">{{ \App\Models\Document::where('jenis_dokumen', 'serah_terima')->count() }}</h3>
                <p class="metric-label">Surat Serah Terima</p>
            </div>
        </div>
    </div>
</div>

<!-- Card Utama: Search & Tabel Dokumen -->
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-archive-fill text-primary"></i>
            <span class="fw-bold text-dark">Riwayat Pengarsipan Dokumen</span>
            <span class="badge bg-light text-secondary rounded-pill px-2.5 py-1 font-monospace" style="font-size:0.78rem;">
                {{ $documents->total() }} Dokumen
            </span>
        </div>

        <!-- Filter Pencarian -->
        <form method="GET" action="{{ route('documents.index') }}" class="d-flex gap-2 align-items-center" id="form-cari-dokumen">
            <div class="input-group input-group-sm" style="max-width: 320px;">
                <span class="input-group-text bg-light border-end-0">
                    <i class="bi bi-search text-muted"></i>
                </span>
                <input type="text" 
                       name="search" 
                       class="form-control bg-light border-start-0 ps-0"
                       placeholder="Cari nama klien..."
                       value="{{ request('search') }}"
                       id="input-cari-dokumen">
                @if(request('search'))
                    <a href="{{ route('documents.index') }}" class="btn btn-outline-secondary" title="Reset Pencarian">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @else
                    <button type="submit" class="btn btn-primary">Cari</button>
                @endif
            </div>
        </form>
    </div>

    <div class="card-body p-0">
        @if($documents->isEmpty())
            <div class="text-center py-5 my-3 text-muted">
                <div class="mb-3">
                    <div class="d-inline-flex align-items-center justify-content-center bg-light rounded-circle p-3" style="width: 70px; height: 70px;">
                        <i class="bi bi-file-earmark-x display-6 text-secondary"></i>
                    </div>
                </div>
                <h6 class="fw-bold text-dark mb-1">Belum Ada Dokumen Terdaftar</h6>
                <p class="small text-muted mb-3" style="max-width: 380px; margin: 0 auto;">
                    Dokumen akan otomatis dibuat saat Anda menyelesaikan simulasi &amp; perhitungan di modul Kalkulator Pajak.
                </p>
                <a href="{{ route('calculator.index') }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-cpu-fill me-1.5"></i>Buka Kalkulator Pajak
                </a>
            </div>
        @else
            <div class="table-responsive" style="overflow-x: auto;">
                <table class="table table-hover align-middle mb-0" id="tabel-dokumen">
                    <thead class="table-light text-nowrap">
                        <tr>
                            <th class="ps-4" style="width: 70px;">ID</th>
                            <th>Nama Klien</th>
                            <th>Jenis Akta &amp; Transaksi</th>
                            <th class="text-end">Total Pajak</th>
                            <th class="text-center">Kategori Dokumen</th>
                            <th class="text-center">Tanggal Terbit</th>
                            <th class="text-center">Dokumen Serah Terima</th>
                            <th class="text-center">Cetak Kuitansi</th>
                            <th class="text-center pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($documents as $doc)
                        @php
                            $serahTerimaDoc = null;
                            $kuitansiDoc    = null;

                            if ($doc->jenis_dokumen === 'kuitansi') {
                                $kuitansiDoc = $doc;
                                if ($doc->tax) {
                                    $serahTerimaDoc = $doc->tax->documents()
                                        ->where('jenis_dokumen', 'serah_terima')
                                        ->first();
                                }
                            } elseif ($doc->jenis_dokumen === 'serah_terima') {
                                $serahTerimaDoc = $doc;
                                if ($doc->tax) {
                                    $kuitansiDoc = $doc->tax->documents()
                                        ->where('jenis_dokumen', 'kuitansi')
                                        ->first() ?? $doc;
                                } else {
                                    $kuitansiDoc = $doc;
                                }
                            }
                        @endphp
                        <tr id="row-doc-{{ $doc->id }}">
                            <td class="ps-4 font-monospace text-muted fw-semibold text-nowrap" style="font-size: 0.85rem;">
                                #{{ sprintf('%04d', $doc->id) }}
                            </td>
                            <td class="text-nowrap">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="user-avatar-sm bg-primary-subtle text-primary fw-bold rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:32px; height:32px; font-size:0.75rem;">
                                        {{ strtoupper(substr($doc->client->nama_lengkap ?? 'K', 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="fw-semibold text-dark text-nowrap">{{ $doc->client->nama_lengkap ?? '—' }}</div>
                                        @if($doc->client && $doc->client->npwp)
                                            <small class="text-muted text-nowrap" style="font-size:0.72rem;"><i class="bi bi-card-text me-1"></i>NPWP Terdaftar</small>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="d-inline-block text-truncate align-middle" style="max-width: 200px;" title="{{ $doc->tax->jenis_akta ?? '—' }}">
                                    {{ $doc->tax->jenis_akta ?? '—' }}
                                </span>
                            </td>
                            <td class="text-end text-nowrap">
                                @if($doc->tax)
                                    <span class="fw-bold text-dark font-monospace text-nowrap" style="font-size:0.9rem;">
                                        Rp {{ number_format($doc->tax->total_pajak, 0, ',', '.') }}
                                    </span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="text-center text-nowrap">
                                @if($doc->jenis_dokumen === 'kuitansi')
                                    <span class="badge bg-warning-subtle text-dark border border-warning-subtle px-2.5 py-1.5 rounded-2 text-nowrap">
                                        <i class="bi bi-receipt text-warning me-1"></i>Kuitansi
                                    </span>
                                @else
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1.5 rounded-2 text-nowrap">
                                        <i class="bi bi-file-earmark-check text-success me-1"></i>Serah Terima
                                    </span>
                                @endif
                            </td>
                            <td class="text-center text-muted text-nowrap" style="font-size:0.85rem;">
                                {{ $doc->tanggal_cetak ? $doc->tanggal_cetak->format('d/m/Y') : '—' }}
                            </td>
                            
                            {{-- ── Kolom 1: Serah Terima (Cetak / Terbitkan Serah Terima) ── --}}
                            <td class="text-center text-nowrap">
                                @if($serahTerimaDoc)
                                    <a href="{{ route('documents.print-serah-terima', $serahTerimaDoc) }}"
                                       target="_blank"
                                       class="btn btn-sm btn-outline-success text-nowrap d-inline-flex align-items-center gap-1"
                                       id="btn-cetak-serah-terima-{{ $doc->id }}"
                                       title="Cetak Surat Serah Terima Berkas">
                                        <i class="bi bi-printer-fill"></i>
                                        <span>Cetak Serah Terima</span>
                                    </a>
                                @elseif($doc->tax)
                                    <form action="{{ route('documents.serah-terima') }}" method="POST" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="tax_id" value="{{ $doc->tax_id }}">
                                        <button type="submit"
                                                class="btn btn-sm btn-outline-primary text-nowrap d-inline-flex align-items-center gap-1"
                                                id="btn-buat-serah-terima-{{ $doc->id }}"
                                                title="Terbitkan Berkas Serah Terima Baru">
                                            <i class="bi bi-file-earmark-plus"></i>
                                            <span>Terbitkan Serah Terima</span>
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted small">—</span>
                                @endif
                            </td>

                            {{-- ── Kolom 2: Cetak Kuitansi ── --}}
                            <td class="text-center text-nowrap">
                                @if($kuitansiDoc)
                                    <a href="{{ route('documents.print-kuitansi', $kuitansiDoc) }}"
                                       target="_blank"
                                       class="btn btn-sm btn-primary text-nowrap d-inline-flex align-items-center gap-1"
                                       id="btn-cetak-kuitansi-{{ $doc->id }}"
                                       title="Cetak Kuitansi Pembayaran">
                                        <i class="bi bi-printer-fill"></i>
                                        <span>Cetak Kuitansi</span>
                                    </a>
                                @else
                                    <span class="text-muted small">—</span>
                                @endif
                            </td>

                            {{-- ── Kolom Aksi (Hapus) ── --}}
                            <td class="text-center pe-4 text-nowrap">
                                <button type="button"
                                        class="btn btn-sm btn-outline-danger text-nowrap d-inline-flex align-items-center gap-1"
                                        id="btn-hapus-doc-{{ $doc->id }}"
                                        data-doc-id="{{ $doc->id }}"
                                        data-doc-nama="{{ $doc->client->nama_lengkap ?? '' }}"
                                        data-doc-jenis="{{ $doc->jenis_dokumen === 'kuitansi' ? 'Kuitansi' : 'Surat Serah Terima' }}"
                                        onclick="konfirmasiHapus(this)"
                                        title="Hapus Dokumen Ini">
                                    <i class="bi bi-trash3-fill"></i>
                                    <span>Hapus</span>
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    @if($documents->hasPages())
        <div class="card-footer bg-white border-top py-3 d-flex align-items-center justify-content-between">
            <div class="small text-muted">
                Menampilkan <strong>{{ $documents->firstItem() }}</strong> - <strong>{{ $documents->lastItem() }}</strong> dari <strong>{{ $documents->total() }}</strong> dokumen
            </div>
            <div>
                {{ $documents->withQueryString()->links() }}
            </div>
        </div>
    @endif
</div>

{{-- ═══ Modal Konfirmasi Hapus ══════════════════════════════════ --}}
<div class="modal fade" id="modalHapusDoc" tabindex="-1" aria-labelledby="labelHapusDoc" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 10px;">
            <div class="modal-header bg-danger-subtle text-danger border-0 py-3">
                <h5 class="modal-title fs-6 fw-bold d-flex align-items-center gap-2" id="labelHapusDoc">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    Konfirmasi Hapus Dokumen
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-4">
                <p class="mb-2 text-secondary" style="font-size:0.9rem;">Apakah Anda yakin ingin menghapus dokumen arsip berikut?</p>
                <div class="p-3 bg-light rounded-3 border border-secondary-subtle mb-3">
                    <div class="fw-bold text-dark mb-1" id="modal-doc-info">—</div>
                    <div class="small text-muted"><i class="bi bi-shield-exclamation me-1"></i>Data dokumen ini akan dihapus dari riwayat pencetakan.</div>
                </div>
                <p class="mb-0 text-muted" style="font-size:0.8rem;">
                    <i class="bi bi-info-circle text-primary me-1"></i>Tindakan penghapusan ini bersifat permanen dan tidak dapat dibatalkan.
                </p>
            </div>
            <div class="modal-footer bg-light border-0 py-2 px-4">
                <button type="button" class="btn btn-sm btn-secondary px-3" data-bs-dismiss="modal" id="btn-batal-hapus">
                    Batal
                </button>
                <form id="form-hapus-doc" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger px-3 d-inline-flex align-items-center gap-1.5" id="btn-konfirmasi-hapus">
                        <i class="bi bi-trash3-fill"></i>
                        <span>Ya, Hapus Dokumen</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function konfirmasiHapus(btn) {
    const docId    = btn.dataset.docId;
    const docNama  = btn.dataset.docNama;
    const docJenis = btn.dataset.docJenis;

    document.getElementById('modal-doc-info').textContent =
        docJenis + ' — ' + docNama + ' (ID #' + docId + ')';

    document.getElementById('form-hapus-doc').action = '/dokumen/' + docId;

    const modal = new bootstrap.Modal(document.getElementById('modalHapusDoc'));
    modal.show();
}
</script>
@endpush
