<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Buat admin jika belum ada
        if (!User::where('email', 'admin@ppdb.com')->exists()) {
            User::create([
                'name' => 'Super Admin',
                'email' => 'admin@ppdb.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]);
        }

        // Buat user jika belum ada
        if (!User::where('email', 'user@ppdb.com')->exists()) {
            User::create([
                'name' => 'User Santri',
                'email' => 'user@ppdb.com',
                'password' => Hash::make('user123'),
                'role' => 'user',
            ]);
        }

        $this->call(AdminSeeder::class);
    }
}
