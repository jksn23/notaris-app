<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Tax;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalKlien = Client::count();

        $totalAktaBulanIni = Tax::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->count();

        $totalPajakDikelola = Tax::sum('total_pajak');

        $totalSelesai = Tax::where('status_berkas', 'selesai')->count();

        // Ringkasan jumlah per status_berkas untuk strip pills di dashboard
        $statusSummary = Tax::selectRaw('status_berkas, count(*) as total')
            ->groupBy('status_berkas')
            ->pluck('total', 'status_berkas')
            ->toArray();

        // Pastikan semua status ada (dengan nilai 0 jika belum ada data)
        foreach (array_keys(Tax::STATUS_BERKAS) as $key) {
            $statusSummary[$key] = $statusSummary[$key] ?? 0;
        }
        // Urutkan sesuai urutan STATUS_BERKAS
        $statusSummary = array_intersect_key(
            array_merge(array_fill_keys(array_keys(Tax::STATUS_BERKAS), 0), $statusSummary),
            Tax::STATUS_BERKAS
        );

        $transaksiTerbaru = Tax::with('client')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'totalKlien',
            'totalAktaBulanIni',
            'totalPajakDikelola',
            'totalSelesai',
            'statusSummary',
            'transaksiTerbaru'
        ));
    }
}
