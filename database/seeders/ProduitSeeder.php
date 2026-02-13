<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Produit;

class ProduitSeeder extends Seeder
{
    public function run(): void
    {
        Produit::truncate(); // يمسح أي بيانات قديمة قبل إضافة جديدة

        Produit::create([
            'name' => 'Vis Bois',
            'stock' => 100,
            'price' => 0.50,
            'image' => 'visbois.webp',
        ]);

        Produit::create([
            'name' => 'Boulons Hexagonaux',
            'stock' => 50,
            'price' => 1.20,
            'image' => 'boulon.webp',
        ]);

        Produit::create([
            'name' => 'Rivets Pop',
            'stock' => 200,
            'price' => 0.30,
            'image' => 'rivets.webp',
        ]);
    }
}
