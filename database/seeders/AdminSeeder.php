<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        Admin::updateOrCreate(
            ['email' => 'admin@ppdb.com'],
            [
                'name' => 'Admin Utama',
                'password' => Hash::make('passwordadmin'), // Ganti password sesuai keinginan
            ]
        );
    }
}
