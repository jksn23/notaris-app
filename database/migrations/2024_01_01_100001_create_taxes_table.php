<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('taxes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('clients')->onDelete('cascade');
            $table->string('jenis_akta');
            $table->decimal('nilai_transaksi', 20, 2);
            $table->decimal('pph', 5, 2)->default(2.50)->comment('Persentase PPh Final Pasal 4 Ayat 2');
            $table->decimal('total_pajak', 20, 2);
            $table->text('keterangan_aturan')->nullable()->comment('Detail aturan Forward Chaining yang dieksekusi');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('taxes');
    }
};
