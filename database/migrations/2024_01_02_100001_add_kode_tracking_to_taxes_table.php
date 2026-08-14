<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('taxes', function (Blueprint $table) {
            $table->string('kode_tracking', 20)->unique()->nullable()->after('id')
                ->comment('Kode resi publik untuk pelacakan dokumen oleh pemohon');
        });
    }

    public function down(): void
    {
        Schema::table('taxes', function (Blueprint $table) {
            $table->dropColumn('kode_tracking');
        });
    }
};
