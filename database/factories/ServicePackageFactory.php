<?php

namespace Database\Factories;

use App\Models\ProviderProfile;
use App\Models\ServiceCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ServicePackage>
 */
class ServicePackageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'provider_id' => ProviderProfile::factory(),
            'category_id' => ServiceCategory::factory(),
            'name' => $this->faker->words(3, true),
            'description' => $this->faker->paragraphs(2, true),
            'price' => $this->faker->randomFloat(2, 100, 5000),
            'duration_hours' => $this->faker->numberBetween(1, 24),
            'deliverables_count' => $this->faker->numberBetween(1, 100),
            'includes' => $this->faker->sentence(),
            'excludes' => $this->faker->sentence(),
            'revision_limit' => $this->faker->numberBetween(1, 5),
            'delivery_days' => $this->faker->numberBetween(1, 30),
            'add_ons' => [
                'Rush Delivery' => 100,
                'Extra Revisions' => 50,
            ],
            'is_active' => true,
        ];
    }
}