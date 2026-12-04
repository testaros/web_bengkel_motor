<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('servis_id')
                ->unique()
                ->constrained('servis')
                ->restrictOnDelete()
                ->cascadeOnUpdate();
            $table->date('tanggal_bayar');
            $table->unsignedInteger('jumlah_bayar');
            $table->enum('metode_pembayaran', ['tunai', 'transfer', 'qris'])->default('tunai');
            $table->enum('status', ['belum_lunas', 'lunas'])->default('lunas');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
