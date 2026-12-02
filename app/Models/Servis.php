<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Servis extends Model
{
    protected $table = 'servis';

    public $timestamps = false;

    protected $fillable = ['motor_id', 'user_id', 'tanggal_servis', 'keluhan', 'tindakan', 'status', 'biaya'];

    public function motor()
    {
        return $this->belongsTo(Motor::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // 1 servis punya 1 pembayaran
    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class);
    }
}
?>