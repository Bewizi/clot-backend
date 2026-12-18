<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->name,
            'category' => $this->faker->randomElement(['Hoodies', 'Shorts', 'Shoes','Bag','Accessories']),
            'image' => $this->faker->imageUrl(),
            'gender' => $this->faker->randomElement(['male', 'female']),
            'description' => $this->faker->paragraph,
            'price' => $this->faker->randomFloat(2, 10, 1000),
            'status' => $this->faker->randomElement(['newIn', 'topSelling']),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
