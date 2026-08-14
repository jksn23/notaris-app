<?php

namespace App\Services;

class ForwardChainingTaxService
{
    /**
     * Basis Aturan (Rule Base) PPh Final Pasal 4 Ayat 2
     * berdasarkan Undang-Undang Perpajakan Republik Indonesia.
     *
     * Setiap aturan terdiri dari:
     *   - conditions : array kondisi yang harus terpenuhi
     *   - tarif      : persentase PPh yang dikenakan
     *   - dasar      : peraturan perundangan yang menjadi landasan
     */
    private array $ruleBase = [
        [
            'id'         => 'R01',
            'conditions' => ['jenis_akta' => 'Pengalihan Hak Atas Tanah dan/atau Bangunan'],
            'tarif'      => 2.50,
            'dasar'      => 'PP No. 34 Tahun 2016 — Pengalihan hak atas tanah dan/atau bangunan dikenakan PPh Final sebesar 2,5% dari nilai bruto.',
        ],
        [
            'id'         => 'R02',
            'conditions' => ['jenis_akta' => 'Perjanjian Pengikatan Jual Beli (PPJB)'],
            'tarif'      => 2.50,
            'dasar'      => 'PP No. 34 Tahun 2016 — PPJB atas tanah/bangunan dikenakan PPh Final 2,5% dari nilai yang disepakati.',
        ],
        [
            'id'         => 'R03',
            'conditions' => ['jenis_akta' => 'Sewa Atas Tanah dan/atau Bangunan'],
            'tarif'      => 10.00,
            'dasar'      => 'PP No. 29 Tahun 1996 jo. PP No. 5 Tahun 2002 — Penghasilan atas sewa tanah/bangunan dikenakan PPh Final 10% dari jumlah bruto nilai persewaan.',
        ],
        [
            'id'         => 'R04',
            'conditions' => ['jenis_akta' => 'Jual Beli Tanah (Non-PPJB)'],
            'tarif'      => 2.50,
            'dasar'      => 'PP No. 34 Tahun 2016 — Penjualan tanah dikenakan PPh Final 2,5% dari nilai bruto transaksi.',
        ],
        [
            'id'         => 'R05',
            'conditions' => ['jenis_akta' => 'Hibah'],
            'tarif'      => 2.50,
            'dasar'      => 'PP No. 34 Tahun 2016 — Pengalihan hak melalui hibah atas tanah/bangunan dikenakan PPh Final 2,5%.',
        ],
        [
            'id'         => 'R06',
            'conditions' => ['jenis_akta' => 'Waris'],
            'tarif'      => 2.50,
            'dasar'      => 'PP No. 34 Tahun 2016 — Pengalihan hak atas tanah/bangunan karena warisan dikenakan PPh Final 2,5%.',
        ],
        [
            'id'         => 'R07',
            'conditions' => ['jenis_akta' => 'Akta Pendirian Badan Hukum'],
            'tarif'      => 0.00,
            'dasar'      => 'UU PPh — Pendirian badan hukum bukan merupakan objek PPh Final Pasal 4 Ayat 2. Tidak ada kewajiban PPh yang terutang.',
        ],
    ];

    /**
     * Jalankan Mesin Inferensi (Forward Chaining)
     *
     * Proses: Fakta Masukan → Pencocokan Aturan → Eksekusi (Firing) → Konklusi
     *
     * @param  array  $facts  ['jenis_akta' => ..., 'nilai_transaksi' => ..., 'status_npwp' => ...]
     * @return array  ['success', 'rule_id', 'tarif', 'total_pajak', 'dasar', 'catatan_npwp']
     */
    public function inference(array $facts): array
    {
        $jenisAkta       = $facts['jenis_akta'] ?? '';
        $nilaiTransaksi  = (float) ($facts['nilai_transaksi'] ?? 0);
        $statusNpwp      = (bool)  ($facts['status_npwp'] ?? false);

        // ── FASE 1: Pencocokan Fakta dengan Basis Aturan ──────────────────────
        $matchedRule = null;
        foreach ($this->ruleBase as $rule) {
            $allConditionsMet = true;
            foreach ($rule['conditions'] as $key => $value) {
                if (($facts[$key] ?? null) !== $value) {
                    $allConditionsMet = false;
                    break;
                }
            }
            if ($allConditionsMet) {
                $matchedRule = $rule;
                break; // Aturan pertama yang cocok dieksekusi (first-match)
            }
        }

        // ── FASE 2: Tidak Ada Aturan yang Cocok ──────────────────────────────
        if (! $matchedRule) {
            return [
                'success'      => false,
                'message'      => 'Validasi Gagal: Jenis akta yang dipilih tidak ditemukan dalam basis aturan perpajakan.',
                'rule_id'      => null,
                'tarif'        => null,
                'total_pajak'  => null,
                'dasar'        => null,
                'catatan_npwp' => null,
            ];
        }

        // ── FASE 3: Eksekusi Aturan (Firing) ─────────────────────────────────
        $tarif      = $matchedRule['tarif'];
        $totalPajak = ($nilaiTransaksi * $tarif) / 100;

        // Catatan Status NPWP (informatif, tarif tidak berubah pada PPh Final 4 Ayat 2)
        $catatanNpwp = $statusNpwp
            ? 'Klien terdaftar sebagai Wajib Pajak (memiliki NPWP). Tarif standar diterapkan.'
            : 'Klien tidak memiliki NPWP. Berdasarkan ketentuan PPh Final Pasal 4 Ayat 2, tarif tetap berlaku secara standar.';

        // ── FASE 4: Kembalikan Konklusi (Conclusion) ──────────────────────────
        return [
            'success'           => true,
            'rule_id'           => $matchedRule['id'],
            'jenis_akta'        => $jenisAkta,
            'nilai_transaksi'   => $nilaiTransaksi,
            'tarif'             => $tarif,
            'total_pajak'       => $totalPajak,
            'dasar'             => $matchedRule['dasar'],
            'catatan_npwp'      => $catatanNpwp,
        ];
    }

    /**
     * Kembalikan daftar semua jenis akta yang tersedia dalam basis aturan.
     */
    public function getJenisAktaList(): array
    {
        return array_column($this->ruleBase, 'jenis_akta', 'id');
    }
}
