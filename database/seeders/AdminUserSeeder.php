<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Cek apakah user Admin sudah ada (agar tidak duplikasi)
        $admin = User::firstOrCreate(
            [
                'email' => 'admin@sipadu.com',
            ],
            [
                'name' => 'Admin Utama SIPADU',
                'password' => Hash::make('sipadu2025'), // ⬅️ Gunakan password kuat
            ]
        );

        // Berikan role 'Admin'
        if (!$admin->hasRole('Admin')) {
            $admin->assignRole('Admin');
            $this->command->info('User Admin berhasil dibuat dan diberi role.');
        } else {
            $this->command->info('User Admin sudah ada.');
        }
    }
}
