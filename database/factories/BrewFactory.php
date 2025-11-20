<?php

namespace Database\Factories;

use App\Models\Brew;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Brew>
 */
class BrewFactory extends Factory
{
    protected $model = Brew::class;

    public function definition(): array
    {
        $title = $this->faker->unique()->words(3, true);

        return [
            'user_id' => User::factory(),
            'category_id' => Category::factory(),
            'title' => Str::title($title),
            'slug' => Str::slug($title),
            'description' => $this->faker->paragraph(),
            'price' => $this->faker->randomFloat(2, 4, 30),
            'stock' => $this->faker->numberBetween(5, 50),
            'image_url' => 'https://placehold.co/600x400?text=' . urlencode(Str::headline($title)),
            'featured' => $this->faker->boolean(20),
        ];
    }
}
