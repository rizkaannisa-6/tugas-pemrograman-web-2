<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pemeriksaans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('dokter_id')->constrained()->cascadeOnDelete();
            $table->foreignId('pasien_id')->constrained()->cascadeOnDelete();

            $table->date('tanggal_pemeriksaan');
            $table->text('keluhan');
            $table->text('diagnosis')->nullable();;
            $table->text('tindakan')->nullable();;
            $table->decimal('biaya', 10, 2)->default(0);;
            $table->text('catatan')->nullable();

            $table->timestamps();

            $table->unique(['pasien_id', 'tanggal_pemeriksaan']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemeriksaans');
    }
};
