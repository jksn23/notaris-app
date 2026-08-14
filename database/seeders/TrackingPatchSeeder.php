<?php

namespace Database\Seeders;

use App\Models\Tax;
use App\Models\Tracking;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TrackingPatchSeeder extends Seeder
{
    public function run(): void
    {
        Tax::each(function ($tax) {
            if (! $tax->kode_tracking) {
                do {
                    $kode = 'TRK-' . strtoupper(Str::random(6));
                } while (Tax::where('kode_tracking', $kode)->exists());

                $tax->update(['kode_tracking' => $kode]);
            }

            // Buat tracking awal jika belum ada
            if ($tax->trackings()->count() === 0) {
                Tracking::create([
                    'tax_id'        => $tax->id,
                    'status_proses' => 'Pemberkasan & Verifikasi Dokumen',
                    'keterangan'    => 'Transaksi akta telah terdaftar dalam sistem. Berkas sedang dalam proses verifikasi awal oleh staf administrasi.',
                    'updated_oleh'  => 'Sistem',
                ]);
            }
        });

        $count = Tax::whereNotNull('kode_tracking')->count();
        $this->command->info("Selesai: {$count} transaksi telah diberikan kode tracking.");
    }
}
