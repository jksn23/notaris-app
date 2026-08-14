<?php

namespace App\Http\Controllers;

use App\Models\Tax;
use App\Models\Tracking;
use Illuminate\Http\Request;

class TrackingAdminController extends Controller
{
    /**
     * Daftar semua dokumen aktif yang bisa dilacak.
     */
    public function index(Request $request)
    {
        $query = Tax::with(['client', 'latestTracking'])->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_tracking', 'like', "%{$search}%")
                  ->orWhere('jenis_akta', 'like', "%{$search}%")
                  ->orWhereHas('client', fn($cq) => $cq->where('nama_lengkap', 'like', "%{$search}%")
                                                        ->orWhere('nik', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('status_berkas')) {
            $query->where('status_berkas', $request->status_berkas);
        }

        $taxes = $query->paginate(10);

        return view('trackings.index', compact('taxes'));
    }


    /**
     * Detail timeline tracking + form update status untuk satu transaksi.
     */
    public function show(Tax $tax)
    {
        $tax->load(['client', 'trackings']);
        $allStatus  = Tracking::STATUS_LIST;
        $doneStatus = $tax->trackings->pluck('status_proses')->toArray();

        return view('trackings.show', compact('tax', 'allStatus', 'doneStatus'));
    }

    /**
     * Admin menambahkan Update Status Proses baru.
     */
    public function updateStatus(Request $request, Tax $tax)
    {
        $request->validate([
            'status_proses' => 'required|in:' . implode(',', Tracking::STATUS_LIST),
            'keterangan'    => 'nullable|string|max:500',
        ], [
            'status_proses.required' => 'Validasi Gagal: Status Proses wajib dipilih.',
            'status_proses.in'       => 'Validasi Gagal: Status Proses yang dipilih tidak valid.',
        ]);

        // Cegah duplikasi status yang sama
        $alreadyExists = $tax->trackings()
            ->where('status_proses', $request->status_proses)
            ->exists();

        if ($alreadyExists) {
            return back()->withErrors([
                'status_proses' => 'Validasi Gagal: Status "' . $request->status_proses . '" telah pernah dicatat sebelumnya dalam riwayat transaksi ini.',
            ]);
        }

        Tracking::create([
            'tax_id'        => $tax->id,
            'status_proses' => $request->status_proses,
            'keterangan'    => $request->keterangan,
            'updated_oleh'  => auth()->user()->name ?? 'Administrator',
        ]);

        return back()->with('success', 'Status proses berhasil diperbarui. Pemohon dapat memantau perubahan ini secara langsung.');
    }

    /**
     * Hapus satu entri tracking (pembatalan / koreksi).
     */
    public function destroyEntry(Tracking $tracking)
    {
        $taxId = $tracking->tax_id;
        $tracking->delete();

        return redirect()->route('trackings.show', $taxId)
            ->with('success', 'Entri riwayat status berhasil dihapus dari sistem.');
    }
}
