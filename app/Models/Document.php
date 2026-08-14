<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'tax_id',
        'jenis_dokumen',
        'tanggal_cetak',
    ];

    protected $casts = [
        'tanggal_cetak' => 'date',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function tax()
    {
        return $this->belongsTo(Tax::class);
    }
}
