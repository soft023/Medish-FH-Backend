<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Order;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
 */
class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        return [
            'customer_name' => $this->faker->name(),
            'fabric_type' => $this->faker->randomElement(['Ankara', 'Lace', 'Fabric', 'Cotton', 'Brocade']),
            'style' => $this->faker->randomElement(['Bridal', 'Corset', 'Agbada', 'Skirt & Blouse', 'Trouser']),
            'start_date' => $this->faker->date(),
            'expected_pickup_date' => $this->faker->date(),
            'cost_of_sewing' => $this->faker->numberBetween(15000, 50000),
            'amount_charged' => $this->faker->numberBetween(20000, 80000),
        ];
    }
}
