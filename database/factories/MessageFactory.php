<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Message>
 */
class MessageFactory extends Factory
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
            'sender_id' => User::factory(),
            'recipient_id' => User::factory(),
            'content' => $this->faker->paragraphs(random_int(1, 3), true),
            'attachments' => $this->faker->boolean(20) ? [
                ['name' => 'document.pdf', 'url' => $this->faker->url()],
            ] : null,
            'is_read' => $this->faker->boolean(70),
            'type' => $this->faker->randomElement(['text', 'offer', 'revision_request', 'delivery']),
            'metadata' => $this->faker->boolean(30) ? ['key' => 'value'] : null,
        ];
    }
}