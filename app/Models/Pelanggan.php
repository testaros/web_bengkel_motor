<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    // WAJIB: Laravel otomatis mencari tabel "pelanggans" (bahasa Inggris).
    // Tabel kita bernama "pelanggan", jadi harus disebutkan manual.
    protected $table = 'pelanggan';

    // Tabel tidak punya created_at/updated_at
    public $timestamps = false;

    protected $fillable = ['nama', 'no_hp', 'alamat'];

    // 1 pelanggan punya banyak motor
    public function motor()
    {
        return $this->hasMany(Motor::class);
    }
}
?>