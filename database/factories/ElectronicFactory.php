<?php

namespace Database\Factories;

use App\Models\Electronic;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Electronic>
 */
class ElectronicFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_barang' => fake()->word(),
            'brand' => fake()->company(),
            'stok' => fake()->numberBetween(1, 100),
            'harga' => fake()->numberBetween(10000, 500000),
        ];
    }
}
