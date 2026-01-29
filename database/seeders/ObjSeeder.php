<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Obj;

class ObjSeeder extends Seeder
{
    public function run(): void
    {
        // On récupère uniquement les utilisateurs dont le rôle est 'user'
        $regularUsers = User::where('role', 'user')->get();

        // On crée 2 objets pour chaque utilisateur standard
        foreach ($regularUsers as $user) {
            Obj::factory(2)->create([
                'user_id' => $user->id,//force la factory à utiliser l'ID de l'utilisateur actuel
            ]);
        }
    }
}
