<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ProviderProfile>
 */
class ProviderProfileFactory extends Factory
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
            'business_name' => $this->faker->company(),
            'bio' => $this->faker->paragraphs(3, true),
            'specializations' => $this->faker->randomElements(['Photography', 'Videography', 'Graphic Design', 'Web Design'], random_int(1, 3)),
            'location' => $this->faker->city() . ', ' . $this->faker->randomElement(['CA', 'NY', 'TX', 'FL', 'IL']),
            'hourly_rate' => $this->faker->randomFloat(2, 50, 300),
            'years_experience' => $this->faker->numberBetween(1, 15),
            'equipment' => $this->faker->randomElements(['Camera', 'Lighting', 'Computer', 'Software'], random_int(1, 4)),
            'portfolio_images' => [
                $this->faker->imageUrl(800, 600, 'photography'),
                $this->faker->imageUrl(800, 600, 'business'),
            ],
            'website' => $this->faker->url(),
            'instagram' => '@' . $this->faker->userName(),
            'portfolio_url' => $this->faker->url(),
            'rating' => $this->faker->randomFloat(2, 3.0, 5.0),
            'reviews_count' => $this->faker->numberBetween(0, 200),
            'jobs_completed' => $this->faker->numberBetween(0, 300),
            'response_rate' => $this->faker->randomFloat(2, 80, 100),
            'response_time' => $this->faker->randomElement(['within 1 hour', 'within 2 hours', 'within 4 hours', 'within 1 day']),
            'is_verified' => $this->faker->boolean(80),
            'is_available' => $this->faker->boolean(90),
            'status' => $this->faker->randomElement(['pending', 'approved', 'rejected']),
        ];
    }
}