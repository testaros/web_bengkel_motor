<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected $table = 'pelanggan';

    public $timestamps = false;

    protected $fillable = ['nama', 'no_hp', 'alamat'];

    // 1 pelanggan punya banyak motor
    public function motor()
    {
        return $this->hasMany(Motor::class);
    }
}
?>