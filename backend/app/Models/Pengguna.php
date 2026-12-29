<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'nama',
    'tanggal_lahir',
    'nik',
    'jenis_kelamin',
    'alamat',
    'email',
    'nohp',
    'password',
    'role',
])]
#[Hidden([
    'password',
    'remember_token',
])]
class Pengguna extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'pengguna';
    protected $primaryKey = 'id_user';

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

        public function laporan()
    {
        return $this->hasMany(Laporan::class, 'id_user', 'id_user');
    }

    public function berita()
    {
        return $this->hasMany(Berita::class, 'id_user', 'id_user');
    }
}