@extends('layouts.app')

@section('title', 'Discover Restaurants - HamroMenu')
@section('description', 'Explore the best restaurants near you. Find your favorite cuisine and order online with HamroMenu.')

@section('styles')
<style>
    .cuisine-pill { @apply px-4 py-2 rounded-full text-sm font-medium border-2 border-accent-light/40 text-brown-light bg-white transition-all duration-200 hover:border-accent hover:text-accent cursor-pointer; }
    .cuisine-pill.active { @apply bg-accent text-white border-accent; }
</style>
@endsection

@section('content')

<section class="pt-28 pb-6 lg:pt-36">
    <div class="section-container">
        <div class="max-w-4xl mx-auto text-center">
            <h1 class="text-4xl sm:text-5xl md:text-6xl font-serif font-bold text-brown leading-tight mb-4">
                Discover <span class="text-gradient">Restaurants</span>
            </h1>
            <p class="text-lg md:text-xl text-brown-light max-w-2xl mx-auto mb-10 leading-relaxed">
                Explore the best restaurants near you. Find your favorite cuisine and order online.
            </p>

            <form action="{{ route('landing.restaurants') }}" method="GET" class="max-w-2xl mx-auto mb-8">
                <div class="relative">
                    <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-brown-light/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search restaurants, cuisines, or locations..."
                        class="w-full pl-12 pr-4 py-4 rounded-2xl border-2 border-accent-light/40 bg-white text-brown placeholder:text-brown-light/50 text-lg transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-accent/50 focus:border-accent shadow-md">
                    <button type="submit" class="absolute right-2 top-1/2 -translate-y-1/2 btn-primary px-6 py-2.5 rounded-xl text-sm">Search</button>
                </div>
            </form>
        </div>
    </div>
</section>

<section class="pb-20 lg:pb-28">
    <div class="section-container">

        <div class="flex flex-wrap items-center justify-center gap-3 mb-10">
            @php
                $cuisines = ['All', 'Nepali', 'Thakali', 'Cafe', 'Newari', 'Fast Food', 'Continental', 'BBQ', 'Terai'];
            @endphp
            @foreach($cuisines as $cuisine)
                <a href="{{ $cuisine === 'All' ? route('landing.restaurants') : route('landing.restaurants', ['cuisine' => strtolower($cuisine)]) }}"
                   class="cuisine-pill {{ request('cuisine', 'All') === strtolower($cuisine) || (request('cuisine', '') === '' && $cuisine === 'All') ? 'active' : '' }}">
                    {{ $cuisine }}
                </a>
            @endforeach
        </div>

        <div class="flex items-center justify-between mb-8">
            <p class="text-sm text-brown-light">
                Showing <span class="font-semibold text-brown">{{ $restaurants->total() }}</span> restaurant{{ $restaurants->total() !== 1 ? 's' : '' }}
            </p>
        </div>

        @if($restaurants->count() > 0)
            @php
                $gradients = [
                    'from-[#FF9644] to-[#FFCE99]',
                    'from-[#607456] to-[#EEE0CC]',
                    'from-[#562F00] to-[#FF9644]',
                    'from-[#4A5A42] to-[#FFFDF1]',
                    'from-[#E8833A] to-[#FFFDF1]',
                    'from-[#8B5E34] to-[#FFCE99]',
                    'from-[#3D2100] to-[#607456]',
                    'from-[#FFCE99] to-[#607456]',
                    'from-[#607456] to-[#FF9644]',
                ];
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($restaurants as $index => $restaurant)
                    @php
                        $gradient = $gradients[$index % count($gradients)];
                        $rating = $restaurant->rating ?? 4.5;
                        $fullStars = (int) $rating;
                        $emptyStars = 5 - $fullStars;
                        $isOpen = true;
                        $priceRange = $restaurant->price_range ?? 2;
                        $priceDisplay = str_repeat('$', (int) $priceRange);
                    @endphp
                    <a href="{{ route('customer.restaurant.show', $restaurant->slug) }}" class="card group overflow-hidden">
                        <div class="relative h-48 bg-gradient-to-br {{ $gradient }} flex items-center justify-center overflow-hidden">
                            @if($restaurant->cover_image)
                                <img src="{{ asset('storage/' . $restaurant->cover_image) }}" alt="{{ $restaurant->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            @else
                                <svg class="w-16 h-16 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/>
                                </svg>
                            @endif
                            <div class="absolute top-3 right-3">
                                @if($isOpen)
                                    <span class="px-3 py-1 bg-olive text-white text-xs font-semibold rounded-full shadow-sm">Open Now</span>
                                @else
                                    <span class="px-3 py-1 bg-red-500 text-white text-xs font-semibold rounded-full shadow-sm">Closed</span>
                                @endif
                            </div>
                            @if($restaurant->is_featured)
                                <div class="absolute top-3 left-3">
                                    <span class="px-3 py-1 bg-accent text-white text-xs font-semibold rounded-full shadow-sm">Featured</span>
                                </div>
                            @endif
                        </div>

                        <div class="p-6">
                            <div class="flex items-start justify-between mb-2">
                                <h3 class="text-xl font-serif font-bold text-brown group-hover:text-accent transition-colors duration-200">
                                    {{ $restaurant->name }}
                                </h3>
                                <span class="text-sm font-medium text-accent bg-accent/10 px-2 py-1 rounded-full whitespace-nowrap ml-2">
                                    {{ $restaurant->cuisine ?? 'Multi-cuisine' }}
                                </span>
                            </div>

                            <div class="flex items-center gap-2 text-sm text-brown-light mb-3">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <span>{{ $restaurant->city ?? 'Kathmandu' }}, {{ $restaurant->state ?? 'Nepal' }}</span>
                            </div>

                            <div class="flex items-center gap-2 mb-3">
                                <div class="flex items-center">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $fullStars)
                                            <span class="text-accent text-sm">&#9733;</span>
                                        @else
                                            <span class="text-brown-light/30 text-sm">&#9733;</span>
                                        @endif
                                    @endfor
                                </div>
                                <span class="text-sm font-medium text-brown">{{ number_format($rating, 1) }}</span>
                                <span class="text-xs text-brown-light/60">({{ $restaurant->total_reviews ?? 0 }} reviews)</span>
                                <span class="ml-auto text-sm font-semibold text-olive">{{ $priceDisplay }}</span>
                            </div>

                            <p class="text-sm text-brown-light leading-relaxed line-clamp-2 mb-4">
                                {{ $restaurant->description ?? 'A great dining experience awaits you at this restaurant.' }}
                            </p>

                            <span class="inline-flex items-center text-sm font-semibold text-accent group-hover:translate-x-1 transition-transform duration-200">
                                View Restaurant
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                </svg>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-12">
                {{ $restaurants->withQueryString()->links('pagination::tailwind') }}
            </div>
        @else
            <div class="text-center py-20">
                <svg class="w-20 h-20 text-brown-light/30 mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <h3 class="text-2xl font-serif font-bold text-brown mb-3">No restaurants found</h3>
                <p class="text-brown-light mb-6">Try adjusting your search or filter criteria.</p>
                <a href="{{ route('landing.restaurants') }}" class="btn-primary">Clear Filters</a>
            </div>
        @endif
    </div>
</section>

@endsection
