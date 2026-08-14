<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kuitansi Pembayaran — Notaris Marcellino Vincentcio</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Lora:wght@400;600;700&family=Inter:wght@400;500;600&display=swap');
        body { background: white; font-family: 'Inter', sans-serif; }
        .kuitansi-wrap { max-width: 780px; margin: 2rem auto; padding: 2.5rem; border: 2px solid #1A365D; border-radius: 6px; }
        .kop-surat { border-bottom: 3px solid #D4AF37; padding-bottom: 1rem; margin-bottom: 1.5rem; }
        .nama-kantor { font-family: 'Lora', serif; font-size: 1.5rem; font-weight: 700; color: #1A365D; }
        .tanda-tangan { border-top: 1px solid #212529; width: 200px; margin-top: 3.5rem; }
        .judul-kuitansi { font-family: 'Lora', serif; font-size: 1.3rem; font-weight: 700; color: #1A365D; text-align: center; margin: 1.5rem 0 0.25rem; letter-spacing: 0.08em; text-transform: uppercase; }
        .nominasi-besar { font-size: 1.4rem; font-weight: 700; color: #1A365D; font-family: 'Lora', serif; }
        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body>
<div class="kuitansi-wrap print-container" id="kuitansi-{{ $document->id }}">

    {{-- Kop Surat --}}
    <div class="kop-surat d-flex align-items-start gap-3">
        <div style="width:64px;height:48px;background:#1A365D;border-radius:6px;display:flex;align-items:center;justify-content:center;color:#D4AF37;font-family:'Lora',serif;font-size:1.5rem;font-weight:700;flex-shrink:0;">N</div>
        <div>
            <div class="nama-kantor">Kantor Notaris Marcellino Vincentcio, S.H., M.Kn.</div>
            <div style="font-size:0.82rem;color:#6c757d;">Sistem Administrasi Akta Notaris — Terdaftar dan Tersertifikasi</div>
        </div>
    </div>

    <div class="judul-kuitansi">Kuitansi Pembayaran</div>
    <p class="text-center text-muted" style="font-size:0.82rem;margin-bottom:1.5rem;">Nomor Dokumen: KT-{{ str_pad($document->id, 5, '0', STR_PAD_LEFT) }}</p>

    <table class="table table-borderless" style="font-size:0.9rem;">
        <tr>
            <td style="width:35%;color:#6c757d;padding:0.4rem 0;">Tanggal Penerbitan</td>
            <td style="padding:0.4rem 0;">: {{ now()->isoFormat('DD MMMM YYYY') }}</td>
        </tr>
        <tr>
            <td style="color:#6c757d;padding:0.4rem 0;">Nama Klien</td>
            <td style="padding:0.4rem 0;">: <strong>{{ $document->client->nama_lengkap ?? '—' }}</strong></td>
        </tr>
        <tr>
            <td style="color:#6c757d;padding:0.4rem 0;">Nomor KTP</td>
            <td style="padding:0.4rem 0;">: {{ $document->client->ktp ?? '—' }}</td>
        </tr>
        <tr>
            <td style="color:#6c757d;padding:0.4rem 0;">Nomor NPWP</td>
            <td style="padding:0.4rem 0;">: {{ $document->client->npwp ?? '—' }}</td>
        </tr>
        <tr>
            <td style="color:#6c757d;padding:0.4rem 0;">Jenis Akta</td>
            <td style="padding:0.4rem 0;">: {{ $document->tax->jenis_akta ?? '—' }}</td>
        </tr>
        <tr>
            <td style="color:#6c757d;padding:0.4rem 0;">Nilai Transaksi</td>
            <td style="padding:0.4rem 0;">: Rp {{ $document->tax ? number_format($document->tax->nilai_transaksi, 0, ',', '.') : '—' }}</td>
        </tr>
        <tr>
            <td style="color:#6c757d;padding:0.4rem 0;">Tarif PPh Final</td>
            <td style="padding:0.4rem 0;">: {{ $document->tax->pph ?? '—' }}%</td>
        </tr>
    </table>

    <div style="background:#1A365D;border-radius:6px;padding:1.25rem 1.5rem;margin:1rem 0;">
        <div style="font-size:0.72rem;text-transform:uppercase;letter-spacing:0.07em;color:rgba(255,255,255,0.65);">Total Kewajiban PPh Final Pasal 4 Ayat 2 yang Telah Dibayarkan</div>
        <div class="nominasi-besar" style="color:#D4AF37;margin-top:0.25rem;">
            Rp {{ $document->tax ? number_format($document->tax->total_pajak, 0, ',', '.') : '0' }}
        </div>
    </div>

    <div style="background:#f8f9fa;border-radius:6px;padding:0.85rem 1rem;font-size:0.82rem;color:#6c757d;">
        <strong>Dasar Pengenaan:</strong><br>
        {{ $document->tax->keterangan_aturan ?? '—' }}
    </div>

    <div class="d-flex justify-content-end mt-4">
        <div class="text-center">
            <p style="font-size:0.85rem;margin-bottom:0;">Hormat Kami,</p>
            <div class="tanda-tangan mx-auto"></div>
            <p style="font-family:'Lora',serif;font-weight:700;margin:0.3rem 0 0;font-size:0.95rem;">Marcellino Vincentcio, S.H., M.Kn.</p>
            <p style="font-size:0.75rem;color:#6c757d;">Notaris</p>
        </div>
    </div>
</div>

<div class="text-center my-4 no-print">
    <button onclick="window.print()" class="btn btn-primary" id="btn-print-kuitansi">
        <i class="bi bi-printer-fill me-2"></i>Cetak Kuitansi
    </button>
    <a href="{{ route('documents.index') }}" class="btn btn-outline-secondary ms-2" id="btn-kembali-kuitansi">Kembali</a>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"></script>
</body>
</html>
