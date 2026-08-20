@extends('layouts.app')

@section('title', ($restaurant->name ?? 'Restaurant') . ' - HamroMenu')
@section('description', 'View menu, posts, and reviews for ' . ($restaurant->name ?? 'restaurant') . ' on HamroMenu')

@section('content')

<section class="pt-20">
    <div class="relative h-64 md:h-80 lg:h-96 bg-gradient-to-br from-[#FF9644]/20 via-[#FFCE99]/30 to-[#607456]/10 overflow-hidden">
        @if($restaurant->cover_image ?? false)
            <img src="{{ asset('storage/' . $restaurant->cover_image) }}" alt="{{ $restaurant->name }}" class="w-full h-full object-cover">
        @else
            <div class="w-full h-full flex items-center justify-center">
                <svg class="w-32 h-32 text-[#FF9644]/10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            </div>
        @endif
    </div>
</section>

<section class="section-container -mt-20 relative z-10 pb-16">
    <div class="flex flex-col md:flex-row items-start gap-6 mb-8">
        <div class="w-28 h-28 md:w-36 md:h-36 rounded-2xl bg-white shadow-xl border-4 border-white flex items-center justify-center overflow-hidden flex-shrink-0">
            @if($restaurant->logo ?? false)
                <img src="{{ asset('storage/' . $restaurant->logo) }}" alt="{{ $restaurant->name }}" class="w-full h-full object-cover">
            @else
                <span class="text-4xl font-serif font-bold text-[#FF9644]">{{ substr($restaurant->name, 0, 1) }}</span>
            @endif
        </div>
        <div class="flex-1 pt-2 md:pt-16">
            <div class="flex flex-col sm:flex-row sm:items-center gap-3 mb-3">
                <h1 class="text-3xl md:text-4xl font-serif font-bold text-[#562F00]">{{ $restaurant->name }}</h1>
                @if($restaurant->is_verified ?? false)
                    <span class="inline-flex items-center gap-1 px-3 py-1 bg-[#607456]/10 text-[#607456] text-xs font-semibold rounded-full">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        Verified
                    </span>
                @endif
            </div>
            <div class="flex flex-wrap items-center gap-4 text-sm text-[#8B5E34] mb-4">
                @if($restaurant->cuisine_type ?? $restaurant->cuisine ?? false)
                    <span class="px-3 py-1 bg-[#FFCE99]/30 rounded-full font-medium">{{ $restaurant->cuisine_type ?? $restaurant->cuisine }}</span>
                @endif
                @if($restaurant->location ?? $restaurant->address ?? false)
                    <span class="flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        {{ $restaurant->location ?? $restaurant->address }}
                    </span>
                @endif
                @if($restaurant->rating ?? false)
                    <span class="flex items-center gap-1">
                        <svg class="w-4 h-4 text-yellow-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <span class="font-semibold">{{ $restaurant->rating }}</span>
                    </span>
                @endif
                @if(isset($followersCount))
                    <span class="flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        {{ $followersCount }} followers
                    </span>
                @endif
            </div>
            <div class="flex flex-wrap gap-3">
                @auth
                    <form method="POST" action="{{ url('/customer/restaurants/' . ($restaurant->slug ?? $restaurant->id) . '/follow') }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#FF9644] text-white font-semibold rounded-lg transition-all duration-300 hover:bg-[#E8833A] hover:shadow-lg text-sm">
                            @if($isFollowing ?? false)
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"/></svg>
                                Following
                            @else
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                                Follow
                            @endif
                        </button>
                    </form>
                @endauth
                <button type="button" onclick="navigator.share({title: '{{ $restaurant->name }}', url: window.location.href})" class="inline-flex items-center gap-2 px-5 py-2.5 border-2 border-[#FFCE99] text-[#562F00] font-semibold rounded-lg transition-all duration-300 hover:border-[#FF9644] hover:text-[#FF9644] text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
                    Share
                </button>
                <a href="{{ url('/customer/restaurants/' . ($restaurant->slug ?? $restaurant->id) . '/menu') }}" class="inline-flex items-center gap-2 px-5 py-2.5 border-2 border-[#607456] text-[#607456] font-semibold rounded-lg transition-all duration-300 hover:bg-[#607456] hover:text-white text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    View Menu
                </a>
            </div>
        </div>
    </div>

    <div class="border-b border-[#FFCE99]/40 mb-8">
        <nav class="flex gap-0 -mb-px overflow-x-auto" x-data="{ activeTab: '{{ request('tab', 'home') }}' }">
            <button @click="activeTab = 'home'" :class="activeTab === 'home' ? 'border-[#FF9644] text-[#FF9644]' : 'border-transparent text-[#8B5E34] hover:text-[#FF9644] hover:border-[#FFCE99]'" class="px-6 py-3 border-b-2 font-semibold text-sm whitespace-nowrap transition-all duration-200">
                Home
            </button>
            <button @click="activeTab = 'menu'" :class="activeTab === 'menu' ? 'border-[#FF9644] text-[#FF9644]' : 'border-transparent text-[#8B5E34] hover:text-[#FF9644] hover:border-[#FFCE99]'" class="px-6 py-3 border-b-2 font-semibold text-sm whitespace-nowrap transition-all duration-200">
                Menu
            </button>
            <button @click="activeTab = 'posts'" :class="activeTab === 'posts' ? 'border-[#FF9644] text-[#FF9644]' : 'border-transparent text-[#8B5E34] hover:text-[#FF9644] hover:border-[#FFCE99]'" class="px-6 py-3 border-b-2 font-semibold text-sm whitespace-nowrap transition-all duration-200">
                Posts
            </button>
            <button @click="activeTab = 'reviews'" :class="activeTab === 'reviews' ? 'border-[#FF9644] text-[#FF9644]' : 'border-transparent text-[#8B5E34] hover:text-[#FF9644] hover:border-[#FFCE99]'" class="px-6 py-3 border-b-2 font-semibold text-sm whitespace-nowrap transition-all duration-200">
                Reviews
            </button>
            <button @click="activeTab = 'about'" :class="activeTab === 'about' ? 'border-[#FF9644] text-[#FF9644]' : 'border-transparent text-[#8B5E34] hover:text-[#FF9644] hover:border-[#FFCE99]'" class="px-6 py-3 border-b-2 font-semibold text-sm whitespace-nowrap transition-all duration-200">
                About
            </button>
        </nav>
    </div>

    <div x-data="{ activeTab: '{{ request('tab', 'home') }}' }">
        <div x-show="activeTab === 'home'" x-cloak>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 space-y-8">
                    @if($restaurant->description ?? false)
                        <div class="bg-white rounded-2xl shadow-md border border-[#FFCE99]/40 p-6">
                            <h3 class="text-xl font-serif font-bold text-[#562F00] mb-3">About</h3>
                            <p class="text-[#8B5E34] leading-relaxed">{{ $restaurant->description }}</p>
                        </div>
                    @endif

                    @if(isset($latestPosts) && count($latestPosts) > 0)
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-xl font-serif font-bold text-[#562F00]">Latest Posts</h3>
                                <button @click="activeTab = 'posts'" class="text-sm text-[#FF9644] hover:text-[#E8833A] font-semibold">View All</button>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                @foreach($latestPosts->take(4) as $post)
                                    <div class="bg-white rounded-xl shadow-md border border-[#FFCE99]/40 p-5 transition-all duration-300 hover:shadow-lg">
                                        <h4 class="font-serif font-bold text-[#562F00] mb-2">{{ $post->title }}</h4>
                                        <p class="text-sm text-[#8B5E34] line-clamp-2 mb-3">{{ $post->content }}</p>
                                        <div class="flex items-center justify-between text-xs text-[#8B5E34]/60">
                                            <span>{{ $post->created_at->diffForHumans() }}</span>
                                            <div class="flex items-center gap-3">
                                                <span class="flex items-center gap-1">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                                                    {{ $post->likes_count ?? 0 }}
                                                </span>
                                                <span class="flex items-center gap-1">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                                    {{ $post->comments_count ?? 0 }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if(isset($popularItems) && count($popularItems) > 0)
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-xl font-serif font-bold text-[#562F00]">Popular Items</h3>
                                <a href="{{ url('/customer/restaurants/' . ($restaurant->slug ?? $restaurant->id) . '/menu') }}" class="text-sm text-[#FF9644] hover:text-[#E8833A] font-semibold">Full Menu</a>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                                @foreach($popularItems->take(6) as $item)
                                    <div class="bg-white rounded-xl shadow-md border border-[#FFCE99]/40 overflow-hidden transition-all duration-300 hover:shadow-lg">
                                        <div class="h-32 bg-gradient-to-br from-[#FFCE99]/30 to-[#607456]/10 flex items-center justify-center">
                                            @if($item->image ?? false)
                                                <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="w-full h-full object-cover">
                                            @else
                                                <span class="text-3xl">🍽️</span>
                                            @endif
                                        </div>
                                        <div class="p-4">
                                            <h4 class="font-serif font-bold text-[#562F00] text-sm">{{ $item->name }}</h4>
                                            <p class="text-[#FF9644] font-semibold text-sm mt-1">Rs. {{ number_format($item->discount_price ?? $item->price) }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <div class="space-y-6">
                    @if($restaurant->opening_hours ?? false)
                        <div class="bg-white rounded-2xl shadow-md border border-[#FFCE99]/40 p-6">
                            <h3 class="text-lg font-serif font-bold text-[#562F00] mb-4">Opening Hours</h3>
                            <div class="space-y-2 text-sm">
                                @foreach($restaurant->opening_hours as $day => $hours)
                                    <div class="flex justify-between">
                                        <span class="text-[#8B5E34]">{{ $day }}</span>
                                        <span class="font-medium text-[#562F00]">{{ is_array($hours) ? ($hours['open'] ?? 'Closed') . ' - ' . ($hours['close'] ?? '') : $hours }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if(isset($latestReviews) && count($latestReviews) > 0)
                        <div class="bg-white rounded-2xl shadow-md border border-[#FFCE99]/40 p-6">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-lg font-serif font-bold text-[#562F00]">Reviews</h3>
                                <button @click="activeTab = 'reviews'" class="text-sm text-[#FF9644] hover:text-[#E8833A] font-semibold">View All</button>
                            </div>
                            <div class="space-y-4">
                                @foreach($latestReviews->take(3) as $review)
                                    <div class="pb-4 border-b border-[#FFCE99]/30 last:border-0 last:pb-0">
                                        <div class="flex items-center gap-2 mb-1">
                                            <span class="font-semibold text-sm text-[#562F00]">{{ $review->user->name ?? 'Anonymous' }}</span>
                                            <div class="flex items-center gap-0.5">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <svg class="w-3 h-3 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                                @endfor
                                            </div>
                                        </div>
                                        <p class="text-sm text-[#8B5E34] line-clamp-2">{{ $review->comment }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div x-show="activeTab === 'menu'" x-cloak>
            <div class="text-center py-12">
                <svg class="w-16 h-16 text-[#FFCE99] mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                <h3 class="text-xl font-serif font-bold text-[#562F00] mb-2">View Full Menu</h3>
                <p class="text-[#8B5E34] mb-6">Browse the complete menu with prices and descriptions</p>
                <a href="{{ url('/customer/restaurants/' . ($restaurant->slug ?? $restaurant->id) . '/menu') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-[#FF9644] text-white font-semibold rounded-lg transition-all duration-300 hover:bg-[#E8833A] hover:shadow-lg">
                    Open Menu
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </a>
            </div>
        </div>

        <div x-show="activeTab === 'posts'" x-cloak>
            @if(isset($posts) && count($posts) > 0)
                <div class="space-y-6">
                    @foreach($posts as $post)
                        <div class="bg-white rounded-2xl shadow-md border border-[#FFCE99]/40 p-6">
                            <div class="flex items-center gap-3 mb-4">
                                <div class="w-10 h-10 rounded-full bg-[#FF9644]/10 flex items-center justify-center">
                                    <span class="font-serif font-bold text-[#FF9644] text-sm">{{ substr($restaurant->name, 0, 1) }}</span>
                                </div>
                                <div>
                                    <p class="font-semibold text-sm text-[#562F00]">{{ $restaurant->name }}</p>
                                    <p class="text-xs text-[#8B5E34]/60">{{ $post->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                            <h4 class="font-serif font-bold text-[#562F00] text-lg mb-2">{{ $post->title }}</h4>
                            <p class="text-[#8B5E34] leading-relaxed mb-4">{{ $post->content }}</p>
                            <div class="flex items-center gap-4 text-sm text-[#8B5E34]/60">
                                <button class="flex items-center gap-1.5 hover:text-[#FF9644] transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                                    {{ $post->likes_count ?? 0 }}
                                </button>
                                <button class="flex items-center gap-1.5 hover:text-[#FF9644] transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                    {{ $post->comments_count ?? 0 }}
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12">
                    <p class="text-[#8B5E34]">No posts yet.</p>
                </div>
            @endif
        </div>

        <div x-show="activeTab === 'reviews'" x-cloak>
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl shadow-md border border-[#FFCE99]/40 p-6 text-center sticky top-24">
                        <div class="text-5xl font-serif font-bold text-[#562F00] mb-1">{{ $restaurant->rating ?? '0.0' }}</div>
                        <div class="flex items-center justify-center gap-1 mb-2">
                            @for($i = 1; $i <= 5; $i++)
                                <svg class="w-5 h-5 {{ $i <= round($restaurant->rating ?? 0) ? 'text-yellow-400' : 'text-gray-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            @endfor
                        </div>
                        <p class="text-sm text-[#8B5E34]">{{ $reviews->total() ?? 0 }} reviews</p>
                    </div>
                </div>
                <div class="lg:col-span-3">
                    @if(isset($reviews) && count($reviews) > 0)
                        <div class="space-y-4">
                            @foreach($reviews as $review)
                                <div class="bg-white rounded-xl shadow-md border border-[#FFCE99]/40 p-5">
                                    <div class="flex items-center justify-between mb-3">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-full bg-[#FF9644]/10 flex items-center justify-center">
                                                <span class="font-semibold text-[#FF9644] text-sm">{{ substr($review->user->name ?? 'A', 0, 1) }}</span>
                                            </div>
                                            <div>
                                                <p class="font-semibold text-sm text-[#562F00]">{{ $review->user->name ?? 'Anonymous' }}</p>
                                                <p class="text-xs text-[#8B5E34]/60">{{ $review->created_at->diffForHumans() }}</p>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-0.5">
                                            @for($i = 1; $i <= 5; $i++)
                                                <svg class="w-4 h-4 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                            @endfor
                                        </div>
                                    </div>
                                    <p class="text-[#8B5E34] text-sm leading-relaxed">{{ $review->comment }}</p>
                                    @if($review->owner_reply ?? false)
                                        <div class="mt-3 ml-4 pl-4 border-l-2 border-[#FF9644]/30 bg-[#FF9644]/5 rounded-r-lg p-3">
                                            <p class="text-xs font-semibold text-[#FF9644] mb-1">Owner's Reply</p>
                                            <p class="text-sm text-[#8B5E34]">{{ $review->owner_reply }}</p>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-8">
                            {{ $reviews->links('pagination::simple-bootstrap-4') }}
                        </div>
                    @else
                        <div class="text-center py-12">
                            <p class="text-[#8B5E34]">No reviews yet.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div x-show="activeTab === 'about'" x-cloak>
            <div class="max-w-3xl">
                <div class="bg-white rounded-2xl shadow-md border border-[#FFCE99]/40 p-6 space-y-6">
                    @if($restaurant->description ?? false)
                        <div>
                            <h3 class="text-lg font-serif font-bold text-[#562F00] mb-2">Description</h3>
                            <p class="text-[#8B5E34] leading-relaxed">{{ $restaurant->description }}</p>
                        </div>
                    @endif
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @if($restaurant->cuisine_type ?? $restaurant->cuisine ?? false)
                            <div class="flex items-center gap-3 p-3 bg-[#FFCE99]/10 rounded-xl">
                                <div class="w-10 h-10 bg-[#FF9644]/10 rounded-lg flex items-center justify-center"><svg class="w-5 h-5 text-[#FF9644]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 15.546c-.523 0-1.046.151-1.5.454a2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0A1.5 1.5 0 003 15.546"/></svg></div>
                                <div><p class="text-xs text-[#8B5E34]/60">Cuisine</p><p class="font-semibold text-sm text-[#562F00]">{{ $restaurant->cuisine_type ?? $restaurant->cuisine }}</p></div>
                            </div>
                        @endif
                        @if($restaurant->location ?? $restaurant->address ?? false)
                            <div class="flex items-center gap-3 p-3 bg-[#FFCE99]/10 rounded-xl">
                                <div class="w-10 h-10 bg-[#FF9644]/10 rounded-lg flex items-center justify-center"><svg class="w-5 h-5 text-[#FF9644]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg></div>
                                <div><p class="text-xs text-[#8B5E34]/60">Address</p><p class="font-semibold text-sm text-[#562F00]">{{ $restaurant->location ?? $restaurant->address }}</p></div>
                            </div>
                        @endif
                        @if($restaurant->phone ?? false)
                            <div class="flex items-center gap-3 p-3 bg-[#FFCE99]/10 rounded-xl">
                                <div class="w-10 h-10 bg-[#FF9644]/10 rounded-lg flex items-center justify-center"><svg class="w-5 h-5 text-[#FF9644]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg></div>
                                <div><p class="text-xs text-[#8B5E34]/60">Phone</p><p class="font-semibold text-sm text-[#562F00]">{{ $restaurant->phone }}</p></div>
                            </div>
                        @endif
                        @if($restaurant->email ?? false)
                            <div class="flex items-center gap-3 p-3 bg-[#FFCE99]/10 rounded-xl">
                                <div class="w-10 h-10 bg-[#FF9644]/10 rounded-lg flex items-center justify-center"><svg class="w-5 h-5 text-[#FF9644]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg></div>
                                <div><p class="text-xs text-[#8B5E34]/60">Email</p><p class="font-semibold text-sm text-[#562F00]">{{ $restaurant->email }}</p></div>
                            </div>
                        @endif
                        @if($restaurant->price_range ?? false)
                            <div class="flex items-center gap-3 p-3 bg-[#FFCE99]/10 rounded-xl">
                                <div class="w-10 h-10 bg-[#FF9644]/10 rounded-lg flex items-center justify-center"><svg class="w-5 h-5 text-[#FF9644]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
                                <div><p class="text-xs text-[#8B5E34]/60">Price Range</p><p class="font-semibold text-sm text-[#562F00]">{{ $restaurant->price_range }}</p></div>
                            </div>
                        @endif
                    </div>
                    @if($restaurant->amenities ?? false)
                        <div>
                            <h3 class="text-lg font-serif font-bold text-[#562F00] mb-3">Amenities</h3>
                            <div class="flex flex-wrap gap-2">
                                @foreach((is_array($restaurant->amenities) ? $restaurant->amenities : explode(',', $restaurant->amenities)) as $amenity)
                                    <span class="px-3 py-1.5 bg-[#607456]/10 text-[#607456] text-xs font-medium rounded-full">{{ trim($amenity) }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    @if($restaurant->payment_methods ?? false)
                        <div>
                            <h3 class="text-lg font-serif font-bold text-[#562F00] mb-3">Payment Methods</h3>
                            <div class="flex flex-wrap gap-2">
                                @foreach((is_array($restaurant->payment_methods) ? $restaurant->payment_methods : explode(',', $restaurant->payment_methods)) as $method)
                                    <span class="px-3 py-1.5 bg-[#FF9644]/10 text-[#FF9644] text-xs font-medium rounded-full">{{ trim($method) }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
