<?php

namespace Database\Seeders;

use App\Models\Categorie;
use Illuminate\Database\Seeder;

class CategorieSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['nom' => 'Électronique', 'description' => 'Appareils électroniques, gadgets et accessoires'],
            ['nom' => 'Informatique', 'description' => 'Ordinateurs, composants et périphériques'],
            ['nom' => 'Téléphones', 'description' => 'Smartphones et accessoires mobiles'],
            ['nom' => 'Vêtements', 'description' => 'Mode homme, femme et enfant'],
            ['nom' => 'Maison & Jardin', 'description' => 'Meubles, décoration et articles de jardin'],
            ['nom' => 'Sports', 'description' => 'Équipements et accessoires sportifs'],
            ['nom' => 'Véhicules', 'description' => 'Voitures, motos et pièces détachées'],
            ['nom' => 'Art & Collection', 'description' => 'Œuvres d\'art, antiquités et objets de collection'],
        ];

        foreach ($categories as $cat) {
            Categorie::firstOrCreate(['nom' => $cat['nom']], $cat);
        }
    }
}
