<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        // Identitas Dasar
        'nama_lengkap',
        'peran',
        // Data KTP Lengkap
        'nik',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'alamat',
        'agama',
        'status_perkawinan',
        'pekerjaan',
        'kewarganegaraan',
        'no_kk',
        // Nomor Dokumen
        'ktp',
        'kk',
        'npwp',
        'sertifikat',
        'pbb_2026',
        'status_npwp',
        // File Upload Paths
        'file_ktp',
        'file_kk',
        'file_npwp',
        'file_sertifikat',
        'file_pbb_2026',
    ];

    protected $casts = [
        'status_npwp'   => 'boolean',
        'tanggal_lahir' => 'date',
    ];

    public function taxes()
    {
        return $this->hasMany(Tax::class);
    }

    public function documents()
    {
        return $this->hasMany(Document::class);
    }
}
