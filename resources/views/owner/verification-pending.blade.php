@extends('layouts.app')

@section('title', 'Verification Pending - HamroMenu')

@section('content')
<section class="min-h-screen bg-[#FFFDF1] pt-24 pb-16">
    <div class="section-container">
        <div class="max-w-2xl mx-auto">
            <div class="bg-white rounded-2xl shadow-lg border border-[#FFCE99]/40 p-8 md:p-12 text-center">
                @if(($restaurant->status ?? '') === 'rejected')
                    <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </div>
                    <h1 class="text-2xl md:text-3xl font-serif font-bold text-[#562F00] mb-3">Verification Rejected</h1>
                    <p class="text-[#8B5E34] mb-6">Unfortunately, your restaurant verification was not approved.</p>

                    @if($restaurant->rejection_reason ?? false)
                        <div class="bg-red-50 border border-red-200 rounded-xl p-5 mb-6 text-left">
                            <p class="text-sm font-semibold text-red-700 mb-2">Reason for rejection:</p>
                            <p class="text-sm text-red-600">{{ $restaurant->rejection_reason }}</p>
                        </div>
                    @endif

                    <div class="bg-[#FFFDF1] rounded-xl p-5 mb-8 text-left">
                        <h3 class="font-serif font-bold text-[#562F00] mb-3">What you submitted:</h3>
                        <div class="space-y-2 text-sm">
                            @if($restaurant->business_registration_number ?? false)
                                <div class="flex justify-between">
                                    <span class="text-[#8B5E34]">Business Reg. Number</span>
                                    <span class="font-medium text-[#562F00]">{{ $restaurant->business_registration_number }}</span>
                                </div>
                            @endif
                            @if($restaurant->tax_number ?? false)
                                <div class="flex justify-between">
                                    <span class="text-[#8B5E34]">Tax Number</span>
                                    <span class="font-medium text-[#562F00]">{{ $restaurant->tax_number }}</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <a href="{{ route('dashboard.onboarding') }}" class="inline-flex items-center gap-2 px-8 py-3 bg-[#FF9644] text-white font-semibold rounded-lg transition-all duration-300 hover:bg-[#E8833A] hover:shadow-lg">
                        Re-submit Documents
                    </a>

                @elseif(($restaurant->status ?? '') === 'suspended')
                    <div class="w-20 h-20 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                    </div>
                    <h1 class="text-2xl md:text-3xl font-serif font-bold text-[#562F00] mb-3">Restaurant Suspended</h1>
                    <p class="text-[#8B5E34] mb-8">Your restaurant has been suspended. Please contact support for more information.</p>

                @else
                    <div class="w-20 h-20 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h1 class="text-2xl md:text-3xl font-serif font-bold text-[#562F00] mb-3">Verification Pending</h1>
                    <p class="text-[#8B5E34] mb-8">Your restaurant <strong>{{ $restaurant->name ?? '' }}</strong> has been submitted for verification. Our team is reviewing your application.</p>

                    <div class="bg-[#FFFDF1] rounded-xl p-6 mb-8 text-left">
                        <h3 class="font-serif font-bold text-[#562F00] mb-4">Your Submission</h3>
                        <div class="space-y-3 text-sm">
                            @if($restaurant->business_registration_number ?? false)
                                <div class="flex justify-between">
                                    <span class="text-[#8B5E34]">Business Reg. Number</span>
                                    <span class="font-medium text-[#562F00]">{{ $restaurant->business_registration_number }}</span>
                                </div>
                            @endif
                            @if($restaurant->tax_number ?? false)
                                <div class="flex justify-between">
                                    <span class="text-[#8B5E34]">Tax Number</span>
                                    <span class="font-medium text-[#562F00]">{{ $restaurant->tax_number }}</span>
                                </div>
                            @endif
                            @if($restaurant->submitted_at ?? false)
                                <div class="flex justify-between">
                                    <span class="text-[#8B5E34]">Submitted</span>
                                    <span class="font-medium text-[#562F00]">{{ $restaurant->submitted_at->format('M d, Y') }}</span>
                                </div>
                            @endif
                            <div class="flex justify-between">
                                <span class="text-[#8B5E34]">Status</span>
                                <span class="px-2.5 py-0.5 bg-yellow-100 text-yellow-700 rounded-full text-xs font-bold">Pending Review</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 justify-center">
                        <a href="{{ route('dashboard.onboarding') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3 border-2 border-[#FFCE99] text-[#562F00] font-semibold rounded-lg transition-all duration-300 hover:border-[#FF9644] hover:text-[#FF9644]">
                            Edit Submission
                        </a>
                    </div>
                @endif

                <div class="mt-8 pt-6 border-t border-[#FFCE99]/30">
                    <p class="text-sm text-[#8B5E34]/60">
                        Questions? Contact us at <a href="mailto:support@hamromenu.com" class="text-[#FF9644] hover:text-[#E8833A] font-medium">support@hamromenu.com</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
