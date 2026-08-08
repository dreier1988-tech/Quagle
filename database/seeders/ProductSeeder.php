<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::insert([

            [
                'name' => 'Pokémon Booster',
                'slug' => 'pokemon-booster',
                'description' => 'Scarlet & Violet',
                'category' => 'Pokemon',
                'price' => 5.49,
                'stock' => 50,
                'image' => 'pokemon.jpg',
                'featured' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'One Piece OP-11',
                'slug' => 'one-piece-op11',
                'description' => 'A Fist of Divine Speed',
                'category' => 'One Piece',
                'price' => 6.49,
                'stock' => 30,
                'image' => 'onepiece.jpg',
                'featured' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'Yu-Gi-Oh! Booster',
                'slug' => 'yugioh-booster',
                'description' => 'Alliance Insight',
                'category' => 'Yu-Gi-Oh!',
                'price' => 4.99,
                'stock' => 40,
                'image' => 'yugioh.jpg',
                'featured' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'Lorcana Booster',
                'slug' => 'lorcana-booster',
                'description' => 'Azurite Sea',
                'category' => 'Lorcana',
                'price' => 6.99,
                'stock' => 25,
                'image' => 'lorcana.jpg',
                'featured' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]

        ]);
    }
}