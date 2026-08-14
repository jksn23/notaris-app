<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Masuk ke Sistem Administrasi Notaris Marcellino Vincentcio.">
    <title>Masuk ke Sistem — Notaris Marcellino Vincentcio</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="/css/custom.css">
</head>
<body>
<div class="login-page">
    <div class="login-card">

        <!-- Logo 4:3 -->
        <div class="login-logo-box">N</div>

        <h1>Notaris Marcellino Vincentcio</h1>
        <p class="subtitle">Sistem Informasi Administrasi Notaris</p>

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST" id="form-login" novalidate>
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">Alamat Surel</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email') }}"
                    placeholder="nama@firma.co.id"
                    required
                    autocomplete="email"
                >
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Kata Sandi</label>
                <div class="input-group">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        placeholder="••••••••"
                        required
                        autocomplete="current-password"
                    >
                    <button class="btn btn-outline-secondary" type="button" id="btn-toggle-password" tabindex="-1">
                        <i class="bi bi-eye" id="icon-eye"></i>
                    </button>
                </div>
            </div>

            <div class="mb-4 form-check">
                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                <label class="form-check-label" for="remember" style="font-size:0.85rem;">Ingat Sesi Saya</label>
            </div>

            <button type="submit" class="btn btn-primary w-100" id="btn-masuk">
                <i class="bi bi-shield-lock-fill me-2"></i>Masuk ke Sistem
            </button>

            <div class="text-center mt-3">
                <a href="#" data-bs-toggle="modal" data-bs-target="#modalLupaSandi"
                   style="font-size:0.82rem;color:var(--color-primary);text-decoration:none;">
                    <i class="bi bi-question-circle me-1"></i>Lupa Kata Sandi?
                </a>
            </div>
        </form>

        <p class="text-center mt-3" style="font-size:0.72rem;color:var(--color-text-muted);">
            © {{ date('Y') }} Kantor Notaris Marcellino Vincentcio. Hak cipta dilindungi.
        </p>
    </div>
</div>

<!-- Modal Lupa Sandi -->
<div class="modal fade" id="modalLupaSandi" tabindex="-1" aria-labelledby="labelLupaSandi" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="labelLupaSandi">
            <i class="bi bi-key-fill me-2"></i>Reset Kata Sandi
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        @if(session('reset_success'))
            <div class="alert alert-success"><i class="bi bi-check-circle-fill me-2"></i>{{ session('reset_success') }}</div>
        @elseif(session('reset_error'))
            <div class="alert alert-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('reset_error') }}</div>
        @else
            <p style="font-size:0.88rem;color:#6c757d;">
                Masukkan alamat surel yang terdaftar. Administrator sistem akan mengirimkan kata sandi baru ke surel Anda.
            </p>
            <form action="{{ route('password.request') }}" method="POST" id="form-lupa-sandi">
                @csrf
                <div class="mb-3">
                    <label for="email_reset" class="form-label">Alamat Surel</label>
                    <input type="email" id="email_reset" name="email" class="form-control"
                           placeholder="nama@firma.co.id" required>
                </div>
                <button type="submit" class="btn btn-primary w-100" id="btn-kirim-reset">
                    <i class="bi bi-send-fill me-2"></i>Kirim Permintaan Reset
                </button>
            </form>
        @endif
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('btn-toggle-password').addEventListener('click', function () {
        const pwInput = document.getElementById('password');
        const icon    = document.getElementById('icon-eye');
        if (pwInput.type === 'password') {
            pwInput.type  = 'text';
            icon.className = 'bi bi-eye-slash';
        } else {
            pwInput.type  = 'password';
            icon.className = 'bi bi-eye';
        }
    });
</script>
</body>
</html>
