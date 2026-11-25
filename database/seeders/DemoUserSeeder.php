<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class DemoUserSeeder extends Seeder
{
    // Buat satu akun Admin dan dua akun Penyewa untuk demo.
    public function run(): void
    {
        // Batasi akun demo untuk pengembangan lokal dan pengujian.
        if (! app()->environment('local', 'testing')) {
            throw new RuntimeException('Akun demo hanya boleh dibuat untuk pengembangan atau pengujian.');
        }

        // Pastikan kedua role tersedia sebelum akun demo dibuat.
        $this->call(RoleSeeder::class);

        $roles = Role::query()->pluck('id', 'name');
        $accounts = [
            ['Admin Demo', 'admin@azurent.test', Role::ADMIN],
            ['Penyewa Satu', 'penyewa1@azurent.test', Role::PENYEWA],
            ['Penyewa Dua', 'penyewa2@azurent.test', Role::PENYEWA],
        ];

        foreach ($accounts as [$name, $email, $role]) {
            $user = User::query()->firstOrNew(['email' => $email]);

            // Lewati email yang sudah ada supaya data akun lama tetap aman.
            if ($user->exists) {
                continue;
            }

            $user->fill([
                'name' => $name,
                'password' => 'DemoAzur3nt2026!',
            ]);
            $user->role()->associate($roles[$role]);
            $user->save();
        }
    }
}
