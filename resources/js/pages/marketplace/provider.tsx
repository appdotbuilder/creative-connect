import React from 'react';
import { Head } from '@inertiajs/react';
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

interface ServiceCategory {
    id: number;
    name: string;
    [key: string]: unknown;
}

interface ServicePackage {
    id: number;
    name: string;
    description: string;
    price: number;
    duration_hours: number;
    deliverables_count: number;
    includes: string;
    revision_limit: number;
    delivery_days: number;
    category: ServiceCategory;
    [key: string]: unknown;
}

interface Review {
    id: number;
    rating: number;
    comment: string;
    created_at: string;
    client: User;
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
    years_experience: number;
    specializations: string[];
    equipment: string[];
    portfolio_images: string[];
    website?: string;
    instagram?: string;
    response_time?: string;
    is_verified: boolean;
    is_available: boolean;
    user: User;
    packages: ServicePackage[];
    reviews: Review[];
    [key: string]: unknown;
}

interface Props {
    provider: ProviderProfile;
    [key: string]: unknown;
}

export default function Provider({ provider }: Props) {
    return (
        <AppShell>
            <Head title={`${provider.business_name} - Creative Professional`} />
            
            <div className="py-8">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    {/* Provider Header */}
                    <div className="bg-white rounded-lg shadow-sm border p-8 mb-8">
                        <div className="flex flex-col lg:flex-row gap-8">
                            {/* Left Column - Profile Info */}
                            <div className="lg:w-1/3">
                                <div className="text-center mb-6">
                                    <div className="w-24 h-24 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <span className="text-purple-600 font-bold text-3xl">
                                            {provider.user.name.charAt(0)}
                                        </span>
                                    </div>
                                    <h1 className="text-2xl font-bold text-gray-900 mb-2">
                                        {provider.business_name}
                                    </h1>
                                    <div className="flex items-center justify-center space-x-2 mb-4">
                                        <div className="flex items-center">
                                            <span className="text-yellow-400 mr-1">⭐</span>
                                            <span className="font-semibold">{provider.rating}</span>
                                            <span className="text-gray-600 ml-1">
                                                ({provider.reviews_count} reviews)
                                            </span>
                                        </div>
                                        {provider.is_verified && (
                                            <Badge variant="secondary" className="flex items-center">
                                                <span className="mr-1">✅</span>
                                                Verified
                                            </Badge>
                                        )}
                                    </div>
                                    <div className="flex items-center justify-center text-gray-600 mb-4">
                                        <span className="mr-1">📍</span>
                                        {provider.location}
                                    </div>
                                </div>

                                {/* Quick Stats */}
                                <div className="grid grid-cols-2 gap-4 mb-6">
                                    <div className="text-center p-3 bg-gray-50 rounded-lg">
                                        <div className="font-bold text-lg text-gray-900">{provider.jobs_completed}</div>
                                        <div className="text-sm text-gray-600">Jobs Completed</div>
                                    </div>
                                    <div className="text-center p-3 bg-gray-50 rounded-lg">
                                        <div className="font-bold text-lg text-gray-900">{provider.years_experience}</div>
                                        <div className="text-sm text-gray-600">Years Experience</div>
                                    </div>
                                </div>

                                {/* Response Time */}
                                {provider.response_time && (
                                    <div className="text-center mb-6">
                                        <div className="flex items-center justify-center text-green-600 mb-1">
                                            <span className="mr-1">⏱️</span>
                                            <span className="text-sm font-medium">
                                                Responds {provider.response_time}
                                            </span>
                                        </div>
                                    </div>
                                )}

                                {/* Contact Actions */}
                                <div className="space-y-3">
                                    <Button className="w-full" size="lg">
                                        💬 Contact Provider
                                    </Button>
                                    {provider.website && (
                                        <Button variant="outline" className="w-full">
                                            🌐 Visit Website
                                        </Button>
                                    )}
                                </div>
                            </div>

                            {/* Right Column - Details */}
                            <div className="lg:w-2/3">
                                {/* Bio */}
                                <div className="mb-8">
                                    <h2 className="text-xl font-bold text-gray-900 mb-4">About</h2>
                                    <p className="text-gray-700 leading-relaxed">{provider.bio}</p>
                                </div>

                                {/* Specializations */}
                                <div className="mb-8">
                                    <h2 className="text-xl font-bold text-gray-900 mb-4">Specializations</h2>
                                    <div className="flex flex-wrap gap-2">
                                        {provider.specializations.map((spec, index) => (
                                            <Badge key={index} variant="secondary">
                                                {spec}
                                            </Badge>
                                        ))}
                                    </div>
                                </div>

                                {/* Equipment */}
                                {provider.equipment.length > 0 && (
                                    <div className="mb-8">
                                        <h2 className="text-xl font-bold text-gray-900 mb-4">Equipment</h2>
                                        <ul className="list-disc list-inside text-gray-700 space-y-1">
                                            {provider.equipment.map((item, index) => (
                                                <li key={index}>{item}</li>
                                            ))}
                                        </ul>
                                    </div>
                                )}

                                {/* Portfolio Images */}
                                {provider.portfolio_images.length > 0 && (
                                    <div className="mb-8">
                                        <h2 className="text-xl font-bold text-gray-900 mb-4">Portfolio</h2>
                                        <div className="grid grid-cols-2 md:grid-cols-3 gap-4">
                                            {provider.portfolio_images.map((image, index) => (
                                                <div key={index} className="aspect-square bg-gray-200 rounded-lg overflow-hidden">
                                                    <img
                                                        src={image}
                                                        alt={`Portfolio ${index + 1}`}
                                                        className="w-full h-full object-cover hover:scale-105 transition-transform"
                                                    />
                                                </div>
                                            ))}
                                        </div>
                                    </div>
                                )}
                            </div>
                        </div>
                    </div>

                    {/* Service Packages */}
                    <div className="mb-8">
                        <h2 className="text-2xl font-bold text-gray-900 mb-6">Service Packages</h2>
                        <div className="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-6">
                            {provider.packages.map((pkg) => (
                                <Card key={pkg.id} className="hover:shadow-lg transition-shadow">
                                    <CardHeader>
                                        <div className="flex items-center justify-between mb-2">
                                            <Badge variant="secondary">{pkg.category.name}</Badge>
                                            <div className="text-right">
                                                <div className="text-2xl font-bold text-gray-900">
                                                    ${pkg.price}
                                                </div>
                                                <div className="text-sm text-gray-500">
                                                    {pkg.duration_hours}h service
                                                </div>
                                            </div>
                                        </div>
                                        <CardTitle className="text-lg">{pkg.name}</CardTitle>
                                        <CardDescription className="line-clamp-3">
                                            {pkg.description}
                                        </CardDescription>
                                    </CardHeader>

                                    <CardContent>
                                        <div className="space-y-3 mb-6">
                                            <div className="flex items-center justify-between text-sm">
                                                <span className="text-gray-600">Deliverables:</span>
                                                <span className="font-medium">{pkg.deliverables_count}</span>
                                            </div>
                                            <div className="flex items-center justify-between text-sm">
                                                <span className="text-gray-600">Revisions:</span>
                                                <span className="font-medium">
                                                    {pkg.revision_limit === 999 ? 'Unlimited' : pkg.revision_limit}
                                                </span>
                                            </div>
                                            <div className="flex items-center justify-between text-sm">
                                                <span className="text-gray-600">Delivery:</span>
                                                <span className="font-medium flex items-center">
                                                    <span className="mr-1">📅</span>
                                                    {pkg.delivery_days} days
                                                </span>
                                            </div>
                                        </div>

                                        <div className="border-t pt-4 mb-4">
                                            <h4 className="font-medium text-gray-900 mb-2">What's Included:</h4>
                                            <p className="text-sm text-gray-600">{pkg.includes}</p>
                                        </div>

                                        <Button className="w-full">
                                            Order Now - ${pkg.price}
                                        </Button>
                                    </CardContent>
                                </Card>
                            ))}
                        </div>
                    </div>

                    {/* Reviews */}
                    {provider.reviews.length > 0 && (
                        <div className="bg-white rounded-lg shadow-sm border p-8">
                            <h2 className="text-2xl font-bold text-gray-900 mb-6">
                                Reviews ({provider.reviews_count})
                            </h2>
                            <div className="space-y-6">
                                {provider.reviews.map((review) => (
                                    <div key={review.id} className="border-b pb-6 last:border-b-0">
                                        <div className="flex items-start space-x-4">
                                            <div className="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center">
                                                <span className="text-gray-600 font-medium">
                                                    {review.client.name.charAt(0)}
                                                </span>
                                            </div>
                                            <div className="flex-1">
                                                <div className="flex items-center space-x-2 mb-2">
                                                    <span className="font-medium text-gray-900">
                                                        {review.client.name}
                                                    </span>
                                                    <div className="flex items-center">
                                                        {[...Array(5)].map((_, i) => (
                                                            <span
                                                                key={i}
                                                                className={`${
                                                                    i < review.rating
                                                                        ? 'text-yellow-400'
                                                                        : 'text-gray-300'
                                                                }`}
                                                            >
                                                                ⭐
                                                            </span>
                                                        ))}
                                                    </div>
                                                    <span className="text-sm text-gray-500">
                                                        {new Date(review.created_at).toLocaleDateString()}
                                                    </span>
                                                </div>
                                                <p className="text-gray-700 leading-relaxed">
                                                    {review.comment}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                ))}
                            </div>
                            
                            {provider.reviews_count > provider.reviews.length && (
                                <div className="text-center mt-6">
                                    <Button variant="outline">
                                        View All {provider.reviews_count} Reviews
                                    </Button>
                                </div>
                            )}
                        </div>
                    )}
                </div>
            </div>
        </AppShell>
    );
}