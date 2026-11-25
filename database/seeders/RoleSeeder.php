<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    // Isi role Admin dan Penyewa dengan melewati role yang sudah ada.
    public function run(): void
    {
        DB::table('roles')->insertOrIgnore([
            ['name' => Role::ADMIN],
            ['name' => Role::PENYEWA],
        ]);
    }
}
