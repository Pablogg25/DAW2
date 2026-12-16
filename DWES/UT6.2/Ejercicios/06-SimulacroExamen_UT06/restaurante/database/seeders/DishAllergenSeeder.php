<?php

namespace Database\Seeders;

use App\Models\Dish;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DishAllergenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Croquetas de jamón (codigo 1): Gluten (1) y Huevo (2)
        Dish::find(1)->allergens()->attach([1, 2]);

        // Ensalada de nueces (codigo 2): Nueces (3)
        Dish::find(2)->allergens()->attach([3]);

        // Tarta de queso (codigo 3): Gluten (1) y Huevo (2)
        Dish::find(3)->allergens()->attach([1, 2]);
    }
}
