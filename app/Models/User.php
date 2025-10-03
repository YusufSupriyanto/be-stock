<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use Notifiable, HasUuids;

    protected $fillable = [
        'nama_depan',
        'nama_belakang',
        'email',
        'tanggal_lahir',
        'jenis_kelamin',
        'password',
        'role'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];


    // JWT Methods
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class);
    }
}
