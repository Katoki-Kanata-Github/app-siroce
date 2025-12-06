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
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('folder_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('file_path');               // lokasi file PDF
            $table->string('file_name');               // nama asli file
            $table->unsignedInteger('file_size')->nullable();

            // Metadata arsip sesuai form kamu
            $table->string('kode_klasifikasi')->nullable();
            $table->string('indeks1')->nullable();
            $table->string('indeks2')->nullable();
            $table->string('no_item')->nullable();
            $table->text('uraian')->nullable();
            $table->string('realisasi_anggaran')->nullable();
            $table->date('tanggal_terima')->nullable();
            $table->string('tingkat_pertimbangan')->nullable();
            $table->integer('jumlah_halaman')->nullable();
            $table->string('nomor_spm')->nullable();
            $table->string('nomor_sp2d')->nullable();
            $table->string('nilai_sp2d')->nullable();
            $table->string('unit_pengolah_arsip')->nullable();
            $table->string('retensi_aktif')->nullable();
            $table->string('retensi_inaktif')->nullable();
            $table->string('nasib_akhir_arsip')->nullable();
            $table->string('klasifikasi_keamanan')->nullable();
            $table->string('status')->nullable();
            $table->string('jenis_rak')->nullable();
            $table->text('keterangan')->nullable();

            $table->foreignId('uploaded_by')->constrained('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
