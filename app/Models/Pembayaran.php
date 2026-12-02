<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    public $timestamps = false;

    protected $fillable = ['servis_id', 'tanggal_bayar', 'jumlah_bayar', 'metode_pembayaran', 'status'];

    public function servis()
    {
        return $this->belongsTo(Servis::class);
    }
}