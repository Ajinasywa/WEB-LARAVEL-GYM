<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ClassSchedule;
use App\Models\Trainer;
use Illuminate\Support\Facades\DB;

class ClassScheduleSeeder extends Seeder
{
    public function run()
    {
        // Disable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        
        // Clear existing schedules
        ClassSchedule::truncate();
        
        // Re-enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        // Get trainers
        $trainers = Trainer::all();
        
        // Define schedules based on the image
        $schedules = [
            // 09:00 schedules
            [
                'class_name' => 'HIIT',
                'day' => 'Senin',
                'time' => '09:00',
                'capacity' => 30
            ],
            [
                'class_name' => 'Zumba',
                'day' => 'Rabu',
                'time' => '09:00',
                'capacity' => 30
            ],
            [
                'class_name' => 'Yoga',
                'day' => 'Jumat',
                'time' => '09:00',
                'capacity' => 30
            ],
            [
                'class_name' => 'Cardio',
                'day' => 'Minggu',
                'time' => '09:00',
                'capacity' => 30
            ],

            // 13:00 schedules
            [
                'class_name' => 'Yoga',
                'day' => 'Senin',
                'time' => '13:00',
                'capacity' => 30
            ],
            [
                'class_name' => 'HIIT',
                'day' => 'Rabu',
                'time' => '13:00',
                'capacity' => 30
            ],
            [
                'class_name' => 'Zumba',
                'day' => 'Jumat',
                'time' => '13:00',
                'capacity' => 30
            ],
            [
                'class_name' => 'Cardio',
                'day' => 'Minggu',
                'time' => '13:00',
                'capacity' => 30
            ],

            // 17:00 schedules
            [
                'class_name' => 'Yoga',
                'day' => 'Senin',
                'time' => '17:00',
                'capacity' => 30
            ],
            [
                'class_name' => 'Zumba',
                'day' => 'Rabu',
                'time' => '17:00',
                'capacity' => 30
            ],
            [
                'class_name' => 'HIIT',
                'day' => 'Jumat',
                'time' => '17:00',
                'capacity' => 30
            ],
            [
                'class_name' => 'Cardio',
                'day' => 'Minggu',
                'time' => '17:00',
                'capacity' => 30
            ],
        ];

        // Assign trainers based on their specialization
        foreach ($schedules as $schedule) {
            $trainer = $trainers->first(function($trainer) use ($schedule) {
                return str_contains($trainer->specialization, $schedule['class_name']);
            });

            if ($trainer) {
                ClassSchedule::create([
                    'class_name' => $schedule['class_name'],
                    'trainer_id' => $trainer->id,
                    'day' => $schedule['day'],
                    'time' => $schedule['time'],
                    'capacity' => $schedule['capacity']
                ]);
            }
        }
    }
} 