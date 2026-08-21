@extends('layouts.dashboard')

@section('title', 'Payment History')
@section('page-title', 'Payment History')

@section('sidebar-links')
    @include('admin._sidebar')
@endsection

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div>
        <h2 class="text-xl font-bold text-[#3D2100]">Payment History</h2>
        <p class="text-sm text-[#333]/60 mt-0.5">View all payment transactions</p>
    </div>

    {{-- Filters --}}
    <div class="bg-white rounded-xl border border-[#EEE0CC] p-4">
        <form method="GET" action="{{ url('/dashboard/admin/payments') }}" class="flex flex-col sm:flex-row gap-3">
            <select name="method" class="px-4 py-2.5 text-sm border border-[#EEE0CC] rounded-lg focus:ring-2 focus:ring-[#607456]/20 focus:border-[#607456] outline-none bg-white">
                <option value="">All Methods</option>
                <option value="esewa" {{ request('method') === 'esewa' ? 'selected' : '' }}>eSewa</option>
                <option value="khalti" {{ request('method') === 'khalti' ? 'selected' : '' }}>Khalti</option>
                <option value="bank_transfer" {{ request('method') === 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                <option value="cash" {{ request('method') === 'cash' ? 'selected' : '' }}>Cash</option>
            </select>
            <select name="status" class="px-4 py-2.5 text-sm border border-[#EEE0CC] rounded-lg focus:ring-2 focus:ring-[#607456]/20 focus:border-[#607456] outline-none bg-white">
                <option value="">All Status</option>
                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Failed</option>
                <option value="refunded" {{ request('status') === 'refunded' ? 'selected' : '' }}>Refunded</option>
            </select>
            <button type="submit" class="px-6 py-2.5 bg-[#607456] text-white text-sm font-medium rounded-lg hover:bg-[#607456]/90 transition-colors">Filter</button>
        </form>
    </div>

    {{-- Payments Table --}}
    <div class="bg-white rounded-xl border border-[#EEE0CC] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-[#EEE0CC]/30">
                    <tr>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-[#3D2100]">Date</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-[#3D2100]">Restaurant</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-[#3D2100]">Order #</th>
                        <th class="text-right px-5 py-3 text-xs font-semibold text-[#3D2100]">Amount</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-[#3D2100]">Method</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-[#3D2100]">Status</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-[#3D2100]">Transaction ID</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EEE0CC]">
                    @forelse($payments ?? [] as $payment)
                        <tr class="hover:bg-[#EEE0CC]/10">
                            <td class="px-5 py-3 text-[#333]/60">{{ ($payment->created_at ?? now())->format('M d, Y H:i') }}</td>
                            <td class="px-5 py-3 font-medium text-[#3D2100]">{{ $payment->restaurant->name ?? 'N/A' }}</td>
                            <td class="px-5 py-3 text-[#333]/70">#{{ $payment->order_number ?? 'N/A' }}</td>
                            <td class="px-5 py-3 text-right font-medium text-[#3D2100]">Rs. {{ number_format($payment->amount ?? 0) }}</td>
                            <td class="px-5 py-3">
                                @php
                                    $methodColors = [
                                        'esewa' => 'bg-green-100 text-green-700',
                                        'khalti' => 'bg-purple-100 text-purple-700',
                                        'bank_transfer' => 'bg-blue-100 text-blue-700',
                                        'cash' => 'bg-gray-100 text-gray-600',
                                    ];
                                @endphp
                                <span class="inline-flex px-2 py-0.5 text-xs font-medium rounded-full {{ $methodColors[$payment->method ?? 'cash'] ?? 'bg-gray-100 text-gray-600' }}">
                                    {{ ucfirst(str_replace('_', ' ', $payment->method ?? 'cash')) }}
                                </span>
                            </td>
                            <td class="px-5 py-3">
                                @php
                                    $statusColors = [
                                        'completed' => 'bg-green-100 text-green-700',
                                        'pending' => 'bg-yellow-100 text-yellow-700',
                                        'failed' => 'bg-red-100 text-red-700',
                                        'refunded' => 'bg-blue-100 text-blue-700',
                                    ];
                                @endphp
                                <span class="inline-flex px-2 py-0.5 text-xs font-semibold rounded-full {{ $statusColors[$payment->status ?? 'pending'] ?? 'bg-gray-100 text-gray-600' }}">
                                    {{ ucfirst($payment->status ?? 'pending') }}
                                </span>
                            </td>
                            <td class="px-5 py-3 text-xs text-[#333]/50 font-mono">{{ $payment->transaction_id ?? 'N/A' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center text-[#333]/40">
                                <div class="flex flex-col items-center">
                                    <svg class="w-12 h-12 text-[#333]/20 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                    <p class="font-medium">No payments found</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(isset($payments) && $payments->hasPages())
            <div class="px-5 py-4 border-t border-[#EEE0CC]">
                {{ $payments->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
