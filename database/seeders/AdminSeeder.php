<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Admin::updateOrCreate(
            ['email' => 'yishak@gmail.com'],
            [
                'name' => 'Yishak',
                'password' => Hash::make('yishak12'),
                'email_verified_at' => now(),
            ]
        );
    }
}



