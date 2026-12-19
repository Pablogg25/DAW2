<?php

namespace Database\Seeders;

use App\Models\Enrollment;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EnrollmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            Enrollment::create([
                'course_referencia' => 1,
                'student_name' => "Alumno{$i}",
                'enrolled_at' => now(),
            ]);
        }

        foreach (['Lucía González', 'Mateo Ruiz'] as $studentName) {
            Enrollment::create([
                'course_referencia' => 2,
                'student_name' => $studentName,
                'enrolled_at' => now(),
            ]);
        }
    }
}
