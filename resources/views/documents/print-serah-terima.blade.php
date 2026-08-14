<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Serah Terima Berkas — Notaris Marcellino Vincentcio</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Lora:wght@400;600;700&family=Inter:wght@400;500;600&display=swap');
        body { background: white; font-family: 'Inter', sans-serif; }
        .wrap { max-width: 780px; margin: 2rem auto; padding: 2.5rem; border: 2px solid #1A365D; border-radius: 6px; }
        .kop-surat { border-bottom: 3px solid #D4AF37; padding-bottom: 1rem; margin-bottom: 1.5rem; }
        .nama-kantor { font-family: 'Lora', serif; font-size: 1.5rem; font-weight: 700; color: #1A365D; }
        .judul { font-family: 'Lora', serif; font-size: 1.3rem; font-weight: 700; color: #1A365D; text-align: center; margin: 1.5rem 0 0.25rem; letter-spacing: 0.08em; text-transform: uppercase; }
        .tanda-tangan-baris { display: flex; justify-content: space-between; margin-top: 3.5rem; }
        .ttd-col { text-align: center; }
        .ttd-line { border-top: 1px solid #212529; width: 180px; margin: 3.5rem auto 0.25rem; }
        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body>
<div class="wrap print-container" id="surat-serah-terima-{{ $document->id }}">

    <div class="kop-surat d-flex align-items-start gap-3">
        <div style="width:64px;height:48px;background:#1A365D;border-radius:6px;display:flex;align-items:center;justify-content:center;color:#D4AF37;font-family:'Lora',serif;font-size:1.5rem;font-weight:700;flex-shrink:0;">N</div>
        <div>
            <div class="nama-kantor">Kantor Notaris Marcellino Vincentcio, S.H., M.Kn.</div>
            <div style="font-size:0.82rem;color:#6c757d;">Sistem Administrasi Akta Notaris — Terdaftar dan Tersertifikasi</div>
        </div>
    </div>

    <div class="judul">Surat Serah Terima Berkas</div>
    <p class="text-center text-muted" style="font-size:0.82rem;margin-bottom:1.5rem;">
        Nomor Dokumen: SST-{{ str_pad($document->id, 5, '0', STR_PAD_LEFT) }} &nbsp;|&nbsp; {{ now()->isoFormat('DD MMMM YYYY') }}
    </p>

    <p style="font-size:0.9rem;line-height:1.7;text-align:justify;">
        Yang bertanda tangan di bawah ini, <strong>Kantor Notaris Marcellino Vincentcio, S.H., M.Kn.</strong>,
        dengan ini menyatakan bahwa telah menyerahkan berkas-berkas administrasi kepada:
    </p>

    <table class="table table-borderless" style="font-size:0.9rem;margin-bottom:1rem;">
        <tr>
            <td style="width:38%;color:#6c757d;padding:0.35rem 0;">Nama Penerima</td>
            <td style="padding:0.35rem 0;">: <strong>{{ $document->client->nama_lengkap ?? '—' }}</strong></td>
        </tr>
        <tr>
            <td style="color:#6c757d;padding:0.35rem 0;">Nomor KTP</td>
            <td style="padding:0.35rem 0;">: {{ $document->client->ktp ?? '—' }}</td>
        </tr>
        <tr>
            <td style="color:#6c757d;padding:0.35rem 0;">Nomor KK</td>
            <td style="padding:0.35rem 0;">: {{ $document->client->kk ?? '—' }}</td>
        </tr>
        <tr>
            <td style="color:#6c757d;padding:0.35rem 0;">Nomor NPWP</td>
            <td style="padding:0.35rem 0;">: {{ $document->client->npwp ?? '—' }}</td>
        </tr>
        <tr>
            <td style="color:#6c757d;padding:0.35rem 0;">Sertifikat Tanah</td>
            <td style="padding:0.35rem 0;">: {{ $document->client->sertifikat ?? '—' }}</td>
        </tr>
        <tr>
            <td style="color:#6c757d;padding:0.35rem 0;">Referensi PBB 2026</td>
            <td style="padding:0.35rem 0;">: {{ $document->client->pbb_2026 ?? '—' }}</td>
        </tr>
    </table>

    <p style="font-size:0.88rem;font-weight:600;margin-bottom:0.5rem;">Daftar Berkas yang Diserahkan:</p>
    <div style="border:1px solid #E9ECEF;border-radius:6px;padding:1rem;margin-bottom:1.25rem;font-size:0.88rem;">
        <div class="d-flex align-items-center gap-2 mb-2">
            <i class="bi bi-check-square-fill" style="color:#D4AF37;"></i>
            <span>Akta Notaris: <strong>{{ $document->tax->jenis_akta ?? '—' }}</strong></span>
        </div>
        <div class="d-flex align-items-center gap-2 mb-2">
            <i class="bi bi-check-square-fill" style="color:#D4AF37;"></i>
            <span>Fotokopi KTP / KK yang telah dilegalisasi</span>
        </div>
        <div class="d-flex align-items-center gap-2 mb-2">
            <i class="bi bi-check-square-fill" style="color:#D4AF37;"></i>
            <span>Bukti Pembayaran PPh Final:
                <strong>Rp {{ $document->tax ? number_format($document->tax->total_pajak, 0, ',', '.') : '—' }}</strong>
                (Tarif {{ $document->tax->pph ?? '—' }}%)
            </span>
        </div>
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-check-square-fill" style="color:#D4AF37;"></i>
            <span>Sertifikat tanah dan dokumen pendukung lainnya</span>
        </div>
    </div>

    <p style="font-size:0.88rem;line-height:1.7;text-align:justify;color:#6c757d;">
        Demikian Surat Serah Terima Berkas ini dibuat dengan sebenar-benarnya dan ditandatangani oleh kedua belah pihak sebagai bukti penerimaan yang sah.
    </p>

    <div class="tanda-tangan-baris">
        <div class="ttd-col">
            <p style="font-size:0.85rem;margin:0;">Pihak Penerima,</p>
            <div class="ttd-line"></div>
            <p style="font-family:'Lora',serif;font-weight:700;margin:0.3rem 0 0;font-size:0.95rem;">
                {{ $document->client->nama_lengkap ?? '—' }}
            </p>
            <p style="font-size:0.75rem;color:#6c757d;">Klien</p>
        </div>
        <div class="ttd-col">
            <p style="font-size:0.85rem;margin:0;">Pihak Penyerah,</p>
            <div class="ttd-line"></div>
            <p style="font-family:'Lora',serif;font-weight:700;margin:0.3rem 0 0;font-size:0.95rem;">Marcellino Vincentcio, S.H., M.Kn.</p>
            <p style="font-size:0.75rem;color:#6c757d;">Notaris</p>
        </div>
    </div>
</div>

<div class="text-center my-4 no-print">
    <button onclick="window.print()" class="btn btn-primary" id="btn-print-serah-terima">
        <i class="bi bi-printer-fill me-2"></i>Cetak Surat Serah Terima
    </button>
    <a href="{{ route('documents.index') }}" class="btn btn-outline-secondary ms-2" id="btn-kembali-serah-terima">Kembali</a>
</div>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</body>
</html>
