<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Téléphones',
                'description' => 'Smartphones et téléphones mobiles.',
            ],
            [
                'name' => 'Informatique',
                'description' => 'Ordinateurs, accessoires et périphériques.',
            ],
            [
                'name' => 'Électroménager',
                'description' => 'Appareils pour la maison.',
            ],
        ];

        foreach ($categories as $data) {
            Category::firstOrCreate(['name' => $data['name']], $data);
        }
    }
}

