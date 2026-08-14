<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('taxes', function (Blueprint $table) {
            // GIS Columns
            $table->decimal('latitude', 10, 7)->nullable()->after('kode_tracking')->comment('Koordinat lintang lokasi tanah');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude')->comment('Koordinat bujur lokasi tanah');
            $table->text('alamat_lokasi_tanah')->nullable()->after('longitude')->comment('Alamat / keterangan lokasi tanah (Desa, Kecamatan, dll)');
            $table->decimal('luas_tanah', 12, 2)->nullable()->after('alamat_lokasi_tanah')->comment('Luas tanah dalam m²');

            // Status Berkas untuk tracking alur dokumen
            $table->enum('status_berkas', [
                'menunggu_pembayaran',
                'verifikasi_berkas',
                'hitung_pajak',
                'proses_akta',
                'selesai',
            ])->default('menunggu_pembayaran')->after('luas_tanah');
        });
    }

    public function down(): void
    {
        Schema::table('taxes', function (Blueprint $table) {
            $table->dropColumn(['latitude', 'longitude', 'alamat_lokasi_tanah', 'luas_tanah', 'status_berkas']);
        });
    }
};
