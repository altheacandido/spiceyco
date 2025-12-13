<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->words(2, true) . ' Figurine',
            'sku' => strtoupper($this->faker->bothify('PROD-###??')),
            'current_price' => $this->faker->randomFloat(2, 100, 500),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
