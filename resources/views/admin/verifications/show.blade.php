@extends('layouts.dashboard')

@section('title', 'Verification Review')
@section('page-title', $restaurant->name ?? 'Verification Review')

@section('sidebar-links')
    @include('admin._sidebar')
@endsection

@section('content')
<div class="space-y-6">

    {{-- Back Link --}}
    <a href="{{ route('dashboard.admin.verifications.index') }}" class="inline-flex items-center gap-2 text-sm text-[#607456] hover:underline font-medium">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Back to Verifications
    </a>

    {{-- Status Badge --}}
    <div>
        @if(($restaurant->status ?? '') === 'pending')
            <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-700">Pending Review</span>
        @elseif(($restaurant->status ?? '') === 'rejected')
            <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-700">Rejected</span>
        @else
            <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">Approved</span>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Left Column: Restaurant, Owner & Verification Info --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Restaurant Info Card --}}
            <div class="bg-white rounded-xl border border-[#EEE0CC] p-6">
                <h3 class="text-lg font-bold text-[#3D2100] mb-4">Restaurant Information</h3>
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-16 h-16 bg-[#607456]/10 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-8 h-8 text-[#607456]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                    <div>
                        <h4 class="text-xl font-bold text-[#3D2100]">{{ $restaurant->name ?? 'N/A' }}</h4>
                        <p class="text-sm text-[#333]/60">{{ $restaurant->slug ?? '' }}</p>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs text-[#333]/50 mb-1">Cuisine Type</p>
                        <p class="text-sm font-medium text-[#3D2100]">{{ $restaurant->cuisine_type ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-[#333]/50 mb-1">Phone</p>
                        <p class="text-sm font-medium text-[#3D2100]">{{ $restaurant->phone ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-[#333]/50 mb-1">Email</p>
                        <p class="text-sm font-medium text-[#3D2100]">{{ $restaurant->email ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-[#333]/50 mb-1">Address</p>
                        <p class="text-sm font-medium text-[#3D2100]">{{ $restaurant->address ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>

            {{-- Owner Info --}}
            <div class="bg-white rounded-xl border border-[#EEE0CC] p-6">
                <h3 class="text-lg font-bold text-[#3D2100] mb-4">Owner Information</h3>
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-[#607456]/10 flex items-center justify-center text-[#607456] font-semibold text-lg">
                        {{ substr($restaurant->owner->name ?? 'U', 0, 1) }}
                    </div>
                    <div>
                        <p class="font-medium text-[#3D2100]">{{ $restaurant->owner->name ?? 'N/A' }}</p>
                        <p class="text-sm text-[#333]/60">{{ $restaurant->owner->email ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>

            {{-- Business Verification Section --}}
            <div class="bg-white rounded-xl border border-[#EEE0CC] p-6">
                <h3 class="text-lg font-bold text-[#3D2100] mb-4">Business Verification</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs text-[#333]/50 mb-1">Business Registration Number</p>
                        <p class="text-sm font-medium text-[#3D2100]">{{ $restaurant->business_registration_number ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-[#333]/50 mb-1">Tax Number</p>
                        <p class="text-sm font-medium text-[#3D2100]">{{ $restaurant->tax_number ?? 'N/A' }}</p>
                    </div>
                </div>

                {{-- Business Certificate --}}
                @if($restaurant->business_certificate)
                    <div class="mt-6">
                        <p class="text-xs text-[#333]/50 mb-2">Business Certificate</p>
                        <a href="{{ asset('storage/' . $restaurant->business_certificate) }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium rounded-lg border border-[#EEE0CC] hover:bg-[#607456]/5 hover:border-[#607456]/30 transition-all text-[#333]/70">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            View Certificate
                        </a>
                        @if(pathinfo($restaurant->business_certificate, PATHINFO_EXTENSION) === 'pdf')
                            <div class="mt-3 border border-[#EEE0CC] rounded-lg overflow-hidden">
                                <iframe src="{{ asset('storage/' . $restaurant->business_certificate) }}" class="w-full h-96" frameborder="0"></iframe>
                            </div>
                        @else
                            <div class="mt-3 border border-[#EEE0CC] rounded-lg overflow-hidden">
                                <img src="{{ asset('storage/' . $restaurant->business_certificate) }}" alt="Business Certificate" class="max-w-full h-auto max-h-96 object-contain">
                            </div>
                        @endif
                    </div>
                @endif

                {{-- Owner Photo --}}
                @if($restaurant->owner_photo)
                    <div class="mt-6">
                        <p class="text-xs text-[#333]/50 mb-2">Owner Photo</p>
                        <div class="border border-[#EEE0CC] rounded-lg overflow-hidden inline-block">
                            <img src="{{ asset('storage/' . $restaurant->owner_photo) }}" alt="Owner Photo" class="max-w-full h-auto max-h-48 object-contain">
                        </div>
                    </div>
                @endif

                {{-- Restaurant Photos --}}
                @if($restaurant->restaurant_photos && count($restaurant->restaurant_photos) > 0)
                    <div class="mt-6">
                        <p class="text-xs text-[#333]/50 mb-2">Restaurant Photos</p>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                            @foreach($restaurant->restaurant_photos as $photo)
                                <div class="border border-[#EEE0CC] rounded-lg overflow-hidden">
                                    <img src="{{ asset('storage/' . $photo) }}" alt="Restaurant Photo" class="w-full h-32 object-cover">
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            {{-- Rejection Reason --}}
            @if(($restaurant->status ?? '') === 'rejected' && $restaurant->rejection_reason)
                <div class="bg-red-50 rounded-xl border border-red-200 p-6">
                    <h3 class="text-lg font-bold text-red-700 mb-2">Rejection Reason</h3>
                    <p class="text-sm text-red-600">{{ $restaurant->rejection_reason }}</p>
                </div>
            @endif
        </div>

        {{-- Right Column: Actions --}}
        <div class="space-y-6">

            {{-- Approve Form --}}
            @if(($restaurant->status ?? '') !== 'approved')
                <div class="bg-white rounded-xl border border-[#EEE0CC] p-6">
                    <h3 class="text-lg font-bold text-[#3D2100] mb-4">Approve Verification</h3>
                    <form method="POST" action="{{ route('dashboard.admin.verifications.approve', $restaurant) }}">
                        @csrf
                        <p class="text-sm text-[#333]/60 mb-4">Approving this restaurant will grant them verified status on the platform.</p>
                        <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-medium rounded-lg bg-green-600 text-white hover:bg-green-700 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Approve Restaurant
                        </button>
                    </form>
                </div>
            @endif

            {{-- Reject Form --}}
            @if(($restaurant->status ?? '') !== 'rejected')
                <div class="bg-white rounded-xl border border-[#EEE0CC] p-6">
                    <h3 class="text-lg font-bold text-[#3D2100] mb-4">Reject Verification</h3>
                    <form method="POST" action="{{ route('dashboard.admin.verifications.reject', $restaurant) }}">
                        @csrf
                        @method('PUT')
                        <div class="mb-4">
                            <label for="rejection_reason" class="block text-xs text-[#333]/50 mb-1">Rejection Reason <span class="text-red-500">*</span></label>
                            <textarea id="rejection_reason" name="rejection_reason" rows="4" required class="w-full px-4 py-2.5 text-sm border border-[#EEE0CC] rounded-lg focus:ring-2 focus:ring-red-500/20 focus:border-red-500 outline-none resize-none" placeholder="Provide a reason for rejection..."></textarea>
                        </div>
                        <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-medium rounded-lg border border-red-200 hover:bg-red-50 hover:border-red-300 transition-all text-red-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                            Reject Restaurant
                        </button>
                    </form>
                </div>
            @endif

            {{-- Already Processed --}}
            @if(($restaurant->status ?? '') === 'approved')
                <div class="bg-green-50 rounded-xl border border-green-200 p-6">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <p class="font-medium text-green-700">Already Approved</p>
                            <p class="text-xs text-green-600">This restaurant has been verified.</p>
                        </div>
                    </div>
                </div>
            @elseif(($restaurant->status ?? '') === 'rejected')
                <div class="bg-red-50 rounded-xl border border-red-200 p-6">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <p class="font-medium text-red-700">Already Rejected</p>
                            <p class="text-xs text-red-600">This verification was rejected.</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
