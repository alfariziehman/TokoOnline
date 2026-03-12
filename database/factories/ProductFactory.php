<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\product>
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
        $products = [
            'Kemeja Flanel Pria',
            'Kaos Polos Cotton Combed',
            'Celana Jeans Slim Fit',
            'Jaket Bomber Navy',
            'Dress Floral Wanita',
            'Rok Plisket Panjang',
            'Blouse Korea Style',
            'Sweater Hoodie Oversize',
            'Kemeja Batik Modern',
            'Celana Chino Cream'
        ];

        $types = ['Atasan', 'Bawahan', 'Outer', 'Dress'];
        $categories = ['Pria', 'Wanita', 'Unisex'];

        return [
            'sku'                   => Str::random(10),
            'nama_product'          => fake()->randomElement($products),
            'type'                  => fake()->randomElement($types),
            'kategory'              => fake()->randomElement($categories),
            'harga'                 => fake()->numberBetween(50000, 500000),
            'quantity'              => fake()->numberBetween(10, 100),
            'discount'              => fake()->numberBetween(0, 20) / 100,
            'is_active'             => 1,
            'foto'                  => 'default.png', // Using default image as placeholder
        ];
    }
}
