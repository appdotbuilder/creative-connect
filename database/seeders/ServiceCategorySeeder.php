<?php

namespace Database\Seeders;

use App\Models\ServiceCategory;
use Illuminate\Database\Seeder;

class ServiceCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Photography',
                'slug' => 'photography',
                'description' => 'Professional photography services for events, portraits, products, and more',
                'icon' => 'camera',
                'is_active' => true,
            ],
            [
                'name' => 'Videography',
                'slug' => 'videography',
                'description' => 'Video production, editing, and cinematography services',
                'icon' => 'video',
                'is_active' => true,
            ],
            [
                'name' => 'Graphic Design',
                'slug' => 'graphic-design',
                'description' => 'Logo design, branding, marketing materials, and visual content',
                'icon' => 'palette',
                'is_active' => true,
            ],
            [
                'name' => 'Digital Art',
                'slug' => 'digital-art',
                'description' => 'Illustrations, concept art, character design, and digital paintings',
                'icon' => 'sparkles',
                'is_active' => true,
            ],
            [
                'name' => 'Animation',
                'slug' => 'animation',
                'description' => '2D/3D animation, motion graphics, and visual effects',
                'icon' => 'film',
                'is_active' => true,
            ],
            [
                'name' => 'Web Design',
                'slug' => 'web-design',
                'description' => 'Website design, UI/UX design, and digital experiences',
                'icon' => 'desktop',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            ServiceCategory::create($category);
        }
    }
}