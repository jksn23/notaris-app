<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trackings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tax_id')->constrained('taxes')->onDelete('cascade');
            $table->string('status_proses');
            $table->text('keterangan')->nullable();
            $table->string('updated_oleh')->nullable()->comment('Nama staf yang mengupdate');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trackings');
    }
};
