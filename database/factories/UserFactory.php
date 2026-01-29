<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
class UserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', // password
            'remember_token' => Str::random(10),
            'role' => 'user',
        ];
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    //
    public function admin(): static //elle renvoie la Factory elle-même
    {
        return $this->state(fn (array $attributes) => [ 
            /* Prends les valeurs par défaut de definition(), 
            mais écrase celles que je vais te donner maintenant*/
            /* fn ... => [...] : C'est une "fonction fléchée" (Arrow Function) en PHP. 
            Elle retourne simplement un tableau avec les modifications. */
            'role' => 'admin',
        ]);
    }
}