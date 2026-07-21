<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Membership;

class MembershipSeeder extends Seeder
{
    public function run(): void
    {
        // Clear existing memberships
        Membership::truncate();

        // Create membership packages
        $memberships = [
            [
                'name' => '1 Bulan',
                'price' => 300000,
                'duration' => 30,
                'features' => [
                    'Free Milk Protein',
                    'Free Blanket GYM'
                ]
            ],
            [
                'name' => '3 Bulan',
                'price' => 500000,
                'duration' => 90,
                'features' => [
                    'Free Milk Protein 2',
                    'Free Blanket GYM 1'
                ]
            ],
            [
                'name' => '7 Bulan',
                'price' => 800000,
                'duration' => 210,
                'features' => [
                    'Free Milk Protein 3',
                    'Free Blanket GYM 2'
                ]
            ]
        ];

        foreach ($memberships as $membership) {
            Membership::create($membership);
        }
    }
} 