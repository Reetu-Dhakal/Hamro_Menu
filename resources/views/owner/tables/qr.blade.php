@extends('layouts.dashboard')

@section('title', 'QR Code - Table ' . $table->number)
@section('page-title', 'Table QR Code')

@section('sidebar-links')
    @include('owner._sidebar')
@endsection

@section('content')
<div class="max-w-2xl mx-auto">

    {{-- Breadcrumb --}}
    <div class="mb-6">
        <a href="{{ route('dashboard.owner.tables.index') }}" class="inline-flex items-center text-sm text-olive hover:text-olive-dark transition-colors">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Back to Tables
        </a>
    </div>

    {{-- QR Code Card --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        {{-- Header --}}
        <div class="px-6 py-5 border-b border-gray-100 text-center">
            <h2 class="text-2xl font-serif font-bold text-brown-dark">
                Table {{ $table->number }}
                @if($table->name)
                    <span class="text-lg font-normal text-brown-light/60">({{ $table->name }})</span>
                @endif
            </h2>
            <p class="text-sm text-brown-light/60 mt-1">Capacity: {{ $table->capacity }} seats</p>
        </div>

        {{-- QR Code Display --}}
        <div class="p-8 flex flex-col items-center">
            <div class="bg-white p-4 rounded-2xl border-2 border-gray-100 shadow-sm mb-6">
                <div class="w-64 h-64 bg-gray-50 rounded-xl flex items-center justify-center">
                    {!! QrCode::size(240)->generate(route('qr.handle', [
                        'restaurantSlug' => $restaurant->slug,
                        'tableCode' => $table->qr_code,
                    ])) !!}
                </div>
            </div>

            {{-- URL Display --}}
            <div class="w-full max-w-md mb-6">
                <label class="block text-xs font-medium text-brown-light/50 uppercase tracking-wider mb-2 text-center">QR Code URL</label>
                <div class="flex items-center gap-2">
                    <input type="text" value="{{ route('qr.handle', ['restaurantSlug' => $restaurant->slug, 'tableCode' => $table->qr_code]) }}" readonly
                        class="flex-1 px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm text-brown-dark font-mono" id="qr-url">
                    <button onclick="copyUrl()" class="px-4 py-2.5 bg-olive/10 text-olive text-sm font-medium rounded-lg hover:bg-olive/20 transition-colors flex-shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                    </button>
                </div>
            </div>

            {{-- Instructions --}}
            <div class="bg-olive/5 rounded-xl p-4 mb-6 w-full max-w-md">
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg bg-olive/10 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-4 h-4 text-olive" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-brown-dark">How it works</p>
                        <p class="text-xs text-brown-light/60 mt-1">
                            Customers scan this QR code with their phone camera to access your restaurant's digital menu. They can browse items, place orders, and pay directly from their device.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="flex flex-col sm:flex-row items-center gap-3 w-full max-w-md">
                <a href="{{ route('dashboard.owner.tables.qr.download', $table) }}"
                    class="w-full sm:flex-1 inline-flex items-center justify-center px-5 py-3 bg-olive text-white text-sm font-medium rounded-lg hover:bg-olive-dark transition-colors shadow-sm">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    Download QR
                </a>
                <button onclick="printQR()"
                    class="w-full sm:flex-1 inline-flex items-center justify-center px-5 py-3 bg-olive/10 text-olive text-sm font-medium rounded-lg hover:bg-olive/20 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    Print QR
                </button>
                <form action="{{ route('dashboard.owner.tables.qr', $table) }}" method="POST" class="w-full sm:w-auto">
                    @csrf
                    <button type="submit" class="w-full inline-flex items-center justify-center px-5 py-3 bg-amber-50 text-amber-600 text-sm font-medium rounded-lg hover:bg-amber-100 transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        Regenerate
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Print-specific styles --}}
<style type="text/css" media="print">
    @media print {
        body * { visibility: hidden; }
        .print-area, .print-area * { visibility: visible; }
        .print-area { position: absolute; left: 0; top: 0; }
    }
</style>
@endsection

@section('scripts')
<script>
    function copyUrl() {
        const urlInput = document.getElementById('qr-url');
        urlInput.select();
        document.execCommand('copy');

        const btn = event.target.closest('button');
        const originalHtml = btn.innerHTML;
        btn.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>';
        setTimeout(() => { btn.innerHTML = originalHtml; }, 2000);
    }

    function printQR() {
        window.print();
    }
</script>
@endsection
