<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Notebooks',
            'Processadores',
            'Placas de Vídeo',
            'Memória RAM',
            'Armazenamento',
            'Monitores',
            'Periféricos',
            'Redes',
        ];

        foreach ($categories as $name) {
            Category::factory()->create(['name' => $name]);
        }
    }
}
