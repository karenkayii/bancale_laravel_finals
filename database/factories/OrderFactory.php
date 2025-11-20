<?php

namespace Database\Factories;

use App\Models\Brew;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
 */
class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        $quantity = $this->faker->numberBetween(1, 5);

        return [
            'user_id' => User::factory(),
            'brew_id' => Brew::factory(),
            'quantity' => $quantity,
            'total' => function (array $attributes) use ($quantity) {
                $brew = Brew::find($attributes['brew_id']);

                return $brew ? $brew->price * $quantity : 0;
            },
            'status' => $this->faker->randomElement(['pending', 'confirmed', 'cancelled']),
        ];
    }
}
