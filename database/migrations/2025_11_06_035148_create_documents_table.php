<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    Schema::create('documents', function (Blueprint $table) {
        $table->uuid('id')->primary();

        // Relasi ke tabel 'assets'
        $table->foreignUuid('asset_id')
              ->constrained('assets')
              ->onDelete('cascade'); // Jika Aset dihapus, dokumennya ikut terhapus

        // Relasi ke user (siapa yang upload)
        $table->foreignUuid('uploaded_by_id')
              ->nullable()
              ->constrained('users')
              ->onDelete('set null'); // Jika user dihapus, catatannya tetap ada

        // Info dokumen
        $table->string('jenis_dokumen'); // Misal: Sertifikat, SK, Foto
        $table->string('nama_file_original');
        $table->string('path_file'); // Path di storage
        $table->string('mime_type')->nullable();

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
