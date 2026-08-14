<?php

namespace App\Http\Controllers;

use App\Models\Tax;
use App\Models\Client;
use App\Models\Tracking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class PortalPublikController extends Controller
{
    /**
     * Halaman landing portal tracking publik.
     */
    public function index()
    {
        return view('portal.tracking');
    }

    /**
     * Proses pencarian berdasarkan kode tracking (POST → Redirect ke GET).
     */
    public function track(Request $request)
    {
        $request->validate([
            'kode_tracking' => 'required|string|max:20',
        ], [
            'kode_tracking.required' => 'Validasi Gagal: Kode Pelacakan wajib diisi.',
        ]);

        $kode = strtoupper(trim($request->kode_tracking));

        // Cek apakah kode ada sebelum redirect, agar error tampil di halaman landing
        $exists = Tax::where('kode_tracking', $kode)->exists();
        if (! $exists) {
            return back()->withErrors([
                'kode_tracking' => 'Validasi Gagal: Kode Pelacakan "' . $kode . '" tidak ditemukan dalam sistem. Silakan periksa kembali kode yang Anda terima.',
            ])->withInput();
        }

        // PRG Pattern: redirect ke URL GET yang stabil
        return redirect()->route('portal.track.result', ['kode_tracking' => $kode]);
    }

    /**
     * Menampilkan halaman hasil pelacakan via GET — aman di-reload & aman setelah upload.
     */
    public function showResult($kode_tracking)
    {
        $kode = strtoupper(trim($kode_tracking));

        $tax = Tax::with(['client', 'trackings'])
            ->where('kode_tracking', $kode)
            ->first();

        if (! $tax) {
            return redirect()->route('portal.tracking')->withErrors([
                'kode_tracking' => 'Validasi Gagal: Kode Pelacakan "' . $kode . '" tidak ditemukan dalam sistem.',
            ]);
        }

        $allStatus  = Tracking::STATUS_LIST;
        $doneStatus = $tax->trackings->pluck('status_proses')->toArray();

        return view('portal.hasil', compact('tax', 'allStatus', 'doneStatus', 'kode'));
    }

    /**
     * Meng-handle unggahan berkas dari pemohon melalui portal publik.
     * Selalu redirect kembali ke GET route hasil, tidak pernah ke halaman lacak.
     */
    public function uploadBerkas(Request $request)
    {
        $kode = strtoupper(trim($request->kode_tracking ?? ''));

        // Validasi manual agar redirect error tetap ke halaman hasil, bukan ke halaman lacak
        $validator = Validator::make($request->all(), [
            'kode_tracking' => 'required|string|exists:taxes,kode_tracking',
            'jenis_berkas'  => 'required|in:ktp,kk,npwp,sertifikat,pbb_2026',
            'berkas'        => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ], [
            'berkas.required' => 'Validasi Gagal: Berkas wajib dipilih sebelum diunggah.',
            'berkas.mimes'    => 'Validasi Gagal: Format berkas tidak didukung. Gunakan PDF, JPG, atau PNG.',
            'berkas.max'      => 'Validasi Gagal: Ukuran berkas melebihi batas maksimal 2 MB.',
            'jenis_berkas.in' => 'Validasi Gagal: Jenis berkas tidak dikenali oleh sistem.',
        ]);

        if ($validator->fails()) {
            // Redirect ke halaman hasil (bukan halaman lacak) dengan pesan error
            return redirect()->route('portal.track.result', ['kode_tracking' => $kode])
                             ->withErrors($validator)
                             ->with('upload_error_key', $request->jenis_berkas);
        }

        $tax    = Tax::where('kode_tracking', $kode)->firstOrFail();
        $client = $tax->client;

        $jenis     = $request->jenis_berkas;
        $field     = 'file_' . $jenis;
        $directory = 'berkas_klien/' . $client->id;

        // Hapus file lama jika ada
        if ($client->$field) {
            Storage::disk('public')->delete($client->$field);
        }

        // Simpan file baru dengan nama deskriptif
        $path = $request->file('berkas')->storeAs(
            $directory,
            $jenis . '_' . now()->format('Ymd_His') . '.' . $request->file('berkas')->extension(),
            'public'
        );

        $client->update([$field => $path]);

        // Redirect kembali ke halaman hasil dengan pesan sukses, BUKAN ke halaman lacak
        return redirect()
            ->route('portal.track.result', ['kode_tracking' => $kode])
            ->with('upload_success', 'Berkas ' . strtoupper($jenis) . ' berhasil diunggah. Data Anda telah tercatat dalam sistem.')
            ->with('upload_success_key', $jenis);
    }
}
