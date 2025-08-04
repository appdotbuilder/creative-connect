<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\ServicePackage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $totalAmount = $this->faker->randomFloat(2, 100, 5000);
        $platformFee = $totalAmount * 0.05; // 5% platform fee
        $providerAmount = $totalAmount - $platformFee;

        return [
            'order_number' => 'ORD-' . strtoupper($this->faker->bothify('??###??')),
            'client_id' => User::factory(),
            'provider_id' => User::factory(),
            'package_id' => ServicePackage::factory(),
            'title' => $this->faker->sentence(),
            'requirements' => $this->faker->paragraphs(2, true),
            'total_amount' => $totalAmount,
            'platform_fee' => $platformFee,
            'provider_amount' => $providerAmount,
            'event_date' => $this->faker->dateTimeBetween('now', '+6 months'),
            'event_location' => $this->faker->address(),
            'custom_requirements' => ['Special requests' => $this->faker->sentence()],
            'status' => $this->faker->randomElement(['pending', 'accepted', 'in_progress', 'delivered', 'completed']),
            'payment_status' => $this->faker->randomElement(['pending', 'paid', 'released']),
            'due_date' => $this->faker->dateTimeBetween('+1 week', '+2 months'),
        ];
    }
}