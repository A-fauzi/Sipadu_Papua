<?php

namespace App\Policies;

use App\Models\Asset;
use App\Models\User;

class AssetPolicy
{
    /**
     * Admin bisa melakukan segalanya.
     */
    public function before(User $user, string $ability): bool|null
    {
        if ($user->hasRole('Admin')) {
            return true;
        }
        return null;
    }

    /**
     * Siapa boleh lihat daftar aset? (Semua yang login)
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Siapa boleh lihat detail aset? (Semua yang login)
     */
    public function view(User $user, Asset $asset): bool
    {
        return true;
    }

    /**
     * Siapa boleh INPUT data? (Hanya Operator)
     */
    public function create(User $user): bool
    {
        return $user->hasRole('Operator');
    }

    /**
     * Siapa boleh UPDATE? (Operator (hanya miliknya) atau Verifikator)
     */
    public function update(User $user, Asset $asset): bool
    {
        if ($user->hasRole('Operator')) {
            return $user->id === $asset->created_by_id;
        }
        return $user->hasRole('Verifikator');
    }

    /**
     * Siapa boleh DELETE? (Hanya Operator (miliknya))
     */
    public function delete(User $user, Asset $asset): bool
    {
        if ($user->hasRole('Operator')) {
            return $user->id === $asset->created_by_id;
        }
        return false;
    }

    /**
     * TAMBAHAN BARU:
     * Siapa boleh VERIFIKASI? (Poin 4: Ubah status Lengkap/Perlu Koreksi)
     */
    public function verify(User $user, Asset $asset): bool
    {
        // Hanya Verifikator (dan Admin via 'before')
        return $user->hasRole('Verifikator');
    }

}
