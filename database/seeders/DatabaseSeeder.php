<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    // database/seeders/DatabaseSeeder.php

public function run(): void
{
    $this->call([
        \Database\Seeders\RolesSeeder::class, // ⬅️ Roles harus dipanggil duluan
        \Database\Seeders\AdminUserSeeder::class, // ⬅️ Panggil Admin setelah Roles
    ]);
}

}
