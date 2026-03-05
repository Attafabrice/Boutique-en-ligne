<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $phones = Category::where('name', 'Téléphones')->first();
        $it = Category::where('name', 'Informatique')->first();
        $home = Category::where('name', 'Électroménager')->first();

        if (!$phones || !$it || !$home) {
            $this->command?->warn('Les catégories de base ne sont pas toutes présentes, exécution ProductSeeder ignorée.');
            return;
        }

        $products = [
            [
                'category_id' => $phones->id,
                'name' => 'Smartphone Android',
                'description' => 'Un smartphone Android moderne avec un excellent rapport qualité/prix.',
                'price' => 199.99,
                'stock' => 20,
            ],
            [
                'category_id' => $phones->id,
                'name' => 'iPhone d’entrée de gamme',
                'description' => 'Un iPhone récent, idéal pour découvrir l’écosystème Apple.',
                'price' => 499.00,
                'stock' => 10,
            ],
            [
                'category_id' => $it->id,
                'name' => 'Ordinateur portable 15"',
                'description' => 'PC portable pour la bureautique et le multimédia.',
                'price' => 799.00,
                'stock' => 8,
            ],
            [
                'category_id' => $it->id,
                'name' => 'Clavier mécanique',
                'description' => 'Clavier mécanique confortable pour la frappe et le gaming.',
                'price' => 89.90,
                'stock' => 30,
            ],
            [
                'category_id' => $home->id,
                'name' => 'Réfrigérateur 300L',
                'description' => 'Réfrigérateur économe en énergie pour la famille.',
                'price' => 599.00,
                'stock' => 5,
            ],
        ];

        foreach ($products as $data) {
            Product::firstOrCreate(
                ['name' => $data['name']],
                $data + [
                    'image' => null,
                    'is_active' => true,
                ]
            );
        }
    }
}

