<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Buat tabel role dan hubungkan ke tabel users.
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table): void {
            $table->id();
            $table->string('name')->unique();
        });

        // Siapkan role Admin dan Penyewa sebelum mengisi role akun lama.
        DB::table('roles')->insert(['name' => 'admin']);
        $penyewaId = DB::table('roles')->insertGetId(['name' => 'penyewa']);

        // Tambahkan role_id yang boleh kosong dulu agar akun lama bisa diisi.
        Schema::table('users', function (Blueprint $table): void {
            $table->foreignId('role_id')
                ->nullable()
                ->constrained('roles')
                ->restrictOnDelete();
        });

        // Isi role Penyewa pada akun lama yang belum punya role.
        DB::table('users')->whereNull('role_id')->update(['role_id' => $penyewaId]);

        // Setelah semua akun punya role, jadikan role_id wajib diisi.
        Schema::table('users', function (Blueprint $table): void {
            $table->foreignId('role_id')->nullable(false)->change();
        });
    }

    // Saat rollback, lepas relasi role dari users lalu hapus tabel roles.
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('role_id');
        });

        Schema::dropIfExists('roles');
    }
};
