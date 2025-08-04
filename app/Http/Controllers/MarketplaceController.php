<?php

namespace App\Http\Controllers;

use App\Models\ServiceCategory;
use App\Models\ProviderProfile;
use App\Models\ServicePackage;
use Illuminate\Http\Request;
use Inertia\Inertia;

class MarketplaceController extends Controller
{
    /**
     * Display the marketplace homepage.
     */
    public function index()
    {
        $categories = ServiceCategory::where('is_active', true)
            ->withCount('packages')
            ->get();

        $featuredProviders = ProviderProfile::with(['user', 'packages'])
            ->where('is_verified', true)
            ->where('is_available', true)
            ->where('status', 'approved')
            ->orderBy('rating', 'desc')
            ->limit(8)
            ->get();

        $recentPackages = ServicePackage::with(['provider.user', 'category'])
            ->active()
            ->whereHas('provider', function ($query) {
                $query->where('is_verified', true)
                      ->where('is_available', true)
                      ->where('status', 'approved');
            })
            ->latest()
            ->limit(12)
            ->get();

        return Inertia::render('welcome', [
            'categories' => $categories,
            'featuredProviders' => $featuredProviders,
            'recentPackages' => $recentPackages,
        ]);
    }


}