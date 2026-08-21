@extends('layouts.dashboard')

@section('title', 'Subscription Details')
@section('page-title', 'Subscription Details')

@section('sidebar-links')
    @include('admin._sidebar')
@endsection

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ url('/dashboard/admin/subscriptions') }}" class="text-sm text-[#607456] hover:underline">← Back to Subscriptions</a>
    </div>

    <div class="bg-white rounded-xl border border-[#EEE0CC] p-6">
        <h2 class="text-xl font-bold text-[#3D2100] mb-4">Subscription #{{ $subscription->id }}</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <p class="text-sm text-[#333]/60">Restaurant</p>
                <p class="font-medium text-[#3D2100]">{{ $subscription->restaurant->name ?? 'N/A' }}</p>
            </div>
            <div>
                <p class="text-sm text-[#333]/60">Plan</p>
                <p class="font-medium text-[#3D2100]">{{ $subscription->plan->name ?? 'N/A' }}</p>
            </div>
            <div>
                <p class="text-sm text-[#333]/60">Status</p>
                <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium
                    {{ $subscription->status === 'active' ? 'bg-green-100 text-green-700' :
                       ($subscription->status === 'cancelled' ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-700') }}">
                    {{ ucfirst($subscription->status) }}
                </span>
            </div>
            <div>
                <p class="text-sm text-[#333]/60">Price</p>
                <p class="font-medium text-[#3D2100]">${{ number_format($subscription->plan->price ?? 0, 2) }}</p>
            </div>
            <div>
                <p class="text-sm text-[#333]/60">Starts At</p>
                <p class="font-medium text-[#3D2100]">{{ $subscription->starts_at?->format('M d, Y') ?? 'N/A' }}</p>
            </div>
            <div>
                <p class="text-sm text-[#333]/60">Expires At</p>
                <p class="font-medium text-[#3D2100]">{{ $subscription->expires_at?->format('M d, Y') ?? 'N/A' }}</p>
            </div>
            @if($subscription->cancelled_at)
            <div>
                <p class="text-sm text-[#333]/60">Cancelled At</p>
                <p class="font-medium text-[#3D2100]">{{ $subscription->cancelled_at->format('M d, Y') }}</p>
            </div>
            @endif
        </div>
    </div>

    @if($subscription->payments->count())
    <div class="bg-white rounded-xl border border-[#EEE0CC] p-6">
        <h3 class="text-lg font-bold text-[#3D2100] mb-4">Payment History</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-[#EEE0CC]">
                        <th class="text-left py-3 px-4 font-medium text-[#333]/70">ID</th>
                        <th class="text-left py-3 px-4 font-medium text-[#333]/70">Amount</th>
                        <th class="text-left py-3 px-4 font-medium text-[#333]/70">Method</th>
                        <th class="text-left py-3 px-4 font-medium text-[#333]/70">Status</th>
                        <th class="text-left py-3 px-4 font-medium text-[#333]/70">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($subscription->payments as $payment)
                    <tr class="border-b border-[#EEE0CC]/50">
                        <td class="py-3 px-4">{{ $payment->id }}</td>
                        <td class="py-3 px-4">${{ number_format($payment->amount, 2) }}</td>
                        <td class="py-3 px-4">{{ ucfirst($payment->payment_method) }}</td>
                        <td class="py-3 px-4">
                            <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium
                                {{ $payment->status === 'completed' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                                {{ ucfirst($payment->status) }}
                            </span>
                        </td>
                        <td class="py-3 px-4">{{ $payment->paid_at?->format('M d, Y') ?? 'N/A' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection
