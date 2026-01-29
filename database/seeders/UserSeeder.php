<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // admin fix pour l'utiliser au test
        User::factory()->admin()->create([
            'name' => 'Admin Test',
            'email' => 'admin@exemple.com',
            'password' => bcrypt('password'), 
        ]);
        // trois admin seed
        User::factory(3)->admin()->create();
        // 20 utilisateurs
        User::factory(20)->create();

    }
}
