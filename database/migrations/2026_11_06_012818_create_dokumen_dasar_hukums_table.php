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
        Schema::create('dokumen_dasar_hukums', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_id')
                ->constrained('kategori_dasar_hukums')
                ->cascadeOnDelete();

            $table->string('judul');
            $table->string('nomor_dokumen', 100)->nullable();
            $table->unsignedSmallInteger('tahun')->nullable();
            $table->string('penerbit', 150)->nullable();
            $table->text('deskripsi')->nullable();

            $table->string('file')->nullable();
            $table->text('link_eksternal')->nullable();

            $table->integer('urutan')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dokumen_dasar_hukums');
    }
};
