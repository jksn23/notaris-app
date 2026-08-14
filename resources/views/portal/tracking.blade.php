<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Lacak status proses dokumen akta Anda di Kantor Notaris Marcellino Vincentcio secara real-time.">
    <title>Portal Pelacakan Dokumen — Notaris Marcellino Vincentcio</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="/css/custom.css">
    <style>
        .portal-hero {
            min-height: 100vh;
            background: linear-gradient(135deg, #1A365D 0%, #244a80 55%, #1e4a7a 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            position: relative;
            overflow: hidden;
        }
        .portal-hero::before {
            content: '';
            position: absolute;
            width: 600px;
            height: 600px;
            border-radius: 50%;
            background: rgba(212,175,55,0.05);
            top: -200px;
            right: -200px;
        }
        .portal-hero::after {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: rgba(255,255,255,0.03);
            bottom: -150px;
            left: -100px;
        }
        .portal-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 25px 70px rgba(0,0,0,0.3);
            padding: 2.5rem;
            width: 100%;
            max-width: 520px;
            position: relative;
            z-index: 1;
        }
        .portal-logo {
            width: 72px;
            height: 54px; /* 4:3 ratio */
            background: #D4AF37;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Lora', serif;
            font-size: 1.75rem;
            font-weight: 700;
            color: #1A365D;
            margin: 0 auto 1.25rem;
        }
        .tracking-input {
            font-size: 1.1rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-align: center;
            text-transform: uppercase;
            padding: 0.85rem 1.2rem;
            border: 2px solid #E9ECEF;
            border-radius: 6px;
            transition: all 0.2s;
        }
        .tracking-input:focus {
            border-color: #1A365D;
            box-shadow: 0 0 0 4px rgba(26,54,93,0.12);
        }
        .btn-track {
            background: #1A365D;
            color: white;
            border: none;
            border-radius: 6px;
            padding: 0.85rem;
            font-size: 1rem;
            font-weight: 600;
            transition: all 0.2s;
        }
        .btn-track:hover {
            background: #122847;
            color: white;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(26,54,93,0.3);
        }
        .step-indicator {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.6rem 0.85rem;
            border-radius: 6px;
            background: rgba(26,54,93,0.04);
            margin-bottom: 0.5rem;
            font-size: 0.82rem;
            color: #6c757d;
        }
        .step-indicator i { color: #D4AF37; }
        .admin-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 1.5rem;
            padding: 0.85rem 2rem;
            background: rgba(255,255,255,0.12);
            border: 2px solid rgba(255,255,255,0.35);
            border-radius: 8px;
            color: #ffffff;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.25s;
            width: 100%;
            max-width: 520px;
            backdrop-filter: blur(4px);
        }
        .admin-btn:hover {
            background: rgba(212,175,55,0.25);
            border-color: #D4AF37;
            color: #D4AF37;
            transform: translateY(-1px);
        }
    </style>
</head>
<body>
<div class="portal-hero">

    <div class="portal-card animate-fade">
        <!-- Logo 4:3 -->
        <div class="portal-logo">N</div>

        <h1 style="font-family:'Lora',serif;font-size:1.3rem;font-weight:700;color:#1A365D;text-align:center;margin-bottom:0.3rem;">
            Portal Pelacakan Dokumen
        </h1>
        <p style="text-align:center;font-size:0.82rem;color:#6c757d;margin-bottom:1.75rem;">
            Kantor Notaris Marcellino Vincentcio, S.H., M.Kn.
        </p>

        {{-- Error --}}
        @if($errors->any())
            <div class="alert alert-danger" style="font-size:0.85rem;border-radius:6px;">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('portal.track') }}" method="POST" id="form-lacak" novalidate>
            @csrf
            <div class="mb-3">
                <label for="kode_tracking" class="form-label text-center w-100" style="font-weight:600;color:#1A365D;font-size:0.9rem;">
                    Masukkan Kode Pelacakan (Resi) Anda
                </label>
                <input
                    type="text"
                    id="kode_tracking"
                    name="kode_tracking"
                    class="form-control tracking-input"
                    placeholder="Contoh: TRK-AB12CD"
                    value="{{ old('kode_tracking') }}"
                    maxlength="20"
                    autocomplete="off"
                    required
                >
                <small class="text-muted d-block text-center mt-1" style="font-size:0.75rem;">
                    Kode ini tercantum pada Kuitansi Pembayaran yang Anda terima dari kantor.
                </small>
            </div>
            <button type="submit" class="btn btn-track w-100" id="btn-lacak-dokumen">
                <i class="bi bi-search me-2"></i>Lacak Status Dokumen
            </button>
        </form>

        <hr style="margin: 1.5rem 0; border-color: #E9ECEF;">

        <p style="font-size:0.78rem;font-weight:600;color:#6c757d;margin-bottom:0.6rem;text-align:center;">
            Apa yang dapat Anda lakukan di portal ini?
        </p>
        <div class="step-indicator"><i class="bi bi-check-circle-fill"></i> Melihat progres terkini dokumen akta Anda</div>
        <div class="step-indicator"><i class="bi bi-upload"></i> Mengunggah kelengkapan berkas (KTP, KK, NPWP, dll.)</div>
        <div class="step-indicator"><i class="bi bi-bell-fill"></i> Memantau setiap tahap proses dari awal hingga selesai</div>

        <p class="text-center mt-3" style="font-size:0.7rem;color:#adb5bd;">
            © {{ date('Y') }} Kantor Notaris Marcellino Vincentcio. Hak cipta dilindungi.
        </p>
    </div>

    {{-- Tombol Admin: jika sudah login → logout dulu, jika belum → langsung ke login --}}
    @auth
        <form action="{{ route('logout') }}" method="POST" id="form-logout-portal" style="width:100%;max-width:520px;margin-top:1.5rem;">
            @csrf
            <button type="submit" class="admin-btn" style="width:100%;cursor:pointer;background:rgba(220,53,69,0.18);border-color:rgba(220,53,69,0.5);" id="btn-masuk-admin">
                <i class="bi bi-box-arrow-right" style="font-size:1.1rem;"></i>
                <span>Masuk Ulang sebagai Staf / Administrator</span>
                <i class="bi bi-arrow-right-short" style="font-size:1.1rem;"></i>
            </button>
        </form>
    @else
        <a href="{{ route('login') }}" class="admin-btn" id="btn-masuk-admin">
            <i class="bi bi-shield-lock-fill" style="font-size:1.1rem;"></i>
            <span>Masuk sebagai Staf / Administrator</span>
            <i class="bi bi-arrow-right-short" style="font-size:1.1rem;"></i>
        </a>
    @endauth
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Auto uppercase input
    document.getElementById('kode_tracking').addEventListener('input', function() {
        this.value = this.value.toUpperCase();
    });
</script>
</body>
</html>
