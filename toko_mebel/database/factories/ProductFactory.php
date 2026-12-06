<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama' => fake()->unique()->words(3, true),
            'deskripsi' => fake()->sentence(),
            'dimensi' => '120 × 60 × 75 cm',
            'jenis_kayu' => fake()->randomElement(['Jati', 'Mahoni', 'Pinus']),
            'berat' => fake()->randomFloat(2, 4, 45),
            'harga' => fake()->numberBetween(100000, 5000000),
            'stok' => fake()->numberBetween(1, 25),
            'gambar' => null,
            'kategori_id' => Category::factory(),
        ];
    }
}
