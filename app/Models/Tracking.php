<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tracking extends Model
{
    use HasFactory;

    protected $fillable = [
        'tax_id',
        'status_proses',
        'keterangan',
        'updated_oleh',
    ];

    /**
     * Daftar status proses yang diakui sistem (milestone tetap).
     */
    public const STATUS_LIST = [
        'Pemberkasan & Verifikasi Dokumen',
        'Pelunasan BPHTB',
        'Pengecekan Sertifikat',
        'Pelunasan PPh Final Pajak',
        'Penandatanganan Akta di Hadapan Notaris / PPAT',
        'Proses Pendaftaran ke Instansi / BPN',
        'Dokumen Selesai & Siap Diserahkan',
    ];

    public function tax()
    {
        return $this->belongsTo(Tax::class);
    }
}
