<?php

use App\Models\Tax;
use App\Models\Tracking;
use Illuminate\Support\Str;

Tax::each(function ($tax) {
    if (! $tax->kode_tracking) {
        do {
            $kode = 'TRK-' . strtoupper(Str::random(6));
        } while (Tax::where('kode_tracking', $kode)->exists());

        $tax->update(['kode_tracking' => $kode]);

        Tracking::create([
            'tax_id'        => $tax->id,
            'status_proses' => 'Pemberkasan & Verifikasi Dokumen',
            'keterangan'    => 'Transaksi akta terdaftar dalam sistem. Berkas sedang dalam proses verifikasi awal oleh staf administrasi.',
            'updated_oleh'  => 'Sistem',
        ]);
    }
});

echo "Selesai: " . Tax::whereNotNull('kode_tracking')->count() . " transaksi telah diberi kode tracking.\n";
