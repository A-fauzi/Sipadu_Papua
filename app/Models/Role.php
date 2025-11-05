<?php

namespace App\Models;

// 1. Import trait HasUuids
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// 2. Import model Spatie dan beri alias
use Spatie\Permission\Models\Role as SpatieRole;

// 3. Pastikan class Anda 'extends' SpatieRole
class Role extends SpatieRole
{
    use HasFactory, HasUuids; // 4. Tambahkan trait HasUuids

    // Tidak perlu $fillable, dll. Semua sudah di-handle oleh parent.
}
