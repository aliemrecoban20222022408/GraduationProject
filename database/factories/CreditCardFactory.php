<?php

namespace Database\Factories;

use App\Models\CreditCard;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CreditCard>
 */
class CreditCardFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'order_id' => null,
            'card_number' => fake()->numerify('################'),
            'card_holder_name' => fake()->name(),
            'expiration_date' => fake()->numerify('0#/2#'),
            'cvv' => fake()->numerify('###'),
        ];
    }
}
