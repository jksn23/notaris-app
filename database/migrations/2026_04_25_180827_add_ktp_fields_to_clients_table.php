<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            // Data KTP Lengkap
            $table->string('nik', 16)->nullable()->after('nama_lengkap')->comment('16 digit NIK sesuai KTP');
            $table->string('tempat_lahir')->nullable()->after('nik');
            $table->date('tanggal_lahir')->nullable()->after('tempat_lahir');
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan'])->nullable()->after('tanggal_lahir');
            $table->text('alamat')->nullable()->after('jenis_kelamin')->comment('Alamat lengkap sesuai KTP');
            $table->string('agama')->nullable()->after('alamat');
            $table->string('status_perkawinan')->nullable()->after('agama');
            $table->string('pekerjaan')->nullable()->after('status_perkawinan');
            $table->string('kewarganegaraan')->nullable()->default('WNI')->after('pekerjaan');
            $table->string('no_kk', 16)->nullable()->after('kewarganegaraan')->comment('16 digit Nomor Kartu Keluarga');
        });
    }

    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->dropColumn([
                'nik', 'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin',
                'alamat', 'agama', 'status_perkawinan', 'pekerjaan',
                'kewarganegaraan', 'no_kk',
            ]);
        });
    }
};
