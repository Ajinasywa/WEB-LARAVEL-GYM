<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Trainer;

class TrainerSeeder extends Seeder
{
    public function run(): void
    {
        $trainers = [
            [
                'name' => 'Aji Nasywa',
                'specialization' => 'Cardio, Zumba',
                'experience' => '5 years',
            ],
            [
                'name' => 'Reyhan Aulia',
                'specialization' => 'Cardio, HIIT',
                'experience' => '4 years',
            ],
            [
                'name' => 'Zahra Dea',
                'specialization' => 'Yoga, HIIT',
                'experience' => '3 years',
            ],
        ];

        foreach ($trainers as $trainer) {
            Trainer::create($trainer);
        }
    }
} 