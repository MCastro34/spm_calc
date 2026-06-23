<?php

namespace Database\Seeders;

use App\Models\Category;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        Category::factory()->create([
            'name' => "Participação Social",
        ]);

        Category::factory()->create([
            'name' => "Visão",
        ]);

        Category::factory()->create([
            'name' => "Audição",
        ]);

        Category::factory()->create([
            'name' => "Toque",
        ]);

        Category::factory()->create([
            'name' => "Gosto e Olfacto",
        ]);

        Category::factory()->create([
            'name' => "Consciência Corporal",
        ]);

        Category::factory()->create([
            'name' => "Movimento e Equilíbrio",
        ]);

        Category::factory()->create([
            'name' => "Planeamento Motor e Ideação",
        ]);
    }
}
