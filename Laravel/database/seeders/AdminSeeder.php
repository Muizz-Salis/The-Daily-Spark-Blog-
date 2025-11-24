<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@dailysparkblog.com',
            'password' => Hash::make('admin123'),
            'role' => 'head_admin',
        ]);

        Admin::create([
            'name' => 'Peter Adebayo',
            'email' => 'peter@dailysparkblog.com',
            'password' => Hash::make('peter123'),
            'role' => 'head_admin',
        ]);
    }
}
