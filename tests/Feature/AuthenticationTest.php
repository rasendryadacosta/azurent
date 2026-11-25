<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    // Siapkan database pengujian agar setiap tes mulai dari kondisi yang bersih.
    use RefreshDatabase;

    private const PASSWORD = 'SewaAlat-123';

    // Cek akun publik tetap menjadi Penyewa walaupun form mengirim role Admin.
    public function test_public_registration_assigns_penyewa_and_hashes_password(): void
    {
        $this->seed(RoleSeeder::class);
        $adminRole = Role::query()->where('name', Role::ADMIN)->firstOrFail();

        $this->post(route('register.store'), [
            'name' => 'Penyewa Azurent',
            'email' => 'penyewa@example.test',
            'password' => self::PASSWORD,
            'password_confirmation' => self::PASSWORD,
            'role' => Role::ADMIN,
            'role_id' => $adminRole->id,
        ])->assertRedirect(route('penyewa.dashboard'));

        $user = User::query()->where('email', 'penyewa@example.test')->firstOrFail();

        $this->assertSame(Role::PENYEWA, $user->role->name);
        $this->assertNotSame(self::PASSWORD, $user->password);
        $this->assertTrue(Hash::check(self::PASSWORD, $user->password));
        $this->assertAuthenticatedAs($user);
    }

    // Pastikan akun baru gagal dibuat kalau konfirmasi kata sandi berbeda.
    public function test_registration_requires_matching_password_confirmation(): void
    {
        $this->seed(RoleSeeder::class);

        $this->from(route('register'))->post(route('register.store'), [
            'name' => 'Penyewa Azurent',
            'email' => 'penyewa@example.test',
            'password' => self::PASSWORD,
            'password_confirmation' => 'Konfirmasi-Yang-Beda',
        ])->assertRedirect(route('register'))->assertSessionHasErrors('password');

        $this->assertDatabaseMissing('users', ['email' => 'penyewa@example.test']);
        $this->assertGuest();
    }

    // Cek login berhasil dan Penyewa diarahkan ke dashboardnya.
    public function test_user_can_log_in_with_the_correct_password(): void
    {
        $user = User::factory()->create(['password' => self::PASSWORD]);

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => self::PASSWORD,
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
        $this->get(route('dashboard'))->assertRedirect(route('penyewa.dashboard'));
    }

    // Pastikan percobaan masuk dengan kata sandi salah ditolak.
    public function test_login_rejects_an_incorrect_password(): void
    {
        $user = User::factory()->create(['password' => self::PASSWORD]);

        $this->from(route('login'))->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'Sandi-Yang-Salah',
        ])->assertRedirect(route('login'))->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    // Cek kedua dashboard mengarahkan Guest ke login.
    public function test_guest_is_redirected_to_login_from_both_dashboards(): void
    {
        $this->get(route('penyewa.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    // Pastikan Penyewa bisa masuk dashboardnya dan mendapat 403 di dashboard Admin.
    public function test_penyewa_can_only_access_the_penyewa_dashboard(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('penyewa.dashboard'))->assertOk();
        $this->get(route('admin.dashboard'))->assertForbidden();
    }

    // Pastikan Admin bisa masuk dashboardnya dan mendapat 403 di dashboard Penyewa.
    public function test_admin_can_only_access_the_admin_dashboard(): void
    {
        $this->seed(RoleSeeder::class);
        $role = Role::query()->where('name', Role::ADMIN)->firstOrFail();

        $this->actingAs(User::factory()->create(['role_id' => $role->id]));

        $this->get(route('dashboard'))->assertRedirect(route('admin.dashboard'));
        $this->get(route('admin.dashboard'))->assertOk();
        $this->get(route('penyewa.dashboard'))->assertForbidden();
    }

    // Cek logout hanya melalui POST dan sesi login berakhir.
    public function test_logout_requires_post_and_ends_the_authenticated_session(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('logout'))->assertStatus(405);
        $this->post(route('logout'))->assertRedirect();

        $this->assertGuest();
        $this->get(route('penyewa.dashboard'))->assertRedirect(route('login'));
    }

    // Jalankan seeder dua kali untuk memastikan role tidak dobel.
    public function test_role_seeder_is_idempotent(): void
    {
        $this->seed(RoleSeeder::class);
        $this->seed(RoleSeeder::class);

        $this->assertDatabaseCount('roles', 2);
        $this->assertDatabaseHas('roles', ['name' => Role::ADMIN]);
        $this->assertDatabaseHas('roles', ['name' => Role::PENYEWA]);
    }
}
