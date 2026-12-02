<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Motor extends Model
{
    protected $table = 'motor';  

    public $timestamps = false;

    protected $fillable = ['pelanggan_id', 'no_polisi', 'merek', 'tipe', 'tahun'];

    // Motor dimiliki oleh 1 pelanggan
    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }

    // 1 motor bisa punya banyak riwayat servis
    public function servis()
    {
        return $this->hasMany(Servis::class);
    }
}