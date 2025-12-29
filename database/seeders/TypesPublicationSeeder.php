<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\TypesPublication;

class TypesPublicationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            ['nom' => 'Article', 'description' => 'Article scientifique publié dans une revue'],
            ['nom' => 'Conférence', 'description' => 'Communication présentée lors d\'une conférence'],
            ['nom' => 'Thèse', 'description' => 'Thèse de doctorat'],
            ['nom' => 'Livre', 'description' => 'Ouvrage scientifique'],
            ['nom' => 'Rapport', 'description' => 'Rapport de recherche'],
        ];

        foreach ($types as $type) {
            TypesPublication::firstOrCreate(
                ['nom' => $type['nom']],
                $type
            );
        }
    }
}

