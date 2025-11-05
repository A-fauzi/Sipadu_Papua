<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Method 'before' adalah super-admin.
     * Jika user adalah 'Admin', izinkan semua aksi.
     */
    public function before(User $user, string $ability): bool|null
    {
        if ($user->hasRole('Admin')) {
            return true;
        }
        return null; // Biarkan method lain di bawah yang memutuskan
    }

    // Kita biarkan false, karena hanya Admin (via 'before') yang boleh
    public function viewAny(User $user): bool
    {
        return false;
    }

    public function view(User $user, User $model): bool
    {
        return false;
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, User $model): bool
    {
        return false;
    }

    /**
     * Kita tambahkan logic khusus untuk delete:
     * Admin boleh hapus, TAPI tidak boleh hapus diri sendiri.
     */
    public function delete(User $user, User $model): bool
    {
        // Izinkan jika user adalah Admin DAN user tersebut tidak mencoba menghapus dirinya sendiri
        if ($user->hasRole('Admin') && $user->id !== $model->id) {
            return true;
        }
        return false;
    }
}
