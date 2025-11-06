<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    Schema::table('assets', function (Blueprint $table) {
        $table->enum('status_verifikasi', ['Belum Lengkap', 'Lengkap', 'Perlu Koreksi'])
              ->default('Belum Lengkap')
              ->after('status_penggunaan'); // Sesuaikan 'after' jika perlu
    });
}

public function down(): void
{
    Schema::table('assets', function (Blueprint $table) {
        $table->dropColumn('status_verifikasi');
    });
}

};
