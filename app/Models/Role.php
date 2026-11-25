<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    // Nama role ini dipakai di route dan seeder supaya nilainya konsisten.
    public const ADMIN = 'admin';

    public const PENYEWA = 'penyewa';

    public $timestamps = false;

    protected $fillable = ['name'];

    // Satu role bisa dipakai oleh banyak akun.
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
