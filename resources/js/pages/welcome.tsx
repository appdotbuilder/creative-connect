import React from 'react';
import { Head } from '@inertiajs/react';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardFooter, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
// Using emojis instead of heroicons to avoid dependency
import { Link } from '@inertiajs/react';

interface ServiceCategory {
    id: number;
    name: string;
    slug: string;
    description: string;
    icon: string;
    packages_count: number;
    [key: string]: unknown;
}

interface User {
    id: number;
    name: string;
    email: string;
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
    portfolio_images: string[];
    user: User;
    [key: string]: unknown;
}

interface ServicePackage {
    id: number;
    name: string;
    description: string;
    price: number;
    duration_hours: number;
    delivery_days: number;
    provider: {
        business_name: string;
        user: User;
        rating: number;
        is_verified: boolean;
    };
    category: ServiceCategory;
    [key: string]: unknown;
}

interface Props {
    categories: ServiceCategory[];
    featuredProviders: ProviderProfile[];
    recentPackages: ServicePackage[];
    [key: string]: unknown;
}

const getCategoryIcon = (categoryName: string) => {
    switch (categoryName.toLowerCase()) {
        case 'photography':
            return <span className="text-4xl">📸</span>;
        case 'videography':
            return <span className="text-4xl">🎥</span>;
        case 'graphic design':
            return <span className="text-4xl">🎨</span>;
        default:
            return <span className="text-4xl">✨</span>;
    }
};

export default function Welcome({ categories, featuredProviders, recentPackages }: Props) {
    return (
        <>
            <Head title="Visual Creative Marketplace - Connect with Professional Artists" />
            
            <div className="min-h-screen bg-gradient-to-br from-purple-50 to-blue-50">
                {/* Header */}
                <header className="bg-white shadow-sm border-b">
                    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div className="flex justify-between items-center h-16">
                            <div className="flex items-center space-x-2">
                                <span className="text-2xl">✨</span>
                                <h1 className="text-xl font-bold text-gray-900">CreativeHub</h1>
                            </div>
                            <div className="flex items-center space-x-4">
                                <Link href="/register">
                                    <Button variant="outline">Join as Provider</Button>
                                </Link>
                                <Link href="/login">
                                    <Button>Sign In</Button>
                                </Link>
                            </div>
                        </div>
                    </div>
                </header>

                {/* Hero Section */}
                <section className="py-20 px-4 sm:px-6 lg:px-8">
                    <div className="max-w-7xl mx-auto text-center">
                        <h1 className="text-5xl font-bold text-gray-900 mb-6">
                            📸 Find Amazing Visual Creatives
                        </h1>
                        <p className="text-xl text-gray-600 mb-8 max-w-3xl mx-auto">
                            Connect with professional photographers, videographers, and visual artists. 
                            Get stunning content for your events, brand, or personal projects with secure payments and quality guarantee.
                        </p>
                        
                        {/* Search Bar */}
                        <div className="bg-white rounded-full shadow-lg p-2 max-w-4xl mx-auto mb-12">
                            <div className="flex flex-col sm:flex-row gap-2">
                                <input
                                    type="text"
                                    placeholder="What service do you need? (e.g., wedding photography)"
                                    className="flex-1 px-6 py-3 rounded-full border-0 focus:ring-2 focus:ring-purple-500 text-gray-700"
                                />
                                <input
                                    type="text"
                                    placeholder="Location"
                                    className="px-6 py-3 rounded-full border-0 focus:ring-2 focus:ring-purple-500 text-gray-700 sm:w-48"
                                />
                                <Button size="lg" className="px-8 py-3 rounded-full">
                                    🔍 Search
                                </Button>
                            </div>
                        </div>

                        {/* Key Features */}
                        <div className="grid grid-cols-1 md:grid-cols-4 gap-6 mb-16">
                            <div className="text-center">
                                <div className="bg-green-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <span className="text-2xl">✅</span>
                                </div>
                                <h3 className="font-semibold text-gray-900 mb-2">Verified Professionals</h3>
                                <p className="text-gray-600 text-sm">All providers are verified with portfolio reviews</p>
                            </div>
                            <div className="text-center">
                                <div className="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <span className="text-2xl">🔒</span>
                                </div>
                                <h3 className="font-semibold text-gray-900 mb-2">Secure Payments</h3>
                                <p className="text-gray-600 text-sm">Escrow system protects your money until delivery</p>
                            </div>
                            <div className="text-center">
                                <div className="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <span className="text-2xl">💬</span>
                                </div>
                                <h3 className="font-semibold text-gray-900 mb-2">Direct Messaging</h3>
                                <p className="text-gray-600 text-sm">Communicate safely within the platform</p>
                            </div>
                            <div className="text-center">
                                <div className="bg-yellow-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <span className="text-2xl">⭐</span>
                                </div>
                                <h3 className="font-semibold text-gray-900 mb-2">Quality Guarantee</h3>
                                <p className="text-gray-600 text-sm">Revision system ensures perfect results</p>
                            </div>
                        </div>
                    </div>
                </section>

                {/* Service Categories */}
                <section className="py-16 px-4 sm:px-6 lg:px-8 bg-white">
                    <div className="max-w-7xl mx-auto">
                        <h2 className="text-3xl font-bold text-center text-gray-900 mb-12">
                            🎨 Browse by Category
                        </h2>
                        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                            {categories.map((category) => (
                                <Card key={category.id} className="hover:shadow-lg transition-shadow cursor-pointer">
                                    <CardHeader className="text-center">
                                        <div className="flex justify-center mb-4 text-purple-600">
                                            {getCategoryIcon(category.name)}
                                        </div>
                                        <CardTitle className="text-lg">{category.name}</CardTitle>
                                        <CardDescription>{category.description}</CardDescription>
                                    </CardHeader>
                                    <CardFooter className="justify-center">
                                        <Badge variant="secondary">
                                            {category.packages_count} Services Available
                                        </Badge>
                                    </CardFooter>
                                </Card>
                            ))}
                        </div>
                    </div>
                </section>

                {/* Featured Providers */}
                <section className="py-16 px-4 sm:px-6 lg:px-8">
                    <div className="max-w-7xl mx-auto">
                        <h2 className="text-3xl font-bold text-center text-gray-900 mb-12">
                            ⭐ Top-Rated Professionals
                        </h2>
                        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                            {featuredProviders.map((provider) => (
                                <Card key={provider.id} className="hover:shadow-lg transition-shadow">
                                    <CardHeader className="pb-2">
                                        <div className="flex items-center space-x-2 mb-2">
                                            <div className="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center">
                                                <span className="text-purple-600 font-semibold">
                                                    {provider.user.name.charAt(0)}
                                                </span>
                                            </div>
                                            <div>
                                                <CardTitle className="text-sm">{provider.business_name}</CardTitle>
                                                {provider.is_verified && (
                                                    <Badge variant="secondary" className="text-xs">
                                                        ✓ Verified
                                                    </Badge>
                                                )}
                                            </div>
                                        </div>
                                        <div className="flex items-center space-x-4 text-sm text-gray-600">
                                            <div className="flex items-center">
                                                <span className="text-yellow-400 mr-1">⭐</span>
                                                {provider.rating} ({provider.reviews_count})
                                            </div>
                                            <div className="flex items-center">
                                                <span className="mr-1">📍</span>
                                                {provider.location}
                                            </div>
                                        </div>
                                    </CardHeader>
                                    <CardContent>
                                        <p className="text-sm text-gray-600 line-clamp-2">{provider.bio}</p>
                                        <div className="mt-2">
                                            <Badge variant="outline" className="text-xs">
                                                {provider.jobs_completed} jobs completed
                                            </Badge>
                                        </div>
                                    </CardContent>
                                    <CardFooter>
                                        <Button variant="outline" className="w-full">
                                            View Profile
                                        </Button>
                                    </CardFooter>
                                </Card>
                            ))}
                        </div>
                    </div>
                </section>

                {/* Recent Packages */}
                <section className="py-16 px-4 sm:px-6 lg:px-8 bg-white">
                    <div className="max-w-7xl mx-auto">
                        <h2 className="text-3xl font-bold text-center text-gray-900 mb-12">
                            🎯 Popular Service Packages
                        </h2>
                        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                            {recentPackages.map((pkg) => (
                                <Card key={pkg.id} className="hover:shadow-lg transition-shadow">
                                    <CardHeader className="pb-2">
                                        <div className="flex items-center justify-between mb-2">
                                            <Badge variant="secondary" className="text-xs">
                                                {pkg.category.name}
                                            </Badge>
                                            <div className="flex items-center">
                                                <span className="text-gray-400 mr-1">⏰</span>
                                                <span className="text-xs text-gray-600">{pkg.delivery_days} days</span>
                                            </div>
                                        </div>
                                        <CardTitle className="text-lg line-clamp-2">{pkg.name}</CardTitle>
                                        <CardDescription className="line-clamp-2">{pkg.description}</CardDescription>
                                    </CardHeader>
                                    <CardContent>
                                        <div className="flex items-center justify-between mb-3">
                                            <div className="flex items-center space-x-2">
                                                <div className="w-6 h-6 bg-purple-100 rounded-full flex items-center justify-center">
                                                    <span className="text-purple-600 text-xs font-semibold">
                                                        {pkg.provider.user.name.charAt(0)}
                                                    </span>
                                                </div>
                                                <span className="text-sm text-gray-600">{pkg.provider.business_name}</span>
                                                {pkg.provider.is_verified && (
                                                    <span className="text-green-500">✅</span>
                                                )}
                                            </div>
                                        </div>
                                        <div className="flex items-center justify-between">
                                            <div className="flex items-center">
                                                <span className="text-yellow-400 mr-1">⭐</span>
                                                <span className="text-sm text-gray-600">{pkg.provider.rating}</span>
                                            </div>
                                            <div className="text-right">
                                                <div className="text-lg font-bold text-gray-900">${pkg.price}</div>
                                                <div className="text-xs text-gray-500">{pkg.duration_hours}h service</div>
                                            </div>
                                        </div>
                                    </CardContent>
                                    <CardFooter>
                                        <Button className="w-full">
                                            View Package
                                        </Button>
                                    </CardFooter>
                                </Card>
                            ))}
                        </div>
                    </div>
                </section>

                {/* CTA Section */}
                <section className="py-20 px-4 sm:px-6 lg:px-8 bg-gradient-to-r from-purple-600 to-blue-600 text-white">
                    <div className="max-w-4xl mx-auto text-center">
                        <h2 className="text-4xl font-bold mb-6">Ready to Start Your Project?</h2>
                        <p className="text-xl mb-8 opacity-90">
                            Join thousands of satisfied clients who found their perfect creative partner on CreativeHub
                        </p>
                        <div className="flex flex-col sm:flex-row gap-4 justify-center">
                            <Link href="/register">
                                <Button size="lg" variant="secondary" className="px-8">
                                    🎨 I Need Creative Services
                                </Button>
                            </Link>
                            <Link href="/register">
                                <Button size="lg" variant="outline" className="px-8 text-white border-white hover:bg-white hover:text-purple-600">
                                    💼 I'm a Creative Professional
                                </Button>
                            </Link>
                        </div>
                    </div>
                </section>

                {/* Footer */}
                <footer className="bg-gray-900 text-white py-12 px-4 sm:px-6 lg:px-8">
                    <div className="max-w-7xl mx-auto">
                        <div className="grid grid-cols-1 md:grid-cols-4 gap-8">
                            <div>
                                <div className="flex items-center space-x-2 mb-4">
                                    <span className="text-2xl text-purple-400">✨</span>
                                    <h3 className="text-lg font-bold">CreativeHub</h3>
                                </div>
                                <p className="text-gray-400 text-sm">
                                    The premier marketplace connecting clients with professional visual creatives worldwide.
                                </p>
                            </div>
                            <div>
                                <h4 className="font-semibold mb-4">For Clients</h4>
                                <ul className="space-y-2 text-sm text-gray-400">
                                    <li>Find Photographers</li>
                                    <li>Browse Videographers</li>
                                    <li>Graphic Designers</li>
                                    <li>How It Works</li>
                                </ul>
                            </div>
                            <div>
                                <h4 className="font-semibold mb-4">For Providers</h4>
                                <ul className="space-y-2 text-sm text-gray-400">
                                    <li>Become a Provider</li>
                                    <li>Success Stories</li>
                                    <li>Provider Tools</li>
                                    <li>Community</li>
                                </ul>
                            </div>
                            <div>
                                <h4 className="font-semibold mb-4">Support</h4>
                                <ul className="space-y-2 text-sm text-gray-400">
                                    <li>Help Center</li>
                                    <li>Trust & Safety</li>
                                    <li>Contact Us</li>
                                    <li>Terms of Service</li>
                                </ul>
                            </div>
                        </div>
                        <div className="border-t border-gray-800 mt-8 pt-8 text-center text-sm text-gray-400">
                            <p>&copy; 2024 CreativeHub. All rights reserved. Connecting creativity with opportunity.</p>
                        </div>
                    </div>
                </footer>
            </div>
        </>
    );
}