<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Client>
 */
class ClientFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->company,
            'rfc' => strtoupper($this->faker->bothify('???#########')),
            'catalog_activity_id' => rand(1, 5), // Asumiendo que ya existen registros en esa tabla
        ];
    }
}
