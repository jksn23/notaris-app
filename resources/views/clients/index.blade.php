@extends('layouts.app')

@section('title', 'Data Master Klien')
@section('page-title', 'Data Master Klien')

@section('content')

<div class="page-header">
    <div>
        <h2><i class="bi bi-people-fill me-2"></i>Data Master Klien</h2>
        <p class="page-subtitle">Pengelolaan basis data pengguna jasa Kantor Notaris.</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal-tambah-klien" id="btn-tambah-klien">
        <i class="bi bi-person-plus-fill me-2"></i>Tambah Klien Baru
    </button>
</div>

{{-- ── Filter Pencarian ──────────────────────────────────── --}}
<div class="card mb-4">
    <div class="card-body py-2 px-3">
        <form method="GET" action="{{ route('clients.index') }}" class="d-flex gap-2 align-items-center" id="form-cari-klien">
            <i class="bi bi-search text-muted"></i>
            <input type="text" name="search" class="form-control form-control-sm border-0"
                   placeholder="Cari berdasarkan nama, NIK, No. KK, atau nomor NPWP..."
                   value="{{ request('search') }}"
                   id="input-cari-klien"
                   style="box-shadow:none;">
            @if(request('search'))
                <a href="{{ route('clients.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-x"></i>
                </a>
            @endif
        </form>
    </div>
</div>

{{-- ── Tabel Klien ───────────────────────────────────────── --}}
<div class="card">
    <div class="card-header">
        <i class="bi bi-table me-2"></i>Daftar Klien Terdaftar
        <span class="text-muted ms-2" style="font-size:0.8rem;">({{ $clients->total() }} data)</span>
    </div>
    <div class="card-body p-0">
        @if($clients->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-person-x display-5 d-block mb-2"></i>
                Tidak ada data klien yang ditemukan.
            </div>
        @else
            <div class="table-responsive">
                <table class="table mb-0" id="tabel-klien">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Lengkap</th>
                            <th>NIK</th>
                            <th>Tempat / Tgl. Lahir</th>
                            <th>No. KK</th>
                            <th>No. NPWP</th>
                            <th>Pekerjaan</th>
                            <th>Peran</th>
                            <th>Status NPWP</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($clients as $client)
                        <tr id="row-client-{{ $client->id }}">
                            <td class="text-muted">#{{ $client->id }}</td>
                            <td>
                                <strong>{{ $client->nama_lengkap }}</strong>
                                @if($client->jenis_kelamin)
                                    <br><small class="text-muted">{{ $client->jenis_kelamin }}</small>
                                @endif
                            </td>
                            <td><code>{{ $client->nik ?? '—' }}</code></td>
                            <td>
                                @if($client->tempat_lahir || $client->tanggal_lahir)
                                    {{ $client->tempat_lahir ?? '—' }},
                                    {{ $client->tanggal_lahir ? $client->tanggal_lahir->format('d/m/Y') : '—' }}
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td><code>{{ $client->no_kk ?? '—' }}</code></td>
                            <td>{{ $client->npwp ?? '—' }}</td>
                            <td>{{ $client->pekerjaan ?? '—' }}</td>
                            <td>
                                @if($client->peran === 'Pembeli')
                                    <span style="background:rgba(13,110,253,0.12);color:#0a58ca;border-radius:20px;padding:0.25rem 0.7rem;font-size:0.75rem;font-weight:600;white-space:nowrap;">
                                        🛒 Pembeli
                                    </span>
                                @elseif($client->peran === 'Penjual')
                                    <span style="background:rgba(212,175,55,0.18);color:#92710a;border-radius:20px;padding:0.25rem 0.7rem;font-size:0.75rem;font-weight:600;white-space:nowrap;">
                                        🏷️ Penjual
                                    </span>
                                @else
                                    <span class="text-muted" style="font-size:0.8rem;">—</span>
                                @endif
                            </td>
                            <td>
                                @if($client->status_npwp)
                                    <span class="badge-npwp-on"><i class="bi bi-check-circle-fill me-1"></i>Memiliki NPWP</span>
                                @else
                                    <span class="badge-npwp-off"><i class="bi bi-x-circle-fill me-1"></i>Tidak Memiliki NPWP</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-primary me-1"
                                        id="btn-edit-client-{{ $client->id }}"
                                        onclick="bukaModalEdit({{ $client->toJson() }})">
                                    <i class="bi bi-pencil-fill"></i>
                                </button>
                                <form action="{{ route('clients.destroy', $client) }}" method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Konfirmasi: Apakah Anda yakin ingin menghapus data klien {{ addslashes($client->nama_lengkap) }} secara permanen?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                            id="btn-hapus-client-{{ $client->id }}">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
    @if($clients->hasPages())
        <div class="card-body border-top pt-3">
            {{ $clients->withQueryString()->links() }}
        </div>
    @endif
</div>

{{-- ════ Modal Tambah Klien ══════════════════════════════════ --}}
<div class="modal fade" id="modal-tambah-klien" tabindex="-1" aria-labelledby="label-modal-tambah" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="label-modal-tambah">
                    <i class="bi bi-person-plus-fill me-2"></i>Formulir Pendaftaran Klien Baru
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form action="{{ route('clients.store') }}" method="POST" id="form-tambah-klien" novalidate>
                @csrf
                <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                    @include('clients._form', ['client' => null])
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btn-simpan-klien">
                        <i class="bi bi-save-fill me-2"></i>Simpan Data Klien
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ════ Modal Edit Klien ════════════════════════════════════ --}}
<div class="modal fade" id="modal-edit-klien" tabindex="-1" aria-labelledby="label-modal-edit" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="label-modal-edit">
                    <i class="bi bi-pencil-fill me-2"></i>Formulir Perubahan Data Klien
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form id="form-edit-klien" method="POST" novalidate>
                @csrf
                @method('PUT')
                <div class="modal-body" id="isi-modal-edit" style="max-height: 70vh; overflow-y: auto;">
                    @include('clients._form', ['client' => null])
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btn-simpan-edit-klien">
                        <i class="bi bi-save-fill me-2"></i>Perbarui Data Klien
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function bukaModalEdit(client) {
    const form = document.getElementById('form-edit-klien');
    form.action = `/klien/${client.id}`;

    // ── Identitas Diri ──
    const setVal = (name, val) => {
        const el = form.querySelector(`[name="${name}"]`);
        if (!el) return;
        if (el.tagName === 'SELECT') el.value = val || '';
        else if (el.tagName === 'TEXTAREA') el.value = val || '';
        else el.value = val || '';
    };
    const setCheck = (name, val) => {
        const el = form.querySelector(`[name="${name}"]`);
        if (el) el.checked = !!val;
    };

    setVal('nama_lengkap', client.nama_lengkap);
    setVal('peran', client.peran);
    setVal('nik', client.nik);
    setVal('no_kk', client.no_kk);
    setVal('tempat_lahir', client.tempat_lahir);
    setVal('tanggal_lahir', client.tanggal_lahir);
    setVal('jenis_kelamin', client.jenis_kelamin);
    setVal('alamat', client.alamat);
    setVal('agama', client.agama);
    setVal('status_perkawinan', client.status_perkawinan);
    setVal('kewarganegaraan', client.kewarganegaraan || 'WNI');
    setVal('pekerjaan', client.pekerjaan);
    setVal('npwp', client.npwp);
    setVal('sertifikat', client.sertifikat);
    setVal('pbb_2026', client.pbb_2026);
    setCheck('status_npwp', client.status_npwp);

    new bootstrap.Modal(document.getElementById('modal-edit-klien')).show();
}

document.getElementById('input-cari-klien').addEventListener('keydown', function(e) {
    if (e.key === 'Enter') {
        document.getElementById('form-cari-klien').submit();
    }
});
</script>
@endpush
