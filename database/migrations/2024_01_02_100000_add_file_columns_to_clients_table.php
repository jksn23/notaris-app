<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->string('file_ktp')->nullable()->after('ktp')
                ->comment('Path file scan KTP yang diunggah pemohon');
            $table->string('file_kk')->nullable()->after('kk')
                ->comment('Path file scan KK yang diunggah pemohon');
            $table->string('file_npwp')->nullable()->after('npwp')
                ->comment('Path file scan NPWP yang diunggah pemohon');
            $table->string('file_sertifikat')->nullable()->after('sertifikat')
                ->comment('Path file scan Sertifikat yang diunggah pemohon');
            $table->string('file_pbb_2026')->nullable()->after('pbb_2026')
                ->comment('Path file scan PBB 2026 yang diunggah pemohon');
        });
    }

    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->dropColumn([
                'file_ktp',
                'file_kk',
                'file_npwp',
                'file_sertifikat',
                'file_pbb_2026',
            ]);
        });
    }
};
