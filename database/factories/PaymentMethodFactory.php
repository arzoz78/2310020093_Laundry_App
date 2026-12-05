<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentMethodFactory extends Factory
{
    public function definition(): array
    {
        $type = fake()->randomElement(['cash', 'qris', 'transfer', 'ewallet']);

        return [
            'code' => strtoupper(fake()->unique()->bothify('??##')),
            'name' => fake()->words(2, true),
            'type' => $type,
            'is_active' => true,
        ];
    }
}
