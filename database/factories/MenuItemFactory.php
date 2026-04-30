<?php

namespace Database\Factories;

use App\Models\MenuItem;
use Illuminate\Database\Eloquent\Factories\Factory;

class MenuItemFactory extends Factory
{
    protected $model = MenuItem::class;

    public function definition()
    {
        return [
            'name' => $this->faker->word(),
            'description' => $this->faker->sentence(),
            'price' => $this->faker->numberBetween(10000, 100000),
            'preparation_time' => $this->faker->numberBetween(5, 30),
            'stock' => $this->faker->numberBetween(0, 100),
            'category_id' => 1, // pastikan kategori id 1 ada
            'image_url' => null,
            'is_available' => true,
        ];
    }
}
