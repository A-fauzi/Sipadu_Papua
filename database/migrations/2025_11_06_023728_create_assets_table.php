<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assets', function (Blueprint $table) {
            $table->uuid('id')->primary();
    
            // Kolom dari backlog Poin 2.◻️
            $table->string('nama_barang');
            $table->string('kode_barang')->unique()->nullable();
            $table->string('kategori_aset')->nullable();
            $table->text('lokasi')->nullable();
            $table->decimal('nilai_perolehan', 15, 2)->default(0);
            $table->year('tahun_pengadaan')->nullable();
            $table->enum('kondisi', ['Baik', 'Rusak Ringan', 'Rusak Berat'])->default('Baik');
            $table->enum('status_penggunaan', ['Digunakan', 'Tidak Digunakan', 'Dipinjamkan'])->default('Digunakan');
    
            // Foreign Keys (Relasi)
            $table->foreignUuid('created_by_id')->constrained('users');
            $table->foreignUuid('penanggung_jawab_id')->nullable()->constrained('users')->onDelete('set null');
    
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
