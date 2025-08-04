<?php

namespace App\Http\Controllers;

use App\Models\ProviderProfile;
use Inertia\Inertia;

class ProviderController extends Controller
{
    /**
     * Display the specified provider.
     */
    public function show(ProviderProfile $provider)
    {
        $provider->load([
            'user',
            'packages.category',
            'reviews' => function ($query) {
                $query->where('is_public', true)
                      ->where('is_verified', true)
                      ->latest()
                      ->limit(10);
            },
            'reviews.client'
        ]);

        return Inertia::render('marketplace/provider', [
            'provider' => $provider,
        ]);
    }
}