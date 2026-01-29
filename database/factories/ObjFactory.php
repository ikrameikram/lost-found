<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Obj;
use App\Models\User;

class ObjFactory extends Factory
{
    protected $model = Obj::class;
    public function definition(): array
    {
        return [
            'titre' => $this->faker->words(3, true),
            'description' => $this->faker->paragraph(),
            'location' => $this->faker->city(),
            'date' => $this->faker->date(),
            'type' => $this->faker->randomElement(['trouve', 'perdu']),
            'status' =>$this->faker->randomElement(['actif','resolu','supprime']),
            'user_id' => User::factory(),
        ];
    }
}