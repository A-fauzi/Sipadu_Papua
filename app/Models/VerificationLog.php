<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids; // Import
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo; // Import

class VerificationLog extends Model
{
    use HasFactory, HasUuids; // Gunakan UUID

    protected $fillable = [
        'asset_id',
        'user_id',
        'status_sebelum',
        'status_sesudah',
        'catatan',
    ];

    // Relasi: Log ini dibuat oleh User siapa
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Log ini milik Aset mana
    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }
}
