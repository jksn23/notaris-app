<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Tax;
use App\Models\Document;
use App\Models\Tracking;
use App\Services\ForwardChainingTaxService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TaxCalculatorController extends Controller
{
    public function __construct(private ForwardChainingTaxService $taxService) {}

    public function index()
    {
        $clients     = Client::orderBy('nama_lengkap')->get();
        $jenisAktas  = $this->taxService->getJenisAktaList();

        return view('calculator.index', compact('clients', 'jenisAktas'));
    }

    public function calculate(Request $request)
    {
        $request->validate([
            'client_id'       => 'required|exists:clients,id',
            'nilai_transaksi' => 'required|numeric|min:1',
        ]);

        $client = Client::findOrFail($request->client_id);

        $facts = [
            'jenis_akta'      => 'Pengalihan Hak Atas Tanah dan/atau Bangunan', // Default trigger for PPh 2.5%
            'nilai_transaksi' => (float) $request->nilai_transaksi,
            'status_npwp'     => (bool)  $client->status_npwp,
        ];

        $result = $this->taxService->inference($facts);

        if ($result['success']) {
            // ── Generate Kode Tracking Unik ────────────────────────────
            do {
                $kodeTracking = 'TRK-' . strtoupper(Str::random(6));
            } while (Tax::where('kode_tracking', $kodeTracking)->exists());

            // ── Simpan riwayat kalkulasi ───────────────────────────────
            $tax = Tax::create([
                'client_id'         => $client->id,
                'kode_tracking'     => $kodeTracking,
                'jenis_akta'        => $result['jenis_akta'],
                'nilai_transaksi'   => $result['nilai_transaksi'],
                'pph'               => $result['tarif'],
                'total_pajak'       => $result['total_pajak'],
                'keterangan_aturan' => $result['dasar'],
            ]);

            // ── Buat Entri Tracking Pertama Secara Otomatis ────────────
            Tracking::create([
                'tax_id'        => $tax->id,
                'status_proses' => 'Pemberkasan & Verifikasi Dokumen',
                'keterangan'    => 'Transaksi akta telah terdaftar dalam sistem. Berkas sedang dalam proses verifikasi awal oleh staf administrasi.',
                'updated_oleh'  => auth()->user()->name ?? 'Sistem',
            ]);

            // ── Buat entri dokumen kuitansi otomatis ───────────────────
            Document::create([
                'client_id'     => $client->id,
                'tax_id'        => $tax->id,
                'jenis_dokumen' => 'kuitansi',
                'tanggal_cetak' => now()->toDateString(),
            ]);

            $result['kode_tracking'] = $kodeTracking;
        }

        $clients    = Client::orderBy('nama_lengkap')->get();
        $jenisAktas = $this->taxService->getJenisAktaList();

        return view('calculator.index', compact('clients', 'jenisAktas', 'result', 'client', 'request'));
    }
}
