<?php

namespace App\Http\Controllers;

use App\Models\Tax;
use Illuminate\Http\Request;

class GisController extends Controller
{
    /**
     * Halaman utama peta GIS — menampilkan semua lokasi tanah bertanda koordinat.
     */
    public function index()
    {
        // Statistik untuk info panel
        $totalTanah   = Tax::tanah()->count();
        $berKoordinat = Tax::tanah()->berKoordinat()->count();
        $belumDipetakan = $totalTanah - $berKoordinat;

        return view('gis.peta', compact('totalTanah', 'berKoordinat', 'belumDipetakan'));
    }

    /**
     * API: Kembalikan data GeoJSON seluruh lokasi tanah yang sudah berkoordinat.
     * Digunakan oleh Leaflet.js secara asinkron.
     */
    public function getData()
    {
        $taxes = Tax::tanah()
            ->berKoordinat()
            ->with('client')
            ->get();

        $features = $taxes->map(function ($tax) {
            return [
                'type' => 'Feature',
                'geometry' => [
                    'type'        => 'Point',
                    'coordinates' => [(float) $tax->longitude, (float) $tax->latitude],
                ],
                'properties' => [
                    'id'                  => $tax->id,
                    'kode_tracking'       => $tax->kode_tracking,
                    'nama_klien'          => $tax->client->nama_lengkap ?? '—',
                    'jenis_akta'          => $tax->jenis_akta,
                    'luas_tanah'          => $tax->luas_tanah ? number_format($tax->luas_tanah, 0, ',', '.') . ' m²' : '—',
                    'nilai_transaksi'     => 'Rp ' . number_format($tax->nilai_transaksi, 0, ',', '.'),
                    'total_pajak'         => 'Rp ' . number_format($tax->total_pajak, 0, ',', '.'),
                    'status_berkas'       => $tax->status_berkas,
                    'label_status'        => $tax->label_status_berkas,
                    'warna'               => $tax->gis_color,
                    'alamat_lokasi_tanah' => $tax->alamat_lokasi_tanah ?? '—',
                    'url_detail'          => '/tracking/' . $tax->id,
                ],
            ];
        });

        return response()->json([
            'type'     => 'FeatureCollection',
            'features' => $features,
        ]);
    }

    /**
     * Simpan koordinat dari Map Picker di halaman detail tracking.
     */
    public function updateCoordinates(Request $request, Tax $tax)
    {
        $request->validate([
            'latitude'            => 'required|numeric|between:-90,90',
            'longitude'           => 'required|numeric|between:-180,180',
            'alamat_lokasi_tanah' => 'nullable|string|max:500',
            'luas_tanah'          => 'nullable|numeric|min:0',
        ]);

        $tax->update([
            'latitude'            => $request->latitude,
            'longitude'           => $request->longitude,
            'alamat_lokasi_tanah' => $request->alamat_lokasi_tanah,
            'luas_tanah'          => $request->luas_tanah,
        ]);

        return redirect()->route('trackings.show', $tax->id)
            ->with('success', 'Koordinat lokasi tanah berhasil disimpan ke dalam sistem GIS.');
    }

    /**
     * Update status berkas dari halaman detail tracking.
     */
    public function updateStatusBerkas(Request $request, Tax $tax)
    {
        $request->validate([
            'status_berkas' => 'required|in:' . implode(',', array_keys(Tax::STATUS_BERKAS)),
        ]);

        $tax->update(['status_berkas' => $request->status_berkas]);

        return redirect()->route('trackings.show', $tax->id)
            ->with('success', 'Status berkas diperbarui: ' . Tax::STATUS_BERKAS[$request->status_berkas]);
    }
}
