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
        $connection = config('audit.drivers.database.connection', config('database.default'));
        $table = config('audit.drivers.database.table', 'audits');

        Schema::connection($connection)->create($table, function (Blueprint $table) {

            $morphPrefix = config('audit.user.morph_prefix', 'user');

            $table->bigIncrements('id');

            // ======================================================
            // PERBAIKAN 1: Ubah user_id menjadi UUID
            // ======================================================
            $table->string($morphPrefix . '_type')->nullable();
            // $table->unsignedBigInteger($morphPrefix . '_id')->nullable(); // <-- KODE LAMA
            $table->uuid($morphPrefix . '_id')->nullable(); // <-- KODE BARU (untuk user_id)
            // ======================================================

            $table->string('event');

            // ======================================================
            // PERBAIKAN 2: Ganti morphs() dengan definisi manual
            // ======================================================
            // $table->morphs('auditable'); // <-- KODE LAMA
            $table->string('auditable_type');
            $table->uuid('auditable_id');
            $table->index(['auditable_id', 'auditable_type']); // Index manual
            // ======================================================

            $table->text('old_values')->nullable();
            $table->text('new_values')->nullable();
            $table->text('url')->nullable();
            $table->ipAddress('ip_address')->nullable();
            $table->string('user_agent', 1023)->nullable();
            $table->string('tags')->nullable();
            $table->timestamps();

            $table->index([$morphPrefix . '_id', $morphPrefix . '_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $connection = config('audit.drivers.database.connection', config('database.default'));
        $table = config('audit.drivers.database.table', 'audits');

        Schema::connection($connection)->drop($table);
    }
};
