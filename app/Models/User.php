<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'nik',
        'no_kk',
        'alamat',
        'no_telepon',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function berita()
    {
        return $this->hasMany(Berita::class, 'created_by');
    }

    public function laporanKeuangan()
    {
        return $this->hasMany(LaporanKeuangan::class, 'created_by');
    }

    public function kegiatan()
    {
        return $this->hasMany(Kegiatan::class, 'created_by');
    }

    public function pengajuanSurat()
    {
        return $this->hasMany(PengajuanSurat::class, 'user_id');
    }
}
