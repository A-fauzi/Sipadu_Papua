<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    Schema::create('verification_logs', function (Blueprint $table) {
        $table->uuid('id')->primary();
        $table->foreignUuid('asset_id')->constrained('assets')->onDelete('cascade');
        $table->foreignUuid('user_id')->nullable()->constrained('users')->onDelete('set null');
        $table->string('status_sebelum');
        $table->string('status_sesudah');
        $table->text('catatan')->nullable();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('verification_logs');
}

};
