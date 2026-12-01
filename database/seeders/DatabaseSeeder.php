<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // firstOrCreate: aman dijalankan berulang kali
        User::firstOrCreate(
            ['name' => 'admin'],
            ['password' => Hash::make('admin123')]
        );
    }
}
?>