<?php

namespace App\Http\Controllers;

use App\Models\ServiceCategory;
use App\Models\ProviderProfile;
use Illuminate\Http\Request;
use Inertia\Inertia;

class SearchController extends Controller
{
    /**
     * Display search results.
     */
    public function index(Request $request)
    {
        $query = $request->get('q');
        $category = $request->get('category');
        $location = $request->get('location');
        $minPrice = $request->get('min_price');
        $maxPrice = $request->get('max_price');
        $minRating = $request->get('min_rating', 0);

        $providers = ProviderProfile::with(['user', 'packages'])
            ->where('is_verified', true)
            ->where('is_available', true)
            ->where('status', 'approved')
            ->when($query, function ($q) use ($query) {
                $q->where('business_name', 'like', "%{$query}%")
                  ->orWhere('bio', 'like', "%{$query}%")
                  ->orWhereJsonContains('specializations', $query);
            })
            ->when($location, function ($q) use ($location) {
                $q->where('location', 'like', "%{$location}%");
            })
            ->when($minRating, function ($q) use ($minRating) {
                $q->where('rating', '>=', $minRating);
            })
            ->when($category, function ($q) use ($category) {
                $q->whereHas('packages', function ($packageQuery) use ($category) {
                    $packageQuery->where('category_id', $category);
                });
            })
            ->orderBy('rating', 'desc')
            ->paginate(12);

        $categories = ServiceCategory::where('is_active', true)->get();

        return Inertia::render('marketplace/search', [
            'providers' => $providers,
            'categories' => $categories,
            'filters' => $request->only(['q', 'category', 'location', 'min_price', 'max_price', 'min_rating']),
        ]);
    }
}