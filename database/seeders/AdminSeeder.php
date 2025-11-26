<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        // Supprimer les anciens admins
        User::where('email', 'donaagbenu2000@gmail.com')->delete();
        User::where('email', 'herve0391@gmail.com')->delete();
        
        // Créer le nouvel admin
        User::create([
            'name' => 'Admin Principal',
            'email' => 'admin@agence.com',
            'password' => Hash::make('Admin123456'),
            'email_verified_at' => now(),
            'role' => 'admin'
        ]);
        
        echo "Admin créé avec succès!\n";
        echo "Email: admin@agence.com\n";
        echo "Mot de passe: Admin123456\n";
    }
}
