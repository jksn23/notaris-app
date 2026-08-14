{{-- Partial: Form Fields Klien — Data KTP Lengkap + Informasi Dokumen --}}

{{-- ── SEKSI 0: Peran Klien ────────────────────────────────────────────── --}}
<div class="mb-3">
    <div class="d-flex align-items-center gap-2 mb-3">
        <span style="background:#D4AF37;color:#1A365D;border-radius:4px;padding:0.2rem 0.6rem;font-size:0.72rem;font-weight:700;letter-spacing:0.05em;">PERAN KLIEN</span>
        <small class="text-muted">Posisi klien dalam transaksi akta</small>
    </div>
    <div class="row g-3">
        <div class="col-md-6">
            <label for="peran" class="form-label">Peran dalam Transaksi <span class="text-danger">*</span></label>
            <select name="peran" id="peran" class="form-select @error('peran') is-invalid @enderror" required>
                <option value="">— Pilih Peran —</option>
                <option value="Pembeli" {{ old('peran', optional($client)->peran ?? '') == 'Pembeli' ? 'selected' : '' }}>🛒 Pembeli</option>
                <option value="Penjual" {{ old('peran', optional($client)->peran ?? '') == 'Penjual' ? 'selected' : '' }}>🏷️ Penjual</option>
            </select>
            @error('peran')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>

{{-- ── SEKSI 1: Identitas Diri (sesuai KTP) ─────────────────────────── --}}
<hr style="border-color:var(--color-border);">
<div class="mb-3">
    <div class="d-flex align-items-center gap-2 mb-3">
        <span style="background:var(--color-primary);color:white;border-radius:4px;padding:0.2rem 0.6rem;font-size:0.72rem;font-weight:700;letter-spacing:0.05em;">IDENTITAS DIRI</span>
        <small class="text-muted">Data sesuai Kartu Tanda Penduduk (KTP)</small>
    </div>
    <div class="row g-3">
        <div class="col-md-12">
            <label for="nama_lengkap" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
            <input type="text" name="nama_lengkap" id="nama_lengkap"
                   class="form-control @error('nama_lengkap') is-invalid @enderror"
                   value="{{ old('nama_lengkap', optional($client)->nama_lengkap ?? '') }}"
                   placeholder="Contoh: Budi Santoso Wijaya"
                   required>
            @error('nama_lengkap')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-6">
            <label for="nik" class="form-label">NIK (16 Digit)</label>
            <input type="text" name="nik" id="nik"
                   class="form-control @error('nik') is-invalid @enderror"
                   value="{{ old('nik', optional($client)->nik ?? '') }}"
                   placeholder="3201xxxxxxxxxxxxxxx"
                   maxlength="16"
                   inputmode="numeric">
            @error('nik')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-6">
            <label for="no_kk" class="form-label">No. Kartu Keluarga (KK)</label>
            <input type="text" name="no_kk" id="no_kk"
                   class="form-control"
                   value="{{ old('no_kk', optional($client)->no_kk ?? '') }}"
                   placeholder="16 digit nomor KK"
                   maxlength="16"
                   inputmode="numeric">
        </div>

        <div class="col-md-5">
            <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
            <input type="text" name="tempat_lahir" id="tempat_lahir"
                   class="form-control"
                   value="{{ old('tempat_lahir', optional($client)->tempat_lahir ?? '') }}"
                   placeholder="Contoh: Bogor">
        </div>

        <div class="col-md-4">
            <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" id="tanggal_lahir"
                   class="form-control"
                   value="{{ old('tanggal_lahir', optional($client)->tanggal_lahir ? optional($client)->tanggal_lahir->format('Y-m-d') : '') }}">
        </div>

        <div class="col-md-3">
            <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
            <select name="jenis_kelamin" id="jenis_kelamin" class="form-select">
                <option value="">— Pilih —</option>
                <option value="Laki-laki" {{ old('jenis_kelamin', optional($client)->jenis_kelamin ?? '') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                <option value="Perempuan" {{ old('jenis_kelamin', optional($client)->jenis_kelamin ?? '') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
            </select>
        </div>

        <div class="col-md-12">
            <label for="alamat" class="form-label">Alamat Lengkap</label>
            <textarea name="alamat" id="alamat" class="form-control" rows="2"
                      placeholder="Jl. Raya No. 123, RT 01/RW 02, Kelurahan, Kecamatan, Kota, Provinsi">{{ old('alamat', optional($client)->alamat ?? '') }}</textarea>
        </div>

        <div class="col-md-4">
            <label for="agama" class="form-label">Agama</label>
            <select name="agama" id="agama" class="form-select">
                <option value="">— Pilih —</option>
                @foreach(['Islam','Kristen Protestan','Kristen Katolik','Hindu','Buddha','Konghucu','Lainnya'] as $agama)
                    <option value="{{ $agama }}" {{ old('agama', optional($client)->agama ?? '') == $agama ? 'selected' : '' }}>{{ $agama }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-4">
            <label for="status_perkawinan" class="form-label">Status Perkawinan</label>
            <select name="status_perkawinan" id="status_perkawinan" class="form-select">
                <option value="">— Pilih —</option>
                @foreach(['Belum Kawin','Kawin','Cerai Hidup','Cerai Mati'] as $status)
                    <option value="{{ $status }}" {{ old('status_perkawinan', optional($client)->status_perkawinan ?? '') == $status ? 'selected' : '' }}>{{ $status }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-4">
            <label for="kewarganegaraan" class="form-label">Kewarganegaraan</label>
            <select name="kewarganegaraan" id="kewarganegaraan" class="form-select">
                @foreach(['WNI','WNA'] as $wn)
                    <option value="{{ $wn }}" {{ old('kewarganegaraan', optional($client)->kewarganegaraan ?? 'WNI') == $wn ? 'selected' : '' }}>{{ $wn }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-12">
            <label for="pekerjaan" class="form-label">Pekerjaan</label>
            <input type="text" name="pekerjaan" id="pekerjaan"
                   class="form-control"
                   value="{{ old('pekerjaan', optional($client)->pekerjaan ?? '') }}"
                   placeholder="Contoh: Wiraswasta / PNS / Karyawan Swasta">
        </div>
    </div>
</div>

{{-- ── SEKSI 2: Informasi Dokumen & Perpajakan ──────────────────────── --}}
<hr style="border-color:var(--color-border);">
<div class="mb-1">
    <div class="d-flex align-items-center gap-2 mb-3">
        <span style="background:var(--color-secondary);color:var(--color-primary);border-radius:4px;padding:0.2rem 0.6rem;font-size:0.72rem;font-weight:700;letter-spacing:0.05em;">DOKUMEN &amp; PERPAJAKAN</span>
        <small class="text-muted">Nomor referensi dokumen fisik</small>
    </div>
    <div class="row g-3">
        <div class="col-md-6">
            <label for="npwp" class="form-label">Nomor Pokok Wajib Pajak (NPWP)</label>
            <input type="text" name="npwp" id="npwp"
                   class="form-control"
                   value="{{ old('npwp', optional($client)->npwp ?? '') }}"
                   placeholder="XX.XXX.XXX.X-XXX.XXX">
        </div>

        <div class="col-md-6">
            <label class="form-label d-block">Status Kepemilikan NPWP</label>
            <div class="form-check form-switch mt-2">
                <input class="form-check-input" type="checkbox"
                       role="switch"
                       name="status_npwp"
                       id="status_npwp"
                       value="1"
                       {{ old('status_npwp', optional($client)->status_npwp ?? false) ? 'checked' : '' }}>
                <label class="form-check-label" for="status_npwp">
                    Klien Memiliki NPWP yang Valid
                </label>
            </div>
        </div>

        <div class="col-md-6">
            <label for="sertifikat" class="form-label">Nomor / Jenis Sertifikat Tanah</label>
            <input type="text" name="sertifikat" id="sertifikat"
                   class="form-control"
                   value="{{ old('sertifikat', optional($client)->sertifikat ?? '') }}"
                   placeholder="Contoh: SHM No. 1234/Kelurahan">
        </div>

        <div class="col-md-6">
            <label for="pbb_2026" class="form-label">Referensi PBB Tahun 2026</label>
            <input type="text" name="pbb_2026" id="pbb_2026"
                   class="form-control"
                   value="{{ old('pbb_2026', optional($client)->pbb_2026 ?? '') }}"
                   placeholder="Nomor STP / SPPT PBB 2026">
        </div>
    </div>
</div>
