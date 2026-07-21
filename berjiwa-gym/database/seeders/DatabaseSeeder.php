<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            TrainerSeeder::class,
            ClassScheduleSeeder::class,
            MembershipSeeder::class,
        ]);

        // Membuat akun admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@berjiwa.com',
            'password' => Hash::make('admin123'),
            'is_admin' => true,
        ]);

        // Membuat akun pengguna biasa
        User::create([
            'name' => 'User',
            'email' => 'user@berjiwa.com',
            'password' => Hash::make('user123'),
            'is_admin' => false,
        ]);

        // Membuat beberapa pengguna tambahan untuk testing jika diperlukan
        User::factory(5)->create();
    }
}
