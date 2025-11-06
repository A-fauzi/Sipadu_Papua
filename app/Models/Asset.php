<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids; // <-- 1. Import HasUuids
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo; // <-- 2. Import BelongsTo
// 1. IMPORT INTERFACE & TRAIT
use OwenIt\Auditing\Contracts\Auditable;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Asset extends Model implements Auditable
{
    use HasFactory, HasUuids, \OwenIt\Auditing\Auditable; // <-- 3. Gunakan HasUuids

    /**
     * Kolom yang boleh diisi secara massal (Poin 2)
     */
    protected $fillable = [
        'nama_barang',
        'kode_barang',
        'kategori_aset',
        'lokasi',
        'nilai_perolehan',
        'tahun_pengadaan',
        'kondisi',
        'status_penggunaan',
        'created_by_id',
        'penanggung_jawab_id',
    ];

    /**
     * Relasi: Siapa yang meng-input aset ini.
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }

    /**
     * Relasi: Siapa penanggung jawab aset ini.
     */
    public function penanggungJawab(): BelongsTo
    {
        return $this->belongsTo(User::class, 'penanggung_jawab_id');
    }
    
    /**
     * Relasi: Aset ini memiliki banyak dokumen.
     */
    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }
    
    /**
     * Relasi: Aset ini memiliki banyak riwayat verifikasi.
     */
    public function verificationLogs(): HasMany
    {
        return $this->hasMany(VerificationLog::class)->latest(); // Urutkan terbaru
    }
}
