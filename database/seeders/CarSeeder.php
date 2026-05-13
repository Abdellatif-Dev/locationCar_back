<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Car;
use App\Models\Image;

class CarSeeder extends Seeder
{
    public function run(): void
    {
        $car1 = Car::create([
            'marque' => 'Range Rover',
            'modele' => 'Evoque',
            'annee' => 2024,
            'matricule' => '1234-A-1',
            'prix_par_jour' => 1500.00,
            'carburant' => 'diesel',
            'transmission' => 'automatique',
            'places' => 5,
            'description' => 'Luxury SUV perfect for exploring Morocco in style and comfort.',
            'statut' => 'disponible',
        ]);

        Image::create([
            'car_id' => $car1->id,
            'image_path' => 'car/luxury_suv.png',
            'is_primary' => true,
        ]);

        $car2 = Car::create([
            'marque' => 'Dacia',
            'modele' => 'Logan',
            'annee' => 2023,
            'matricule' => '5678-B-6',
            'prix_par_jour' => 300.00,
            'carburant' => 'diesel',
            'transmission' => 'manuelle',
            'places' => 5,
            'description' => 'Economical and reliable choice for city and long trips.',
            'statut' => 'disponible',
        ]);

        Image::create([
            'car_id' => $car2->id,
            'image_path' => 'car/luxury_suv.png', // Using same placeholder image
            'is_primary' => true,
        ]);
    }
}
