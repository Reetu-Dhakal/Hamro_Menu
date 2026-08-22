@extends('layouts.app')

@section('title', 'Onboarding - HamroMenu')

@section('content')
<div class="min-h-screen bg-cream pt-20 pb-12" x-data="onboardingWizard({{ $step }})">

    <div class="max-w-3xl mx-auto px-4 sm:px-6">

        {{-- Step Indicators --}}
        <div class="mb-8">
            <div class="flex items-center justify-between">
                @foreach(['Account', 'Info', 'Verify', 'Brand', 'Plan', 'Menu', 'Items', 'Tables', 'Done'] as $index => $stepName)
                    @php $stepNum = $index + 1; @endphp
                    <div class="flex flex-col items-center flex-1 {{ !$loop->last ? 'relative' : '' }}">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold transition-all duration-300
                            {{ $stepNum < $currentStep ? 'bg-olive text-white' : ($stepNum === $currentStep ? 'bg-olive text-white ring-4 ring-olive/20' : 'bg-gray-200 text-gray-500') }}">
                            @if($stepNum < $currentStep)
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            @else
                                {{ $stepNum }}
                            @endif
                        </div>
                        <span class="text-[10px] sm:text-xs text-brown-light/60 mt-1.5 text-center hidden sm:block">{{ $stepName }}</span>
                        @if(!$loop->last)
                            <div class="absolute top-4 left-1/2 w-full h-0.5 {{ $stepNum < $currentStep ? 'bg-olive' : 'bg-gray-200' }} hidden sm:block" style="transform: translateX(50%);"></div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Step Content --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

            {{-- Step 1: Account (Already done) --}}
            <div x-show="currentStep === 1" x-transition class="p-8 text-center">
                <div class="w-16 h-16 rounded-2xl bg-green-100 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </div>
                <h2 class="text-2xl font-serif font-bold text-brown-dark mb-2">Account Created!</h2>
                <p class="text-brown-light/70 mb-6">Your account has been set up. Let's configure your restaurant.</p>
                <button @click="nextStep()" class="px-6 py-3 bg-olive text-white font-medium rounded-lg hover:bg-olive-dark transition-colors">
                    Continue
                </button>
            </div>

            {{-- Step 2: Restaurant Info --}}
            <div x-show="currentStep === 2" x-transition class="p-8">
                <h2 class="text-2xl font-serif font-bold text-brown-dark mb-2">Restaurant Information</h2>
                <p class="text-sm text-brown-light/70 mb-6">Tell us about your restaurant.</p>

                <form action="{{ route('dashboard.onboarding.restaurant') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-brown-dark mb-1.5">Restaurant Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" required value="{{ $restaurant->name ?? '' }}"
                            class="w-full rounded-lg border-gray-300 border shadow-sm focus:border-olive focus:ring-olive text-sm" placeholder="Your restaurant name">
                        @error('name')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-brown-dark mb-1.5">Cuisine Type</label>
                            <input type="text" name="cuisine" value="{{ $restaurant->cuisine ?? '' }}"
                                class="w-full rounded-lg border-gray-300 border shadow-sm focus:border-olive focus:ring-olive text-sm" placeholder="e.g., Nepali">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-brown-dark mb-1.5">City</label>
                            <input type="text" name="city" value="{{ $restaurant->city ?? '' }}"
                                class="w-full rounded-lg border-gray-300 border shadow-sm focus:border-olive focus:ring-olive text-sm" placeholder="e.g., Kathmandu">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-brown-dark mb-1.5">Description</label>
                        <textarea name="description" rows="2"
                            class="w-full rounded-lg border-gray-300 border shadow-sm focus:border-olive focus:ring-olive text-sm" placeholder="Brief description of your restaurant...">{{ $restaurant->description ?? '' }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-brown-dark mb-1.5">Address</label>
                        <input type="text" name="address" value="{{ $restaurant->address ?? '' }}"
                            class="w-full rounded-lg border-gray-300 border shadow-sm focus:border-olive focus:ring-olive text-sm">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-brown-dark mb-1.5">Phone</label>
                            <input type="text" name="phone" value="{{ $restaurant->phone ?? '' }}"
                                class="w-full rounded-lg border-gray-300 border shadow-sm focus:border-olive focus:ring-olive text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-brown-dark mb-1.5">Email</label>
                            <input type="email" name="email" value="{{ $restaurant->email ?? '' }}"
                                class="w-full rounded-lg border-gray-300 border shadow-sm focus:border-olive focus:ring-olive text-sm">
                        </div>
                    </div>

                    <div class="flex justify-end pt-4">
                        <button type="submit" class="px-6 py-3 bg-olive text-white font-medium rounded-lg hover:bg-olive-dark transition-colors">
                            Save & Continue
                        </button>
                    </div>
                </form>
            </div>

            {{-- Step 3: Branding --}}
            <div x-show="currentStep === 9" x-transition class="p-8">
                <h2 class="text-2xl font-serif font-bold text-brown-dark mb-2">Branding</h2>
                <p class="text-sm text-brown-light/70 mb-6">Upload your restaurant's logo and cover image.</p>

                <form action="{{ route('dashboard.onboarding.branding') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-brown-dark mb-2">Logo</label>
                            <input type="file" name="logo" accept="image/*" class="w-full rounded-lg border-gray-300 border shadow-sm focus:border-olive focus:ring-olive text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-brown-dark mb-2">Cover Image</label>
                            <input type="file" name="cover_image" accept="image/*" class="w-full rounded-lg border-gray-300 border shadow-sm focus:border-olive focus:ring-olive text-sm">
                        </div>
                    </div>

                    <div class="flex justify-between pt-4">
                        <button type="button" @click="prevStep()" class="px-6 py-3 bg-gray-100 text-brown-light font-medium rounded-lg hover:bg-gray-200 transition-colors">
                            Back
                        </button>
                        <button type="submit" class="px-6 py-3 bg-olive text-white font-medium rounded-lg hover:bg-olive-dark transition-colors">
                            Save & Continue
                        </button>
                    </div>
                </form>
            </div>

            {{-- Step 4: Select Plan --}}
            <div x-show="currentStep === 9" x-transition class="p-8">
                <h2 class="text-2xl font-serif font-bold text-brown-dark mb-2">Choose a Plan</h2>
                <p class="text-sm text-brown-light/70 mb-6">Select the plan that works best for your restaurant.</p>

                @if(isset($plans))
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                        @foreach($plans as $plan)
                            <form action="{{ route('dashboard.onboarding.plan') }}" method="POST">
                                @csrf
                                <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                                <button type="submit" class="w-full text-left p-4 border-2 border-gray-200 rounded-xl hover:border-olive transition-colors {{ $restaurant->activeSubscription?->plan_id === $plan->id ? 'border-olive bg-olive/5' : '' }}">
                                    <div class="flex items-center justify-between mb-2">
                                        <h4 class="font-serif font-bold text-brown-dark">{{ $plan->name }}</h4>
                                        @if($restaurant->activeSubscription?->plan_id === $plan->id)
                                            <span class="text-xs font-medium text-olive">Selected</span>
                                        @endif
                                    </div>
                                    <p class="text-lg font-bold text-brown-dark mb-2">Rs. {{ number_format($plan->price, 0) }}<span class="text-sm font-normal text-brown-light/60">/{{ $plan->billing_period === 'monthly' ? 'mo' : 'yr' }}</span></p>
                                    <div class="space-y-1 text-xs text-brown-light/60">
                                        <p>{{ $plan->menu_item_limit }} menu items</p>
                                        <p>{{ $plan->table_limit }} tables</p>
                                        <p>{{ $plan->staff_limit }} staff</p>
                                    </div>
                                </button>
                            </form>
                        @endforeach
                    </div>
                @endif

                <div class="flex justify-between">
                    <button @click="prevStep()" class="px-6 py-3 bg-gray-100 text-brown-light font-medium rounded-lg hover:bg-gray-200 transition-colors">
                        Back
                    </button>
                    @if($restaurant->activeSubscription)
                        <button @click="nextStep()" class="px-6 py-3 bg-olive text-white font-medium rounded-lg hover:bg-olive-dark transition-colors">
                            Continue
                        </button>
                    @endif
                </div>
            </div>

            {{-- Step 5: First Category --}}
            <div x-show="currentStep === 9" x-transition class="p-8">
                <h2 class="text-2xl font-serif font-bold text-brown-dark mb-2">Create Your First Category</h2>
                <p class="text-sm text-brown-light/70 mb-6">Organize your menu with categories.</p>

                <form action="{{ route('dashboard.onboarding.category') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-brown-dark mb-1.5">Category Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" required
                            class="w-full rounded-lg border-gray-300 border shadow-sm focus:border-olive focus:ring-olive text-sm" placeholder="e.g., Appetizers, Main Course">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-brown-dark mb-1.5">Description</label>
                        <textarea name="description" rows="2"
                            class="w-full rounded-lg border-gray-300 border shadow-sm focus:border-olive focus:ring-olive text-sm" placeholder="Optional description..."></textarea>
                    </div>

                    <div class="flex justify-between pt-4">
                        <button type="button" @click="prevStep()" class="px-6 py-3 bg-gray-100 text-brown-light font-medium rounded-lg hover:bg-gray-200 transition-colors">
                            Back
                        </button>
                        <div class="flex gap-2">
                            <button type="button" @click="nextStep()" class="px-6 py-3 bg-gray-100 text-brown-light font-medium rounded-lg hover:bg-gray-200 transition-colors">
                                Skip
                            </button>
                            <button type="submit" class="px-6 py-3 bg-olive text-white font-medium rounded-lg hover:bg-olive-dark transition-colors">
                                Add Category
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            {{-- Step 6: Add Menu Items --}}
            <div x-show="currentStep === 9" x-transition class="p-8">
                <h2 class="text-2xl font-serif font-bold text-brown-dark mb-2">Add Menu Items</h2>
                <p class="text-sm text-brown-light/70 mb-6">Add your first menu items to get started.</p>

                <form action="{{ route('dashboard.onboarding.items') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-brown-dark mb-1.5">Category <span class="text-red-500">*</span></label>
                        <select name="category_id" required class="w-full rounded-lg border-gray-300 border shadow-sm focus:border-olive focus:ring-olive text-sm">
                            <option value="">Select category</option>
                            @if(isset($restaurant))
                                @foreach($restaurant->categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-brown-dark mb-1.5">Item Name <span class="text-red-500">*</span></label>
                            <input type="text" name="name" required
                                class="w-full rounded-lg border-gray-300 border shadow-sm focus:border-olive focus:ring-olive text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-brown-dark mb-1.5">Price (Rs.) <span class="text-red-500">*</span></label>
                            <input type="number" name="price" required step="0.01" min="0"
                                class="w-full rounded-lg border-gray-300 border shadow-sm focus:border-olive focus:ring-olive text-sm">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-brown-dark mb-1.5">Description</label>
                        <textarea name="description" rows="2"
                            class="w-full rounded-lg border-gray-300 border shadow-sm focus:border-olive focus:ring-olive text-sm"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-brown-dark mb-1.5">Image</label>
                        <input type="file" name="image" accept="image/*" class="w-full rounded-lg border-gray-300 border shadow-sm focus:border-olive focus:ring-olive text-sm">
                    </div>

                    <div class="flex justify-between pt-4">
                        <button type="button" @click="prevStep()" class="px-6 py-3 bg-gray-100 text-brown-light font-medium rounded-lg hover:bg-gray-200 transition-colors">
                            Back
                        </button>
                        <div class="flex gap-2">
                            <button type="button" @click="nextStep()" class="px-6 py-3 bg-gray-100 text-brown-light font-medium rounded-lg hover:bg-gray-200 transition-colors">
                                Skip
                            </button>
                            <button type="submit" class="px-6 py-3 bg-olive text-white font-medium rounded-lg hover:bg-olive-dark transition-colors">
                                Add Item
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            {{-- Step 7: Create Tables --}}
            <div x-show="currentStep === 9" x-transition class="p-8">
                <h2 class="text-2xl font-serif font-bold text-brown-dark mb-2">Create Tables</h2>
                <p class="text-sm text-brown-light/70 mb-6">Set up your tables with QR codes for easy ordering.</p>

                <form action="{{ route('dashboard.onboarding.tables') }}" method="POST" class="space-y-4">
                    @csrf
                    <div x-data="{ tables: [{ name: '', number: 1, capacity: 4 }] }">
                        <template x-for="(table, index) in tables" :key="index">
                            <div class="flex items-end gap-3 mb-3 p-3 bg-gray-50 rounded-lg">
                                <div class="flex-1">
                                    <label class="block text-xs font-medium text-brown-light/70 mb-1">Table Number</label>
                                    <input type="number" :name="'tables[' + index + '][number]'" x-model="table.number" required min="1"
                                        class="w-full rounded-lg border-gray-300 border shadow-sm focus:border-olive focus:ring-olive text-sm">
                                </div>
                                <div class="flex-1">
                                    <label class="block text-xs font-medium text-brown-light/70 mb-1">Name</label>
                                    <input type="text" :name="'tables[' + index + '][name]'" x-model="table.name"
                                        class="w-full rounded-lg border-gray-300 border shadow-sm focus:border-olive focus:ring-olive text-sm" placeholder="Optional">
                                </div>
                                <div class="w-24">
                                    <label class="block text-xs font-medium text-brown-light/70 mb-1">Capacity</label>
                                    <input type="number" :name="'tables[' + index + '][capacity]'" x-model="table.capacity" required min="1" max="100"
                                        class="w-full rounded-lg border-gray-300 border shadow-sm focus:border-olive focus:ring-olive text-sm">
                                </div>
                                <button type="button" @click="tables.splice(index, 1)" x-show="tables.length > 1"
                                    class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-colors flex-shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </template>

                        <button type="button" @click="tables.push({ name: '', number: tables.length + 1, capacity: 4 })"
                            class="inline-flex items-center px-4 py-2 bg-olive/10 text-olive text-sm font-medium rounded-lg hover:bg-olive/20 transition-colors">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                            Add Table
                        </button>
                    </div>

                    <div class="flex justify-between pt-4">
                        <button type="button" @click="prevStep()" class="px-6 py-3 bg-gray-100 text-brown-light font-medium rounded-lg hover:bg-gray-200 transition-colors">
                            Back
                        </button>
                        <div class="flex gap-2">
                            <button type="button" @click="nextStep()" class="px-6 py-3 bg-gray-100 text-brown-light font-medium rounded-lg hover:bg-gray-200 transition-colors">
                                Skip
                            </button>
                            <button type="submit" class="px-6 py-3 bg-olive text-white font-medium rounded-lg hover:bg-olive-dark transition-colors">
                                Create Tables
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            {{-- Step 8: Completion --}}
            <div x-show="currentStep === 8" x-transition class="p-8 text-center">
                <div class="w-20 h-20 rounded-2xl bg-olive/10 flex items-center justify-center mx-auto mb-6">
                    <svg class="w-10 h-10 text-olive" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </div>
                <h2 class="text-3xl font-serif font-bold text-brown-dark mb-3">Congratulations!</h2>
                <p class="text-brown-light/70 mb-8 max-w-md mx-auto">
                    Your restaurant <strong>{{ $restaurant->name ?? '' }}</strong> is set up and ready to go. You can now start managing your menu, tables, and orders from the dashboard.
                </p>

                <form action="{{ route('dashboard.onboarding.complete') }}" method="POST">
                    @csrf
                    <button type="submit" class="px-8 py-3 bg-olive text-white font-medium rounded-lg hover:bg-olive-dark transition-colors shadow-sm">
                        Submit for Verification
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function onboardingWizard(initialStep) {
        return {
            currentStep: initialStep || 1,

            nextStep() {
                if (this.currentStep < 9) {
                    this.currentStep++;
                }
            },

            prevStep() {
                if (this.currentStep > 1) {
                    this.currentStep--;
                }
            }
        };
    }
</script>
@endsection
