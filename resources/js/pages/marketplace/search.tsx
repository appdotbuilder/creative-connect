import React from 'react';
import { Head, Link } from '@inertiajs/react';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
// Using emojis instead of heroicons to avoid dependency
import { AppShell } from '@/components/app-shell';

interface User {
    id: number;
    name: string;
    email: string;
    [key: string]: unknown;
}

interface ServicePackage {
    id: number;
    name: string;
    price: number;
    [key: string]: unknown;
}

interface ProviderProfile {
    id: number;
    business_name: string;
    bio: string;
    location: string;
    rating: number;
    reviews_count: number;
    jobs_completed: number;
    is_verified: boolean;
    user: User;
    packages: ServicePackage[];
    [key: string]: unknown;
}

interface ServiceCategory {
    id: number;
    name: string;
    [key: string]: unknown;
}

interface Props {
    providers: {
        data: ProviderProfile[];
        links: Array<{
            url?: string;
            label: string;
            active: boolean;
        }>;
        meta: {
            total: number;
        };
    };
    categories: ServiceCategory[];
    filters: {
        q?: string;
        category?: string;
        location?: string;
        min_price?: string;
        max_price?: string;
        min_rating?: string;
    };
    [key: string]: unknown;
}

export default function Search({ providers, categories, filters }: Props) {
    return (
        <AppShell>
            <Head title="Search Creative Professionals" />
            
            <div className="py-8">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    {/* Search Header */}
                    <div className="mb-8">
                        <h1 className="text-3xl font-bold text-gray-900 mb-4">
                            Search Results {filters.q && `for "${filters.q}"`}
                        </h1>
                        <p className="text-gray-600">
                            Found {providers.meta.total} creative professionals
                        </p>
                    </div>

                    {/* Filters Bar */}
                    <div className="bg-white rounded-lg shadow-sm border p-6 mb-8">
                        <div className="grid grid-cols-1 md:grid-cols-5 gap-4">
                            <input
                                type="text"
                                placeholder="Search services..."
                                defaultValue={filters.q || ''}
                                className="px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500"
                            />
                            <select
                                defaultValue={filters.category || ''}
                                className="px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500"
                            >
                                <option value="">All Categories</option>
                                {categories.map((category) => (
                                    <option key={category.id} value={category.id}>
                                        {category.name}
                                    </option>
                                ))}
                            </select>
                            <input
                                type="text"
                                placeholder="Location"
                                defaultValue={filters.location || ''}
                                className="px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500"
                            />
                            <select
                                defaultValue={filters.min_rating || ''}
                                className="px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500"
                            >
                                <option value="">Any Rating</option>
                                <option value="4.5">4.5+ Stars</option>
                                <option value="4.0">4.0+ Stars</option>
                                <option value="3.5">3.5+ Stars</option>
                            </select>
                            <Button className="px-6">
                                🔍 Search
                            </Button>
                        </div>
                    </div>

                    {/* Results Grid */}
                    <div className="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-6">
                        {providers.data.map((provider) => (
                            <Card key={provider.id} className="hover:shadow-lg transition-shadow">
                                <CardHeader>
                                    <div className="flex items-center space-x-3 mb-3">
                                        <div className="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                                            <span className="text-purple-600 font-semibold text-lg">
                                                {provider.user.name.charAt(0)}
                                            </span>
                                        </div>
                                        <div>
                                            <CardTitle className="text-lg">{provider.business_name}</CardTitle>
                                            <div className="flex items-center space-x-2">
                                                <div className="flex items-center">
                                                    <span className="text-yellow-400 mr-1">⭐</span>
                                                    <span className="text-sm text-gray-600">
                                                        {provider.rating} ({provider.reviews_count} reviews)
                                                    </span>
                                                </div>
                                                {provider.is_verified && (
                                                    <span className="text-green-500">✅</span>
                                                )}
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div className="flex items-center text-sm text-gray-600 mb-2">
                                        <span className="mr-1">📍</span>
                                        {provider.location}
                                    </div>
                                </CardHeader>

                                <CardContent>
                                    <CardDescription className="line-clamp-3 mb-4">
                                        {provider.bio}
                                    </CardDescription>

                                    <div className="space-y-2 mb-4">
                                        <Badge variant="secondary" className="text-xs">
                                            {provider.jobs_completed} jobs completed
                                        </Badge>
                                    </div>

                                    {/* Package Preview */}
                                    {provider.packages.length > 0 && (
                                        <div className="border-t pt-4">
                                            <div className="flex items-center justify-between">
                                                <span className="text-sm text-gray-600">Starting from</span>
                                                <span className="font-bold text-lg text-gray-900">
                                                    ${Math.min(...provider.packages.map(p => p.price))}
                                                </span>
                                            </div>
                                        </div>
                                    )}
                                </CardContent>

                                <div className="p-6 pt-0">
                                    <Link href={`/providers/${provider.id}`}>
                                        <Button className="w-full">
                                            View Profile & Packages
                                        </Button>
                                    </Link>
                                </div>
                            </Card>
                        ))}
                    </div>

                    {/* Pagination */}
                    {providers.links && (
                        <div className="mt-8 flex justify-center">
                            <div className="flex space-x-2">
                                {providers.links.map((link, index) => (
                                    <Link
                                        key={index}
                                        href={link.url || '#'}
                                        className={`px-4 py-2 rounded-lg ${
                                            link.active
                                                ? 'bg-purple-600 text-white'
                                                : 'bg-white text-gray-700 border hover:bg-gray-50'
                                        }`}
                                        dangerouslySetInnerHTML={{ __html: link.label }}
                                    />
                                ))}
                            </div>
                        </div>
                    )}

                    {/* No Results */}
                    {providers.data.length === 0 && (
                        <div className="text-center py-16">
                            <div className="text-6xl mb-4">🔍</div>
                            <h3 className="text-2xl font-bold text-gray-900 mb-2">No results found</h3>
                            <p className="text-gray-600 mb-8">
                                Try adjusting your search criteria or browse our categories
                            </p>
                            <Link href="/">
                                <Button>Browse All Categories</Button>
                            </Link>
                        </div>
                    )}
                </div>
            </div>
        </AppShell>
    );
}