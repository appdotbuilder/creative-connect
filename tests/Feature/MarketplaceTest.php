<?php

namespace Tests\Feature;

use App\Models\ServiceCategory;
use App\Models\ProviderProfile;
use App\Models\ServicePackage;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MarketplaceTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test the marketplace homepage loads correctly.
     */
    public function test_marketplace_homepage_loads(): void
    {
        // Create test data
        $category = ServiceCategory::factory()->create([
            'name' => 'Photography',
            'is_active' => true,
        ]);

        $user = User::factory()->create();
        UserRole::factory()->create([
            'user_id' => $user->id,
            'role' => 'provider',
        ]);

        $provider = ProviderProfile::factory()->create([
            'user_id' => $user->id,
            'is_verified' => true,
            'is_available' => true,
            'status' => 'approved',
        ]);

        ServicePackage::factory()->create([
            'provider_id' => $provider->id,
            'category_id' => $category->id,
            'is_active' => true,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => 
            $page->component('welcome')
                ->has('categories')
                ->has('featuredProviders')
                ->has('recentPackages')
        );
    }

    /**
     * Test the marketplace search functionality.
     */
    public function test_marketplace_search(): void
    {
        $category = ServiceCategory::factory()->create(['name' => 'Photography']);
        $user = User::factory()->create();
        
        $provider = ProviderProfile::factory()->create([
            'user_id' => $user->id,
            'business_name' => 'Test Photography Studio',
            'location' => 'Los Angeles, CA',
            'is_verified' => true,
            'is_available' => true,
            'status' => 'approved',
        ]);

        ServicePackage::factory()->create([
            'provider_id' => $provider->id,
            'category_id' => $category->id,
        ]);

        $response = $this->get('/search?q=photography&location=Los Angeles');

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => 
            $page->component('marketplace/search')
                ->has('providers')
                ->has('categories')
                ->has('filters')
        );
    }

    /**
     * Test provider profile page.
     */
    public function test_provider_profile_page(): void
    {
        $user = User::factory()->create();
        $provider = ProviderProfile::factory()->create([
            'user_id' => $user->id,
            'status' => 'approved',
        ]);

        $response = $this->get("/providers/{$provider->id}");

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => 
            $page->component('marketplace/provider')
                ->has('provider')
        );
    }
}