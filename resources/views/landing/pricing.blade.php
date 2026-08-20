@extends('layouts.app')

@section('title', 'Pricing - HamroMenu')
@section('description', 'Simple, transparent pricing for your restaurant. Choose the plan that fits your needs.')

@section('styles')
<style>
    [x-cloak] { display: none !important; }
</style>
@endsection

@section('content')

<section class="pt-28 pb-6 lg:pt-36">
    <div class="section-container">
        <div class="max-w-4xl mx-auto text-center">
            <h1 class="text-4xl sm:text-5xl md:text-6xl font-serif font-bold text-brown leading-tight mb-4">
                Simple, <span class="text-gradient">Transparent</span> Pricing
            </h1>
            <p class="text-lg md:text-xl text-brown-light max-w-2xl mx-auto mb-10 leading-relaxed">
                Choose the plan that fits your restaurant. Upgrade anytime.
            </p>
        </div>
    </div>
</section>

<section class="pb-20 lg:pb-28" x-data="{ annual: false }">
    <div class="section-container">

        <div class="flex items-center justify-center gap-4 mb-12">
            <span class="text-sm font-medium transition-colors" :class="!annual ? 'text-accent' : 'text-brown-light'">Monthly</span>
            <button @click="annual = !annual" class="relative w-14 h-7 rounded-full transition-colors duration-200 focus:outline-none" :class="annual ? 'bg-accent' : 'bg-accent-light/60'">
                <span class="absolute top-0.5 left-0.5 w-6 h-6 bg-white rounded-full shadow-md transition-transform duration-200" :class="annual ? 'translate-x-7' : 'translate-x-0'"></span>
            </button>
            <span class="text-sm font-medium transition-colors" :class="annual ? 'text-accent' : 'text-brown-light'">
                Yearly
                <span class="ml-1 inline-block px-2 py-0.5 bg-olive/10 text-olive text-xs font-semibold rounded-full">Save 20%</span>
            </span>
        </div>

        @if($plans->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
                @foreach($plans as $plan)
                    @php
                        $monthlyPrice = (float) $plan->price;
                        $annualPrice = round($monthlyPrice * 12 * 0.8);
                        $isPopular = $plan->is_popular;
                    @endphp
                    <div class="relative bg-white rounded-2xl shadow-md border-2 transition-all duration-300 hover:shadow-xl hover:-translate-y-1 flex flex-col
                        {{ $isPopular ? 'border-accent lg:scale-105 lg:z-10' : 'border-accent-light/40' }}">

                        @if($isPopular)
                            <div class="absolute -top-3.5 left-1/2 -translate-x-1/2">
                                <span class="px-4 py-1.5 bg-accent text-white text-xs font-bold rounded-full shadow-lg uppercase tracking-wider">Most Popular</span>
                            </div>
                        @endif

                        <div class="p-6 lg:p-8 text-center">
                            <h3 class="text-xl font-serif font-bold text-brown mb-2">{{ $plan->name }}</h3>
                            <p class="text-sm text-brown-light mb-4 h-10">{{ $plan->description ?? 'Perfect for getting started' }}</p>

                            <div class="mb-6">
                                <span class="text-sm text-brown-light">Rs.</span>
                                <span class="text-4xl font-serif font-bold text-brown" x-text="annual ? '{{ $annualPrice }}' : '{{ $monthlyPrice }}'">
                                    {{ $monthlyPrice }}
                                </span>
                                <span class="text-sm text-brown-light">/ <span x-text="annual ? 'year' : 'month'">month</span></span>
                            </div>

                            <a href="{{ route('register') }}"
                               class="block w-full py-3 rounded-lg font-semibold text-sm text-center transition-all duration-200
                               {{ $isPopular
                                    ? 'bg-accent text-white hover:bg-accent-hover shadow-lg hover:shadow-xl'
                                    : 'border-2 border-accent text-accent hover:bg-accent hover:text-white' }}">
                                Get Started
                            </a>
                        </div>

                        <div class="border-t border-accent-light/30 p-6 lg:p-8 flex-1">
                            <ul class="space-y-3">
                                <li class="flex items-start gap-3">
                                    <svg class="w-5 h-5 text-olive flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    <span class="text-sm text-brown-light">Up to {{ $plan->menu_item_limit }} menu items</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <svg class="w-5 h-5 text-olive flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    <span class="text-sm text-brown-light">{{ $plan->table_limit }} tables</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <svg class="w-5 h-5 text-olive flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    <span class="text-sm text-brown-light">{{ $plan->staff_limit }} staff members</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <svg class="w-5 h-5 text-olive flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    <span class="text-sm text-brown-light">Digital menu</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <svg class="w-5 h-5 text-olive flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    <span class="text-sm text-brown-light">QR codes</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    @if($plan->hasFeature('analytics') ?? ($loop->index >= 1))
                                        <svg class="w-5 h-5 text-olive flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        <span class="text-sm text-brown-light">Analytics</span>
                                    @else
                                        <svg class="w-5 h-5 text-brown-light/30 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        <span class="text-sm text-brown-light/50">Analytics</span>
                                    @endif
                                </li>
                                <li class="flex items-start gap-3">
                                    <svg class="w-5 h-5 text-olive flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    <span class="text-sm text-brown-light">Restaurant profile</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    @if($plan->hasFeature('social_posts') ?? ($loop->index >= 2))
                                        <svg class="w-5 h-5 text-olive flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        <span class="text-sm text-brown-light">Social posts</span>
                                    @else
                                        <svg class="w-5 h-5 text-brown-light/30 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        <span class="text-sm text-brown-light/50">Social posts</span>
                                    @endif
                                </li>
                                <li class="flex items-start gap-3">
                                    @if($plan->hasFeature('reviews') ?? ($loop->index >= 1))
                                        <svg class="w-5 h-5 text-olive flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        <span class="text-sm text-brown-light">Reviews</span>
                                    @else
                                        <svg class="w-5 h-5 text-brown-light/30 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        <span class="text-sm text-brown-light/50">Reviews</span>
                                    @endif
                                </li>
                                <li class="flex items-start gap-3">
                                    @if($plan->hasFeature('payment_integration') ?? ($loop->index >= 2))
                                        <svg class="w-5 h-5 text-olive flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        <span class="text-sm text-brown-light">Payment integration</span>
                                    @else
                                        <svg class="w-5 h-5 text-brown-light/30 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        <span class="text-sm text-brown-light/50">Payment integration</span>
                                    @endif
                                </li>
                                <li class="flex items-start gap-3">
                                    @if($plan->hasFeature('recommendations') ?? ($loop->index >= 3))
                                        <svg class="w-5 h-5 text-olive flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        <span class="text-sm text-brown-light">Recommendations</span>
                                    @else
                                        <svg class="w-5 h-5 text-brown-light/30 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        <span class="text-sm text-brown-light/50">Recommendations</span>
                                    @endif
                                </li>
                                <li class="flex items-start gap-3">
                                    <svg class="w-5 h-5 text-olive flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    <span class="text-sm text-brown-light">
                                        @if($loop->index === 0)
                                            Email support
                                        @elseif($loop->index === 1)
                                            Priority email support
                                        @elseif($loop->index === 2)
                                            Priority support
                                        @else
                                            Dedicated support
                                        @endif
                                    </span>
                                </li>
                            </ul>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <div class="mt-16 bg-brown/5 rounded-2xl p-8 lg:p-12 border border-accent-light/30">
            <h3 class="text-2xl font-serif font-bold text-brown text-center mb-8">All plans include:</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-accent flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span class="text-sm text-brown-light">Mobile-friendly dashboard</span>
                </div>
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-accent flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span class="text-sm text-brown-light">SSL encryption</span>
                </div>
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-accent flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span class="text-sm text-brown-light">Unlimited menu photos</span>
                </div>
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-accent flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span class="text-sm text-brown-light">Free onboarding assistance</span>
                </div>
            </div>
        </div>

        <div class="mt-20">
            <h3 class="text-2xl md:text-3xl font-serif font-bold text-brown text-center mb-12">Frequently Asked Questions</h3>
            <div class="max-w-3xl mx-auto space-y-4">
                <div x-data="{ open: false }" class="bg-white rounded-xl border border-accent-light/40 overflow-hidden">
                    <button @click="open = !open" class="w-full px-6 py-4 text-left flex items-center justify-between hover:bg-accent-light/10 transition-colors">
                        <span class="font-medium text-brown">Can I change plans later?</span>
                        <svg class="w-5 h-5 text-brown-light transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="open" x-collapse>
                        <div class="px-6 pb-4 text-sm text-brown-light leading-relaxed">
                            Yes! You can upgrade or downgrade your plan at any time. When you upgrade, you'll be charged the prorated difference. When you downgrade, the change takes effect at the start of your next billing cycle.
                        </div>
                    </div>
                </div>

                <div x-data="{ open: false }" class="bg-white rounded-xl border border-accent-light/40 overflow-hidden">
                    <button @click="open = !open" class="w-full px-6 py-4 text-left flex items-center justify-between hover:bg-accent-light/10 transition-colors">
                        <span class="font-medium text-brown">Is there a free trial?</span>
                        <svg class="w-5 h-5 text-brown-light transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="open" x-collapse>
                        <div class="px-6 pb-4 text-sm text-brown-light leading-relaxed">
                            Yes! We offer a 14-day free trial on all paid plans. No credit card required. You can explore all the features before committing.
                        </div>
                    </div>
                </div>

                <div x-data="{ open: false }" class="bg-white rounded-xl border border-accent-light/40 overflow-hidden">
                    <button @click="open = !open" class="w-full px-6 py-4 text-left flex items-center justify-between hover:bg-accent-light/10 transition-colors">
                        <span class="font-medium text-brown">What payment methods do you accept?</span>
                        <svg class="w-5 h-5 text-brown-light transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="open" x-collapse>
                        <div class="px-6 pb-4 text-sm text-brown-light leading-relaxed">
                            We accept all major credit/debit cards, eSewa, Khalti, and bank transfers. All payments are processed securely through our trusted payment partners.
                        </div>
                    </div>
                </div>

                <div x-data="{ open: false }" class="bg-white rounded-xl border border-accent-light/40 overflow-hidden">
                    <button @click="open = !open" class="w-full px-6 py-4 text-left flex items-center justify-between hover:bg-accent-light/10 transition-colors">
                        <span class="font-medium text-brown">What happens if I exceed my plan limits?</span>
                        <svg class="w-5 h-5 text-brown-light transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="open" x-collapse>
                        <div class="px-6 pb-4 text-sm text-brown-light leading-relaxed">
                            We'll notify you when you're approaching your limits. If you exceed them, you can either upgrade your plan or we'll work with you to find a solution that fits your needs.
                        </div>
                    </div>
                </div>

                <div x-data="{ open: false }" class="bg-white rounded-xl border border-accent-light/40 overflow-hidden">
                    <button @click="open = !open" class="w-full px-6 py-4 text-left flex items-center justify-between hover:bg-accent-light/10 transition-colors">
                        <span class="font-medium text-brown">Can I cancel anytime?</span>
                        <svg class="w-5 h-5 text-brown-light transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="open" x-collapse>
                        <div class="px-6 pb-4 text-sm text-brown-light leading-relaxed">
                            Absolutely. There are no long-term contracts or cancellation fees. You can cancel your subscription at any time from your dashboard.
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-20 text-center">
            <div class="bg-gradient-to-r from-olive to-olive-dark rounded-2xl p-8 lg:p-12">
                <h3 class="text-2xl md:text-3xl font-serif font-bold text-white mb-4">Need a custom solution?</h3>
                <p class="text-cream-sidebar/80 mb-6 max-w-xl mx-auto">We offer enterprise plans for large restaurant chains and hotel groups with custom features and dedicated support.</p>
                <a href="mailto:hello@hamromenu.com" class="inline-flex items-center px-8 py-3 bg-white text-olive font-semibold rounded-lg hover:bg-cream transition-all duration-200 hover:shadow-lg">
                    Contact Us
                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </a>
            </div>
        </div>
    </div>
</section>

@endsection
