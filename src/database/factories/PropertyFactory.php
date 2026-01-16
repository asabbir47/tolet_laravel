<?php

namespace Database\Factories;

use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PropertyFactory extends Factory
{
    protected $model = Property::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => $this->faker->sentence(4),
            'description' => $this->faker->paragraph(),
            'address' => $this->faker->address(),
            'rent_price' => $this->faker->numberBetween(10000, 50000),
            'status' => $this->faker->randomElement(['available', 'rented']),
        ];
    }
}
