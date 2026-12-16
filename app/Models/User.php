<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = ['name', 'email', 'password', 'role', 'dokter_id'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    public function dokter()
    {
        return $this->belongsTo(Dokter::class);
    }

    public function getLabelPeranAttribute(): string
    {
        return match ($this->role) {
            'admin' => 'Petugas Administrasi',
            'dokter' => 'Dokter',
            'kasir' => 'Petugas Kasir',
            default => ucfirst((string) $this->role),
        };
    }
}
