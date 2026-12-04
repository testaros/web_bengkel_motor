<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('servis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('motor_id')
                ->constrained('motor')
                ->restrictOnDelete()
                ->cascadeOnUpdate();
            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete()
                ->cascadeOnUpdate();
            $table->date('tanggal_servis');
            $table->text('keluhan');
            $table->text('tindakan')->nullable();
            $table->enum('status', ['menunggu', 'dikerjakan', 'selesai'])->default('menunggu');
            $table->unsignedInteger('biaya')->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('servis');
    }
};
