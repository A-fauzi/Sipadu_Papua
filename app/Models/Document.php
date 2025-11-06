<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids; // <-- 1. Import
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo; // <-- 2. Import

class Document extends Model
{
    use HasFactory, HasUuids; // <-- 3. Gunakan HasUuids

    protected $fillable = [
        'asset_id',
        'uploaded_by_id',
        'jenis_dokumen',
        'nama_file_original',
        'path_file',
        'mime_type',
    ];

    // Relasi: Dokumen ini milik Aset mana
    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    // Relasi: Dokumen ini di-upload oleh siapa
    public function uploadedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by_id');
    }
}
