<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Panggil seeder role kita
        $this->call([
            RolesSeeder::class,
        ]);
    }
}
