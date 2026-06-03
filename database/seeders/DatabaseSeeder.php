<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Vehicle;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Création de l'Admin
        User::factory()->create([
            'name' => 'Admin AutoDrive',
            'email' => 'admin@autodrive.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Création des Catégories
        $suv = Category::create(['nom' => 'SUV', 'slug' => 'suv', 'description' => 'Véhicules utilitaires sport']);
        $berline = Category::create(['nom' => 'Berline', 'slug' => 'berline', 'description' => 'Voitures familiales confortables']);

        // Création des Véhicules de test
        Vehicle::create([
            'category_id' => $suv->id,
            'marque' => 'Toyota',
            'modele' => 'RAV4',
            'annee' => 2023,
            'immatriculation' => 'AB-123-CD',
            'prix_vente' => 35000,
            'prix_location' => 80,
            'statut' => 'disponible',
            'est_neuf' => true,
            'image_principale' => 'https://images.unsplash.com/photo-1621007947382-bb3c3994e3fd?auto=format&fit=crop&w=800&q=80',
        ]);

        Vehicle::create([
            'category_id' => $berline->id,
            'marque' => 'Peugeot',
            'modele' => '508',
            'annee' => 2022,
            'immatriculation' => 'EF-456-GH',
            'prix_vente' => 28000,
            'prix_location' => 60,
            'statut' => 'disponible',
            'est_neuf' => false,
            'image_principale' => 'https://images.unsplash.com/photo-1616423641402-8097063462f4?auto=format&fit=crop&w=800&q=80',
        ]);
        
        Vehicle::create([
            'category_id' => $suv->id,
            'marque' => 'Mercedes',
            'modele' => 'GLC',
            'annee' => 2024,
            'immatriculation' => 'IJ-789-KL',
            'prix_vente' => 55000,
            'prix_location' => 120,
            'statut' => 'disponible',
            'est_neuf' => true,
            'image_principale' => 'https://images.unsplash.com/photo-1605559424843-9e4c228bf1c2?auto=format&fit=crop&w=800&q=80',
        ]);
    }
}
