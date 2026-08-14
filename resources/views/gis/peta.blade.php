@extends('layouts.app')

@section('title', 'Peta Wilayah GIS Klien')
@section('page-title', 'Peta Wilayah GIS')

@push('styles')
{{-- Leaflet.js CSS --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.min.css" />
<style>
    #peta-gis {
        height: calc(100vh - 280px);
        min-height: 400px;
        border-radius: var(--radius);
        z-index: 1;
        width: 100%;
    }
    @media (max-width: 768px) {
        #peta-gis {
            height: 60vh;
            min-height: 300px;
        }
        .search-overlay {
            left: 10px;
            right: 10px;
            width: auto;
            top: 10px;
        }
    }
    .legend-box {
        background: white;
        padding: 0.75rem 1rem;
        border-radius: var(--radius);
        box-shadow: 0 2px 12px rgba(0,0,0,0.12);
        font-size: 0.78rem;
    }
    .legend-dot {
        width: 12px; height: 12px;
        border-radius: 50%;
        display: inline-block;
        margin-right: 6px;
    }
    .search-overlay {
        position: absolute;
        top: 14px;
        left: 60px;
        z-index: 1000;
        width: 320px;
    }
    .stat-badge {
        background: var(--color-primary);
        color: white;
        border-radius: var(--radius);
        padding: 0.6rem 1.2rem;
        font-size: 0.82rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .stat-badge .num {
        font-family: var(--font-heading);
        font-size: 1.4rem;
        font-weight: 700;
        color: var(--color-secondary);
        line-height: 1;
    }
    .leaflet-popup-content-wrapper {
        border-radius: 8px !important;
        box-shadow: 0 4px 20px rgba(26,54,93,0.2) !important;
    }
    .popup-header {
        background: var(--color-primary);
        color: white;
        padding: 0.6rem 0.8rem;
        border-radius: 6px 6px 0 0;
        margin: -12px -12px 10px -12px;
        font-weight: 700;
        font-size: 0.85rem;
    }
    .popup-row { font-size: 0.8rem; margin-bottom: 5px; }
    .popup-row strong { color: var(--color-primary); min-width: 100px; display: inline-block; }
    .popup-badge { display:inline-block; padding:0.15rem 0.5rem; border-radius:20px; font-size:0.7rem; font-weight:700; }
</style>
@endpush

@section('content')

<div class="page-header">
    <div>
        <h2><i class="bi bi-map-fill me-2"></i>Peta Wilayah GIS — Lokasi Berkas Tanah</h2>
        <p class="page-subtitle">Visualisasi sebaran lokasi tanah klien secara geografis menggunakan OpenStreetMap.</p>
    </div>
    <a href="{{ route('trackings.index') }}" class="btn btn-outline-secondary" id="btn-ke-tracking">
        <i class="bi bi-diagram-3-fill me-2"></i>Kelola Tracking
    </a>
</div>

{{-- ── Stat Cards ──────────────────────────────────────────── --}}
<div class="row g-3 mb-4">
    <div class="col-auto">
        <div class="stat-badge">
            <i class="bi bi-geo-alt-fill" style="font-size:1.4rem;"></i>
            <div>
                <div class="num">{{ $berKoordinat }}</div>
                <div style="font-size:0.68rem;opacity:0.8;">Terpetakan di GIS</div>
            </div>
        </div>
    </div>
    <div class="col-auto">
        <div class="stat-badge" style="background:rgba(26,54,93,0.08);color:var(--color-primary);">
            <i class="bi bi-question-circle-fill" style="font-size:1.4rem;color:#adb5bd;"></i>
            <div>
                <div class="num" style="color:var(--color-primary);">{{ $belumDipetakan }}</div>
                <div style="font-size:0.68rem;opacity:0.7;">Belum Ada Koordinat</div>
            </div>
        </div>
    </div>
    <div class="col-auto">
        <div class="stat-badge" style="background:rgba(212,175,55,0.12);color:var(--color-primary);">
            <i class="bi bi-folder2-open" style="font-size:1.4rem;color:var(--color-secondary);"></i>
            <div>
                <div class="num" style="color:var(--color-primary);">{{ $totalTanah }}</div>
                <div style="font-size:0.68rem;opacity:0.7;">Total Berkas Tanah</div>
            </div>
        </div>
    </div>

    <div class="col ms-auto d-flex align-items-center gap-2">
        {{-- Filter Status --}}
        <select id="filter-status" class="form-select form-select-sm" style="max-width:200px;">
            <option value="">Semua Status</option>
            <option value="menunggu_pembayaran">Menunggu Pembayaran</option>
            <option value="verifikasi_berkas">Verifikasi Berkas</option>
            <option value="hitung_pajak">Hitung Pajak</option>
            <option value="proses_akta">Proses Akta</option>
            <option value="selesai">Selesai</option>
        </select>
        <button class="btn btn-sm btn-outline-primary" id="btn-reset-peta">
            <i class="bi bi-arrows-fullscreen me-1"></i>Reset Tampilan
        </button>
    </div>
</div>

{{-- ── Peta Container ──────────────────────────────────────── --}}
<div class="card" style="overflow:visible; position:relative;">
    {{-- Kolom Pencarian Overlay di atas Peta --}}
    <div class="search-overlay">
        <div class="input-group shadow-sm">
            <span class="input-group-text" style="background:white;border-right:none;">
                <i class="bi bi-search text-muted"></i>
            </span>
            <input type="text" id="input-spatial-search" class="form-control"
                   placeholder="Cari Desa/Kecamatan/Kota..."
                   style="border-left:none;">
            <button class="btn btn-primary" id="btn-spatial-search">Cari</button>
        </div>
        <div id="hasil-pencarian" class="mt-1" style="display:none;">
            <div class="card shadow-sm">
                <div class="list-group list-group-flush" id="list-hasil" style="max-height:200px;overflow-y:auto;font-size:0.82rem;"></div>
            </div>
        </div>
    </div>

    <div id="peta-gis"></div>

    {{-- Legend --}}
    <div style="position:absolute;bottom:30px;right:14px;z-index:1000;">
        <div class="legend-box">
            <div style="font-size:0.7rem;font-weight:700;color:var(--color-primary);margin-bottom:6px;letter-spacing:0.04em;">KETERANGAN</div>
            <div><span class="legend-dot" style="background:#e74c3c;"></span>Menunggu / Verifikasi</div>
            <div class="mt-1"><span class="legend-dot" style="background:#f39c12;"></span>Hitung Pajak / Proses Akta</div>
            <div class="mt-1"><span class="legend-dot" style="background:#27ae60;"></span>Selesai</div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
{{-- Leaflet.js Script --}}
<script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.min.js"></script>
<script>
// ── Koordinat default: Minahasa Utara, Sulawesi Utara
const DEFAULT_LAT = 1.527;
const DEFAULT_LNG = 124.956;
const DEFAULT_ZOOM = 12;
const peta = L.map('peta-gis').setView([DEFAULT_LAT, DEFAULT_LNG], DEFAULT_ZOOM);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> Contributors'
}).addTo(peta);

// ── Buat Custom Icon per Warna ────────────────────────────────────────
function buatIcon(warna) {
    const hexPalette = { red: '#e74c3c', orange: '#f39c12', green: '#27ae60', grey: '#95a5a6' };
    const hex = hexPalette[warna] || '#95a5a6';
    const svg = `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 36" width="24" height="36">
        <path d="M12 0C5.373 0 0 5.373 0 12c0 9 12 24 12 24s12-15 12-24C24 5.373 18.627 0 12 0z"
              fill="${hex}" stroke="rgba(0,0,0,0.3)" stroke-width="1"/>
        <circle cx="12" cy="12" r="5" fill="white" opacity="0.9"/>
    </svg>`;
    return L.divIcon({
        html: svg,
        className: '',
        iconSize: [24, 36],
        iconAnchor: [12, 36],
        popupAnchor: [0, -36],
    });
}

// ── Fetch Data GIS & Render Markers ──────────────────────────────────
let semuaMarker = L.layerGroup().addTo(peta);
let semuaData   = [];

function renderMarkers(data) {
    semuaMarker.clearLayers();
    if (data.length === 0) {
        peta.setView([DEFAULT_LAT, DEFAULT_LNG], DEFAULT_ZOOM);
        return;
    }

    const bounds = [];
    data.forEach(f => {
        const p   = f.properties;
        const lat = f.geometry.coordinates[1];
        const lng = f.geometry.coordinates[0];

        const badgeColors = {
            menunggu_pembayaran: '#e74c3c',
            verifikasi_berkas  : '#e74c3c',
            hitung_pajak       : '#f39c12',
            proses_akta        : '#f39c12',
            selesai            : '#27ae60',
        };
        const badgeColor = badgeColors[p.status_berkas] || '#95a5a6';

        const popupHtml = `
            <div style="min-width:240px;">
                <div class="popup-header">
                    <i class="bi bi-geo-alt-fill me-1"></i>${p.kode_tracking}
                </div>
                <div class="popup-row"><strong>Klien:</strong> ${p.nama_klien}</div>
                <div class="popup-row"><strong>Jenis Akta:</strong> ${p.jenis_akta}</div>
                <div class="popup-row"><strong>Luas Tanah:</strong> ${p.luas_tanah}</div>
                <div class="popup-row"><strong>Nilai Transaksi:</strong> ${p.nilai_transaksi}</div>
                <div class="popup-row"><strong>Total Pajak:</strong> ${p.total_pajak}</div>
                <div class="popup-row"><strong>Lokasi:</strong> ${p.alamat_lokasi_tanah}</div>
                <div class="popup-row">
                    <strong>Status:</strong>
                    <span class="popup-badge" style="background:${badgeColor};color:white;">${p.label_status}</span>
                </div>
                <a href="${p.url_detail}" class="btn btn-sm btn-primary w-100 mt-2" style="font-size:0.75rem;">
                    <i class="bi bi-eye me-1"></i>Lihat Detail & Tracking
                </a>
            </div>`;

        const marker = L.marker([lat, lng], { icon: buatIcon(p.warna) })
            .bindPopup(popupHtml, { maxWidth: 280 })
            .addTo(semuaMarker);

        marker._statusBerkas     = p.status_berkas;
        marker._alamatLokasiTanah = (p.alamat_lokasi_tanah || '').toLowerCase();
        bounds.push([lat, lng]);
    });

    if (bounds.length > 0) {
        peta.fitBounds(bounds, { padding: [50, 50], maxZoom: 14 });
    }
}

// ── Fetch Data GIS & Render Markers (pakai URL relatif agar aman di HTTPS/ngrok)
fetch('/gis/data')
    .then(r => {
        if (!r.ok) throw new Error('HTTP ' + r.status);
        return r.json();
    })
    .then(geojson => {
        semuaData = geojson.features || [];
        renderMarkers(semuaData);
    })
    .catch(err => {
        console.warn('GIS: Gagal memuat data marker:', err);
    });

// ── Filter Status Berkas ──────────────────────────────────────────────
document.getElementById('filter-status').addEventListener('change', function () {
    const val = this.value;
    const filtered = val ? semuaData.filter(f => f.properties.status_berkas === val) : semuaData;
    renderMarkers(filtered);
});

// ── Reset Tampilan Peta ───────────────────────────────────────────────
document.getElementById('btn-reset-peta').addEventListener('click', function () {
    document.getElementById('filter-status').value = '';
    renderMarkers(semuaData);
    // Jika tidak ada marker, kembali ke view default Minahasa Utara
    if (semuaData.length === 0) {
        peta.setView([DEFAULT_LAT, DEFAULT_LNG], DEFAULT_ZOOM);
    }
});

// ── Spatial Search — Cari berdasarkan alamat_lokasi_tanah ────────────
function jalankanPencarian() {
    const query  = document.getElementById('input-spatial-search').value.toLowerCase().trim();
    const listEl = document.getElementById('list-hasil');
    const boxEl  = document.getElementById('hasil-pencarian');

    listEl.innerHTML = '';
    if (!query) { boxEl.style.display = 'none'; return; }

    const cocok = semuaData.filter(f =>
        (f.properties.alamat_lokasi_tanah || '').toLowerCase().includes(query) ||
        (f.properties.nama_klien || '').toLowerCase().includes(query) ||
        (f.properties.kode_tracking || '').toLowerCase().includes(query)
    );

    if (cocok.length === 0) {
        listEl.innerHTML = `<div class="list-group-item text-muted py-2">Tidak ada lokasi yang cocok.</div>`;
    } else {
        cocok.forEach(f => {
            const p  = f.properties;
            const el = document.createElement('button');
            el.className = 'list-group-item list-group-item-action py-2';
            el.innerHTML = `<strong>${p.kode_tracking}</strong> — ${p.nama_klien}<br><small class="text-muted">${p.alamat_lokasi_tanah}</small>`;
            el.addEventListener('click', () => {
                const lat = f.geometry.coordinates[1];
                const lng = f.geometry.coordinates[0];
                peta.flyTo([lat, lng], 15, { duration: 1.5 });
                // Buka popup bila marker ditemukan
                semuaMarker.getLayers().forEach(m => {
                    if (m._latlng && Math.abs(m._latlng.lat - lat) < 0.0001) {
                        m.openPopup();
                    }
                });
                boxEl.style.display = 'none';
            });
            listEl.appendChild(el);
        });
    }
    boxEl.style.display = 'block';
}

document.getElementById('btn-spatial-search').addEventListener('click', jalankanPencarian);
document.getElementById('input-spatial-search').addEventListener('keydown', e => {
    if (e.key === 'Enter') jalankanPencarian();
});
document.getElementById('input-spatial-search').addEventListener('input', e => {
    if (e.target.value.length >= 2) jalankanPencarian();
    else document.getElementById('hasil-pencarian').style.display = 'none';
});
// Tutup dropdown pencarian saat klik di luar
document.addEventListener('click', e => {
    if (!e.target.closest('.search-overlay')) {
        document.getElementById('hasil-pencarian').style.display = 'none';
    }
});
</script>
@endpush
