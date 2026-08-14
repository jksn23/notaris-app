<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Tax;
use App\Models\Client;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    public function index(Request $request)
    {
        $query = Document::with(['client', 'tax'])->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('client', fn($q) => $q->where('nama_lengkap', 'like', "%{$search}%"));
        }

        $documents = $query->paginate(10);

        return view('documents.index', compact('documents'));
    }

    public function createSerahTerima(Request $request)
    {
        $request->validate([
            'tax_id' => 'required|exists:taxes,id',
        ]);

        $tax = Tax::findOrFail($request->tax_id);

        // Cari semua dokumen yang sudah ada untuk tax ini
        $documents = Document::where('tax_id', $tax->id)->get();

        if ($documents->isNotEmpty()) {
            $mainDoc = $documents->first();
            $mainDoc->update([
                'jenis_dokumen' => 'serah_terima',
                'tanggal_cetak' => now()->toDateString(),
            ]);

            // Hapus duplikat tambahan jika sebelumnya ada lebih dari 1 dokumen untuk tax ini
            if ($documents->count() > 1) {
                Document::where('tax_id', $tax->id)
                    ->where('id', '!=', $mainDoc->id)
                    ->delete();
            }
        } else {
            Document::create([
                'client_id'     => $tax->client_id,
                'tax_id'        => $tax->id,
                'jenis_dokumen' => 'serah_terima',
                'tanggal_cetak' => now()->toDateString(),
            ]);
        }

        return redirect()->route('documents.index')
            ->with('success', 'Dokumen Surat Serah Terima berhasil diterbitkan.');
    }

    public function printKuitansi(Document $document)
    {
        $document->load(['client', 'tax']);
        return view('documents.print-kuitansi', compact('document'));
    }

    public function printSerahTerima(Document $document)
    {
        $document->load(['client', 'tax']);
        return view('documents.print-serah-terima', compact('document'));
    }

    public function destroy(Document $document)
    {
        $jenis = $document->jenis_dokumen === 'kuitansi' ? 'Kuitansi' : 'Surat Serah Terima';
        $document->delete();

        return redirect()->route('documents.index')
            ->with('success', "{$jenis} berhasil dihapus dari sistem.");
    }
}
