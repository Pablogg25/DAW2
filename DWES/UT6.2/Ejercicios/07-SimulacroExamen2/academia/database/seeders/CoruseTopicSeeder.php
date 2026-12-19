<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CoruseTopicSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Course::findOrFail(1)->topics()->attach([1,3]);
        Course::findOrFail(2)->topics()->attach([2]);
        Course::findOrFail(3)->topics()->attach([1,3]);
    }
}
