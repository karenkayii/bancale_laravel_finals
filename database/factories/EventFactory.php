<?php

namespace Database\Factories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Event>
 */
class EventFactory extends Factory
{
    protected $model = Event::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(3),
            'location' => $this->faker->city(),
            'date' => $this->faker->dateTimeBetween('now', '+90 days')->format('Y-m-d'),
            'description' => $this->faker->paragraph(),
        ];
    }
}
