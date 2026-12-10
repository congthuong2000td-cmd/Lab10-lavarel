<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::updateOrCreate(
            ['admin_email' => 'admin@example.com'],
            [
                'admin_name' => 'Quản trị viên',
                'admin_phone' => '',
                'admin_password' => Hash::make('password123'),
            ]
        );
    }
}
