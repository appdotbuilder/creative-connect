<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserRole;
use App\Models\ProviderProfile;
use App\Models\ServicePackage;
use App\Models\ServiceCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SampleProvidersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $providers = [
            [
                'user' => [
                    'name' => 'Sarah Johnson',
                    'email' => 'sarah@example.com',
                    'password' => Hash::make('password'),
                ],
                'profile' => [
                    'business_name' => 'Sarah Johnson Photography',
                    'bio' => 'Award-winning wedding and portrait photographer with 8 years of experience. Specializing in natural light photography and candid moments.',
                    'specializations' => ['Wedding Photography', 'Portrait Photography', 'Event Photography'],
                    'location' => 'Los Angeles, CA',
                    'hourly_rate' => 150.00,
                    'years_experience' => 8,
                    'equipment' => ['Canon EOS R5', 'Sony A7R IV', 'Professional Lighting Kit'],
                    'portfolio_images' => [
                        'https://images.unsplash.com/photo-1511285560929-80b456fea0bc',
                        'https://images.unsplash.com/photo-1469371670807-013ccf25f16a',
                    ],
                    'website' => 'https://sarahjohnsonphoto.com',
                    'instagram' => '@sarahjohnsonphoto',
                    'rating' => 4.9,
                    'reviews_count' => 127,
                    'jobs_completed' => 203,
                    'response_rate' => 98.5,
                    'response_time' => 'within 1 hour',
                    'is_verified' => true,
                    'is_available' => true,
                    'status' => 'approved',
                ],
                'packages' => [
                    [
                        'category' => 'Photography',
                        'name' => 'Wedding Photography Package',
                        'description' => 'Complete wedding day coverage with edited photos and online gallery',
                        'price' => 2500.00,
                        'duration_hours' => 8,
                        'deliverables_count' => 500,
                        'includes' => 'Full day coverage, online gallery, 50 edited high-res photos, engagement session',
                        'excludes' => 'Additional prints and albums',
                        'revision_limit' => 2,
                        'delivery_days' => 14,
                    ],
                    [
                        'category' => 'Photography',
                        'name' => 'Portrait Session',
                        'description' => 'Professional portrait session for individuals or families',
                        'price' => 300.00,
                        'duration_hours' => 2,
                        'deliverables_count' => 25,
                        'includes' => '2-hour session, 25 edited photos, online gallery',
                        'excludes' => 'Additional editing beyond basic retouching',
                        'revision_limit' => 1,
                        'delivery_days' => 7,
                    ],
                ],
            ],
            [
                'user' => [
                    'name' => 'Michael Chen',
                    'email' => 'michael@example.com',
                    'password' => Hash::make('password'),
                ],
                'profile' => [
                    'business_name' => 'Chen Cinematography',
                    'bio' => 'Professional videographer specializing in corporate videos, commercials, and documentaries. Creating compelling visual stories for 6 years.',
                    'specializations' => ['Corporate Videos', 'Commercials', 'Documentaries', 'Event Videography'],
                    'location' => 'New York, NY',
                    'hourly_rate' => 200.00,
                    'years_experience' => 6,
                    'equipment' => ['RED Camera', 'Drone', 'Professional Audio Equipment', 'Color Grading Suite'],
                    'portfolio_images' => [
                        'https://images.unsplash.com/photo-1492619375914-88005aa9e8fb',
                        'https://images.unsplash.com/photo-1536240478700-b869070f9279',
                    ],
                    'website' => 'https://chencinematography.com',
                    'instagram' => '@chencinema',
                    'rating' => 4.8,
                    'reviews_count' => 89,
                    'jobs_completed' => 156,
                    'response_rate' => 95.2,
                    'response_time' => 'within 2 hours',
                    'is_verified' => true,
                    'is_available' => true,
                    'status' => 'approved',
                ],
                'packages' => [
                    [
                        'category' => 'Videography',
                        'name' => 'Corporate Video Production',
                        'description' => 'Professional corporate video with scripting, filming, and post-production',
                        'price' => 3500.00,
                        'duration_hours' => 12,
                        'deliverables_count' => 1,
                        'includes' => 'Concept development, filming, editing, color grading, final video in multiple formats',
                        'excludes' => 'Voice-over talent, music licensing',
                        'revision_limit' => 3,
                        'delivery_days' => 21,
                    ],
                ],
            ],
            [
                'user' => [
                    'name' => 'Emma Rodriguez',
                    'email' => 'emma@example.com',
                    'password' => Hash::make('password'),
                ],
                'profile' => [
                    'business_name' => 'Rodriguez Design Studio',
                    'bio' => 'Creative graphic designer with expertise in branding, logo design, and marketing materials. Helping businesses stand out for 5 years.',
                    'specializations' => ['Logo Design', 'Branding', 'Marketing Materials', 'Web Graphics'],
                    'location' => 'Austin, TX',
                    'hourly_rate' => 85.00,
                    'years_experience' => 5,
                    'equipment' => ['Adobe Creative Suite', 'Wacom Tablet', 'High-res Monitor'],
                    'portfolio_images' => [
                        'https://images.unsplash.com/photo-1561070791-2526d30994b5',
                        'https://images.unsplash.com/photo-1572044162444-ad60f128bdea',
                    ],
                    'website' => 'https://rodriguezdesign.com',
                    'instagram' => '@rodriguezdesign',
                    'rating' => 4.7,
                    'reviews_count' => 156,
                    'jobs_completed' => 289,
                    'response_rate' => 92.8,
                    'response_time' => 'within 4 hours',
                    'is_verified' => true,
                    'is_available' => true,
                    'status' => 'approved',
                ],
                'packages' => [
                    [
                        'category' => 'Graphic Design',
                        'name' => 'Logo Design Package',
                        'description' => 'Complete logo design with multiple concepts and revisions',
                        'price' => 450.00,
                        'duration_hours' => 8,
                        'deliverables_count' => 1,
                        'includes' => '3 initial concepts, unlimited revisions, final files in all formats',
                        'excludes' => 'Trademark registration, business card design',
                        'revision_limit' => 999,
                        'delivery_days' => 7,
                    ],
                    [
                        'category' => 'Graphic Design',
                        'name' => 'Brand Identity Package',
                        'description' => 'Complete brand identity including logo, colors, fonts, and guidelines',
                        'price' => 1200.00,
                        'duration_hours' => 20,
                        'deliverables_count' => 1,
                        'includes' => 'Logo design, color palette, typography, brand guidelines, business cards',
                        'excludes' => 'Website design, social media templates',
                        'revision_limit' => 5,
                        'delivery_days' => 14,
                    ],
                ],
            ],
        ];

        foreach ($providers as $providerData) {
            // Create user
            $user = User::create($providerData['user']);
            
            // Assign provider role
            UserRole::create([
                'user_id' => $user->id,
                'role' => 'provider',
            ]);

            // Create provider profile
            $profile = ProviderProfile::create(array_merge(
                $providerData['profile'],
                ['user_id' => $user->id]
            ));

            // Create packages
            foreach ($providerData['packages'] as $packageData) {
                $category = ServiceCategory::where('name', $packageData['category'])->first();
                
                ServicePackage::create(array_merge(
                    $packageData,
                    [
                        'provider_id' => $profile->id,
                        'category_id' => $category->id,
                    ]
                ));
            }
        }
    }
}