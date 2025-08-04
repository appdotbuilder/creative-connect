<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Review>
 */
class ReviewFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'client_id' => User::factory(),
            'provider_id' => User::factory(),
            'rating' => $this->faker->numberBetween(3, 5),
            'comment' => $this->faker->paragraphs(2, true),
            'rating_breakdown' => [
                'communication' => $this->faker->numberBetween(3, 5),
                'quality' => $this->faker->numberBetween(3, 5),
                'timeliness' => $this->faker->numberBetween(3, 5),
                'value' => $this->faker->numberBetween(3, 5),
            ],
            'is_verified' => true,
            'is_public' => true,
            'provider_response' => $this->faker->boolean(30) ? $this->faker->paragraph() : null,
            'provider_responded_at' => $this->faker->boolean(30) ? $this->faker->dateTimeThisMonth() : null,
        ];
    }
}