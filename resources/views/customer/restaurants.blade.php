@extends('layouts.app')

@section('title', 'Discover Restaurants - HamroMenu')
@section('description', 'Explore amazing restaurants near you on HamroMenu. Browse menus, order food, and discover new dining experiences.')

@section('content')

<section class="pt-28 pb-16 lg:pt-32 lg:pb-20">
    <div class="section-container">
        <div class="text-center mb-12">
            <span class="text-sm font-semibold text-[#FF9644] uppercase tracking-wider">Explore</span>
            <h1 class="text-4xl md:text-5xl font-serif font-bold text-[#562F00] mt-3 mb-4">Discover Restaurants</h1>
            <p class="text-lg text-[#8B5E34] max-w-2xl mx-auto">Find your next favorite meal from our curated selection of restaurants</p>
        </div>

        <div class="max-w-2xl mx-auto mb-10">
            <form action="{{ url('/customer/search') }}" method="GET" class="relative">
                <input
                    type="text"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Search restaurants, cuisines, dishes..."
                    class="w-full pl-12 pr-4 py-4 rounded-xl border border-[#FFCE99]/60 bg-white text-[#562F00] placeholder:text-[#8B5E34]/50 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-[#FF9644]/50 focus:border-[#FF9644] shadow-md"
                >
                <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-[#8B5E34]/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </form>
        </div>

        <div class="flex flex-wrap justify-center gap-3 mb-12">
            <a href="{{ url('/customer/restaurants') }}" class="px-5 py-2.5 rounded-full text-sm font-medium transition-all duration-200 {{ !request('cuisine') ? 'bg-[#FF9644] text-white shadow-md' : 'bg-white text-[#8B5E34] border border-[#FFCE99]/60 hover:border-[#FF9644] hover:text-[#FF9644]' }}">All</a>
            <a href="{{ url('/customer/restaurants?cuisine=Nepali') }}" class="px-5 py-2.5 rounded-full text-sm font-medium transition-all duration-200 {{ request('cuisine') == 'Nepali' ? 'bg-[#FF9644] text-white shadow-md' : 'bg-white text-[#8B5E34] border border-[#FFCE99]/60 hover:border-[#FF9644] hover:text-[#FF9644]' }}">Nepali</a>
            <a href="{{ url('/customer/restaurants?cuisine=Indian') }}" class="px-5 py-2.5 rounded-full text-sm font-medium transition-all duration-200 {{ request('cuisine') == 'Indian' ? 'bg-[#FF9644] text-white shadow-md' : 'bg-white text-[#8B5E34] border border-[#FFCE99]/60 hover:border-[#FF9644] hover:text-[#FF9644]' }}">Indian</a>
            <a href="{{ url('/customer/restaurants?cuisine=Chinese') }}" class="px-5 py-2.5 rounded-full text-sm font-medium transition-all duration-200 {{ request('cuisine') == 'Chinese' ? 'bg-[#FF9644] text-white shadow-md' : 'bg-white text-[#8B5E34] border border-[#FFCE99]/60 hover:border-[#FF9644] hover:text-[#FF9644]' }}">Chinese</a>
            <a href="{{ url('/customer/restaurants?cuisine=Continental') }}" class="px-5 py-2.5 rounded-full text-sm font-medium transition-all duration-200 {{ request('cuisine') == 'Continental' ? 'bg-[#FF9644] text-white shadow-md' : 'bg-white text-[#8B5E34] border border-[#FFCE99]/60 hover:border-[#FF9644] hover:text-[#FF9644]' }}">Continental</a>
            <a href="{{ url('/customer/restaurants?cuisine=Street+Food') }}" class="px-5 py-2.5 rounded-full text-sm font-medium transition-all duration-200 {{ request('cuisine') == 'Street Food' ? 'bg-[#FF9644] text-white shadow-md' : 'bg-white text-[#8B5E34] border border-[#FFCE99]/60 hover:border-[#FF9644] hover:text-[#FF9644]' }}">Street Food</a>
            <a href="{{ url('/customer/restaurants?cuisine=Fast+Food') }}" class="px-5 py-2.5 rounded-full text-sm font-medium transition-all duration-200 {{ request('cuisine') == 'Fast Food' ? 'bg-[#FF9644] text-white shadow-md' : 'bg-white text-[#8B5E34] border border-[#FFCE99]/60 hover:border-[#FF9644] hover:text-[#FF9644]' }}">Fast Food</a>
        </div>

        @if(isset($restaurants) && count($restaurants) > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($restaurants as $restaurant)
                    <div class="bg-white rounded-2xl shadow-md border border-[#FFCE99]/40 overflow-hidden transition-all duration-300 hover:shadow-xl hover:-translate-y-1 group">
                        <div class="relative h-52 bg-gradient-to-br from-[#FFCE99]/30 to-[#607456]/10 overflow-hidden">
                            @if($restaurant->cover_image ?? false)
                                <img src="{{ asset('storage/' . $restaurant->cover_image) }}" alt="{{ $restaurant->name }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <div class="text-center">
                                        <svg class="w-16 h-16 text-[#FF9644]/20 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                        <span class="text-[#562F00]/30 font-serif text-lg">{{ substr($restaurant->name, 0, 2) }}</span>
                                    </div>
                                </div>
                            @endif

                            @if($restaurant->rating ?? false)
                                <div class="absolute top-3 right-3 bg-white/90 backdrop-blur-sm px-2.5 py-1 rounded-full flex items-center gap-1 shadow-sm">
                                    <svg class="w-3.5 h-3.5 text-yellow-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    <span class="text-xs font-semibold text-[#562F00]">{{ $restaurant->rating }}</span>
                                </div>
                            @endif
                        </div>

                        <div class="p-6">
                            <div class="flex items-start gap-3 mb-3">
                                <div class="w-12 h-12 rounded-xl bg-[#FF9644]/10 flex items-center justify-center flex-shrink-0 overflow-hidden -mt-10 relative border-2 border-white shadow-sm">
                                    @if($restaurant->logo ?? false)
                                        <img src="{{ asset('storage/' . $restaurant->logo) }}" alt="{{ $restaurant->name }}" class="w-full h-full object-cover">
                                    @else
                                        <span class="text-lg font-serif font-bold text-[#FF9644]">{{ substr($restaurant->name, 0, 1) }}</span>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <h3 class="text-lg font-serif font-bold text-[#562F00] group-hover:text-[#FF9644] transition-colors truncate">{{ $restaurant->name }}</h3>
                                    @if($restaurant->cuisine_type ?? $restaurant->cuisine ?? false)
                                        <span class="inline-block px-2.5 py-0.5 bg-[#FFCE99]/30 text-[#8B5E34] text-xs font-medium rounded-full mt-1">{{ $restaurant->cuisine_type ?? $restaurant->cuisine }}</span>
                                    @endif
                                </div>
                            </div>

                            @if($restaurant->location ?? $restaurant->address ?? false)
                                <div class="flex items-center gap-1.5 text-sm text-[#8B5E34]/70 mb-3">
                                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <span class="truncate">{{ $restaurant->location ?? $restaurant->address }}</span>
                                </div>
                            @endif

                            <div class="flex items-center justify-between mt-4 pt-4 border-t border-[#FFCE99]/30">
                                <div class="flex items-center gap-1 text-sm text-[#8B5E34]">
                                    <span class="font-medium">{{ $restaurant->price_range ?? '$$' }}</span>
                                </div>
                                <a href="{{ url('/customer/restaurants/' . ($restaurant->slug ?? $restaurant->id)) }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#FF9644] hover:text-[#E8833A] transition-colors">
                                    View Restaurant
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-12">
                {{ $restaurants->withQueryString()->links('pagination::simple-bootstrap-4') }}
            </div>
        @else
            <div class="text-center py-20">
                <svg class="w-20 h-20 text-[#FFCE99] mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
                <h3 class="text-2xl font-serif font-bold text-[#562F00] mb-2">No Restaurants Found</h3>
                <p class="text-[#8B5E34]">We couldn't find any restaurants matching your criteria. Try adjusting your filters.</p>
            </div>
        @endif
    </div>
</section>

@endsection
