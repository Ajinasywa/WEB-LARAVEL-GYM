<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Delete existing admin if exists
        Admin::where('email', 'admin@berjiwa.com')->delete();

        // Create new admin
        $admin = Admin::create([
            'name' => 'Admin',
            'email' => 'admin@berjiwa.com',
            'password' => Hash::make('admin123'),
        ]);

        Log::info('Admin created successfully', [
            'email' => $admin->email,
            'exists' => $admin ? 'yes' : 'no'
        ]);
    }
}

