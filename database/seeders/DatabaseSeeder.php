<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // Jalankan seeder role saat seeding utama dipanggil.
    public function run(): void
    {
        $this->call(RoleSeeder::class);
    }
}
