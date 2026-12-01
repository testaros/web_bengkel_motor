<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    // Tabel tidak punya created_at/updated_at
    public $timestamps = false;

    // Tabel users hanya punya name & password
    protected $fillable = ['name', 'password'];

    protected $hidden = ['password'];

    // 1 user (kasir) mencatat banyak servis
    public function servis()
    {
        return $this->hasMany(Servis::class);
    }
}
?>