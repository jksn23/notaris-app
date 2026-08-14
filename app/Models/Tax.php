<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tax extends Model
{
    use HasFactory;

    /** Status berkas yang tersedia — digunakan untuk GIS color-coding & tracking */
    const STATUS_BERKAS = [
        'menunggu_pembayaran' => 'Menunggu Pembayaran',
        'verifikasi_berkas'   => 'Verifikasi Berkas',
        'hitung_pajak'        => 'Hitung Pajak',
        'proses_akta'         => 'Proses Akta',
        'selesai'             => 'Selesai',
    ];

    /** Warna GIS Marker berdasarkan status */
    const GIS_COLORS = [
        'menunggu_pembayaran' => 'red',
        'verifikasi_berkas'   => 'red',
        'hitung_pajak'        => 'orange',
        'proses_akta'         => 'orange',
        'selesai'             => 'green',
    ];

    /** Jenis akta yang terkait dengan tanah — yang ditampilkan di GIS */
    const JENIS_TANAH = [
        'Pengalihan Hak Atas Tanah dan/atau Bangunan',
        'Perjanjian Pengikatan Jual Beli (PPJB)',
        'Jual Beli Tanah (Non-PPJB)',
        'Hibah',
        'Waris',
        'Sewa Atas Tanah dan/atau Bangunan',
    ];

    protected $fillable = [
        'client_id',
        'kode_tracking',
        // GIS
        'latitude',
        'longitude',
        'alamat_lokasi_tanah',
        'luas_tanah',
        // Transaksi
        'jenis_akta',
        'nilai_transaksi',
        'pph',
        'total_pajak',
        'keterangan_aturan',
        // Status
        'status_berkas',
    ];

    protected $casts = [
        'nilai_transaksi' => 'decimal:2',
        'pph'             => 'decimal:2',
        'total_pajak'     => 'decimal:2',
        'luas_tanah'      => 'decimal:2',
        'latitude'        => 'decimal:7',
        'longitude'       => 'decimal:7',
    ];

    /** Scope: hanya transaksi berkaitan dengan kategori tanah */
    public function scopeTanah($query)
    {
        return $query->whereIn('jenis_akta', self::JENIS_TANAH);
    }

    /** Scope: hanya yang memiliki koordinat (untuk GIS) */
    public function scopeBerKoordinat($query)
    {
        return $query->whereNotNull('latitude')->whereNotNull('longitude');
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    public function trackings()
    {
        return $this->hasMany(Tracking::class)->orderBy('created_at', 'asc');
    }

    public function latestTracking()
    {
        return $this->hasOne(Tracking::class)->latestOfMany();
    }

    /** Helper: dapatkan label status berkas */
    public function getLabelStatusBerkasAttribute(): string
    {
        return self::STATUS_BERKAS[$this->status_berkas] ?? $this->status_berkas;
    }

    /** Helper: dapatkan warna GIS untuk marker */
    public function getGisColorAttribute(): string
    {
        return self::GIS_COLORS[$this->status_berkas] ?? 'grey';
    }
}
