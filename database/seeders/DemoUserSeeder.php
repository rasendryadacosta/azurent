<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            throw new RuntimeException('Akun demo hanya boleh dibuat untuk pengembangan atau pengujian.');
        }

        $this->call(RoleSeeder::class);

        $roles = Role::query()->pluck('id', 'name');
        $accounts = [
            ['Admin Demo', 'admin@azurent.test', Role::ADMIN],
            ['Penyewa Satu', 'penyewa1@azurent.test', Role::PENYEWA],
            ['Penyewa Dua', 'penyewa2@azurent.test', Role::PENYEWA],
        ];

        foreach ($accounts as [$name, $email, $role]) {
            $user = User::query()->firstOrNew(['email' => $email]);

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
