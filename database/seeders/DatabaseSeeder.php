<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Tax;
use App\Models\Document;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Admin User ────────────────────────────────────────────────
        User::updateOrCreate(
            ['email' => 'admin@notarismarcellino.id'],
            [
                'name'     => 'Administrator',
                'email'    => 'admin@notarismarcellino.id',
                'password' => Hash::make('password'),
            ]
        );

        // ── Demo Klien ────────────────────────────────────────────────
        $clients = [
            [
                'nama_lengkap' => 'Budi Santoso Wijaya',
                'ktp'          => '3201012501800001',
                'kk'           => '3201010101200001',
                'npwp'         => '12.345.678.9-012.000',
                'sertifikat'   => 'SHM No. 1234/Kel. Margahayu',
                'pbb_2026'     => 'SPPT No. 32.01.001.001.0001.0',
                'status_npwp'  => true,
            ],
            [
                'nama_lengkap' => 'Siti Rahayu Pertiwi',
                'ktp'          => '3271025506850002',
                'kk'           => '3271020606200002',
                'npwp'         => null,
                'sertifikat'   => 'HGB No. 567/Kel. Sukajadi',
                'pbb_2026'     => 'SPPT No. 32.71.002.001.0567.0',
                'status_npwp'  => false,
            ],
            [
                'nama_lengkap' => 'Ahmad Fauzan Nurdiyanto',
                'ktp'          => '3374031212900003',
                'kk'           => '3374031212200003',
                'npwp'         => '98.765.432.1-321.000',
                'sertifikat'   => 'SHM No. 8901/Kel. Tembalang',
                'pbb_2026'     => 'SPPT No. 33.74.003.001.8901.0',
                'status_npwp'  => true,
            ],
            [
                'nama_lengkap' => 'Dewi Kurniasih Ramadhani',
                'ktp'          => '3578042808950004',
                'kk'           => '3578040101200004',
                'npwp'         => null,
                'sertifikat'   => 'SHM No. 2233/Kel. Rungkut',
                'pbb_2026'     => 'SPPT No. 35.78.004.001.2233.0',
                'status_npwp'  => false,
            ],
        ];

        $createdClients = [];
        foreach ($clients as $data) {
            $createdClients[] = Client::create($data);
        }

        // ── Demo Podatak Pajak ────────────────────────────────────────
        $taxData = [
            [
                'client_id'         => $createdClients[0]->id,
                'jenis_akta'        => 'Pengalihan Hak Atas Tanah dan/atau Bangunan',
                'nilai_transaksi'   => 850000000,
                'pph'               => 2.50,
                'total_pajak'       => 21250000,
                'keterangan_aturan' => 'PP No. 34 Tahun 2016 — Pengalihan hak atas tanah dan/atau bangunan dikenakan PPh Final sebesar 2,5% dari nilai bruto.',
            ],
            [
                'client_id'         => $createdClients[1]->id,
                'jenis_akta'        => 'Sewa Atas Tanah dan/atau Bangunan',
                'nilai_transaksi'   => 120000000,
                'pph'               => 10.00,
                'total_pajak'       => 12000000,
                'keterangan_aturan' => 'PP No. 29 Tahun 1996 jo. PP No. 5 Tahun 2002 — Penghasilan atas sewa tanah/bangunan dikenakan PPh Final 10% dari jumlah bruto nilai persewaan.',
            ],
            [
                'client_id'         => $createdClients[2]->id,
                'jenis_akta'        => 'Jual Beli Tanah (Non-PPJB)',
                'nilai_transaksi'   => 650000000,
                'pph'               => 2.50,
                'total_pajak'       => 16250000,
                'keterangan_aturan' => 'PP No. 34 Tahun 2016 — Penjualan tanah dikenakan PPh Final 2,5% dari nilai bruto transaksi.',
            ],
        ];

        $createdTaxes = [];
        foreach ($taxData as $tdata) {
            $createdTaxes[] = Tax::create($tdata);
        }

        // ── Demo Dokumen ──────────────────────────────────────────────
        foreach ($createdTaxes as $tax) {
            Document::create([
                'client_id'     => $tax->client_id,
                'tax_id'        => $tax->id,
                'jenis_dokumen' => 'kuitansi',
                'tanggal_cetak' => now()->toDateString(),
            ]);
        }

        // Satu contoh serah terima
        Document::create([
            'client_id'     => $createdTaxes[0]->client_id,
            'tax_id'        => $createdTaxes[0]->id,
            'jenis_dokumen' => 'serah_terima',
            'tanggal_cetak' => now()->toDateString(),
        ]);
    }
}
