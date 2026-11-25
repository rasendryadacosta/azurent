<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // Cek data dari form login dan masuk kalau email serta kata sandinya cocok.
    public function login(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $email = Str::lower($data['email']);

        // Cari akun tanpa membedakan huruf besar dan kecil pada email, lalu cek kata sandinya.
        $authenticated = Auth::attempt([
            'password' => $data['password'],
            fn (Builder $query) => $query->whereRaw('LOWER(email) = ?', [$email]),
        ]);

        if (! $authenticated) {
            throw ValidationException::withMessages([
                'email' => 'Email atau kata sandi salah.',
            ]);
        }

        // Buat ulang ID sesi setelah masuk dan lanjut ke halaman yang tadi dituju.
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    // Proses pendaftaran publik dan langsung masuk sebagai Penyewa.
    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => [
                'bail',
                'required',
                'string',
                'min:8',
                'confirmed',
                // Cek panjang dalam byte dan tolak karakter null supaya kata sandi bisa diproses bcrypt.
                function (string $attribute, string $value, Closure $fail): void {
                    if (strlen($value) > 72 || str_contains($value, "\0")) {
                        $fail('Kata sandi maksimal 72 byte dan harus berisi karakter yang valid.');
                    }
                },
            ],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $email = Str::lower($data['email']);

        // Cegah email dobel walaupun huruf besar dan kecilnya berbeda.
        if (User::query()->whereRaw('LOWER(email) = ?', [$email])->exists()) {
            throw ValidationException::withMessages(['email' => 'Email ini sudah terdaftar.']);
        }

        // Ambil role Penyewa dari database untuk setiap akun yang mendaftar lewat form publik.
        $role = Role::query()->where('name', Role::PENYEWA)->firstOrFail();
        // Isi data akun. Model User otomatis mengubah kata sandi menjadi hash.
        $user = new User([
            'name' => $data['name'],
            'email' => $email,
            'password' => $data['password'],
        ]);
        $user->role()->associate($role);

        // Tangani email dobel kalau dua permintaan daftar masuk hampir bersamaan.
        try {
            $user->save();
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['email' => 'Email ini sudah terdaftar.']);
        }

        // Masukkan akun baru, perbarui ID sesi, dan bersihkan tujuan login yang lama.
        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->forget('url.intended');

        return redirect()->route('penyewa.dashboard');
    }

    // Arahkan pengguna ke dashboard sesuai role yang tersimpan di database.
    public function dashboard(Request $request): RedirectResponse
    {
        return match ($request->user()->role?->name) {
            Role::ADMIN => redirect()->route('admin.dashboard'),
            Role::PENYEWA => redirect()->route('penyewa.dashboard'),
            default => abort(403),
        };
    }

    // Akhiri sesi login dan buat ulang token CSRF sebelum kembali ke beranda.
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
