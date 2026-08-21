@extends('layouts.dashboard')

@section('title', 'Edit Restaurant')
@section('page-title', 'Restaurant Profile')

@section('sidebar-links')
    @include('owner._sidebar')
@endsection

@section('content')
<div class="max-w-4xl mx-auto" x-data="{ activeTab: 'basic' }">

    {{-- Page Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-serif font-bold text-brown-dark">Restaurant Profile</h2>
            <p class="text-sm text-brown-light/70 mt-1">Manage your restaurant information and branding.</p>
        </div>
    </div>

    {{-- Tabs --}}
    <div class="border-b border-gray-200 mb-6">
        <nav class="flex gap-6" aria-label="Tabs">
            <button @click="activeTab = 'basic'" :class="activeTab === 'basic' ? 'border-olive text-olive' : 'border-transparent text-brown-light/60 hover:text-brown-light hover:border-gray-300'" class="pb-3 px-1 border-b-2 text-sm font-medium transition-colors">
                Basic Info
            </button>
            <button @click="activeTab = 'branding'" :class="activeTab === 'branding' ? 'border-olive text-olive' : 'border-transparent text-brown-light/60 hover:text-brown-light hover:border-gray-300'" class="pb-3 px-1 border-b-2 text-sm font-medium transition-colors">
                Branding
            </button>
            <button @click="activeTab = 'hours'" :class="activeTab === 'hours' ? 'border-olive text-olive' : 'border-transparent text-brown-light/60 hover:text-brown-light hover:border-gray-300'" class="pb-3 px-1 border-b-2 text-sm font-medium transition-colors">
                Opening Hours
            </button>
            <button @click="activeTab = 'settings'" :class="activeTab === 'settings' ? 'border-olive text-olive' : 'border-transparent text-brown-light/60 hover:text-brown-light hover:border-gray-300'" class="pb-3 px-1 border-b-2 text-sm font-medium transition-colors">
                Settings
            </button>
        </nav>
    </div>

    {{-- Basic Info Tab --}}
    <div x-show="activeTab === 'basic'" x-transition>
        <form action="{{ route('dashboard.owner.restaurant.update') }}" method="POST" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 sm:p-8">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="sm:col-span-2">
                    <label for="name" class="block text-sm font-medium text-brown-dark mb-1.5">Restaurant Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name', $restaurant->name) }}" required
                        class="w-full rounded-lg border-gray-300 border shadow-sm focus:border-olive focus:ring-olive text-sm @error('name') border-red-300 @enderror">
                    @error('name')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="description" class="block text-sm font-medium text-brown-dark mb-1.5">Description</label>
                    <textarea name="description" id="description" rows="3"
                        class="w-full rounded-lg border-gray-300 border shadow-sm focus:border-olive focus:ring-olive text-sm @error('description') border-red-300 @enderror">{{ old('description', $restaurant->description) }}</textarea>
                    @error('description')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="cuisine" class="block text-sm font-medium text-brown-dark mb-1.5">Cuisine Type</label>
                    <input type="text" name="cuisine" id="cuisine" value="{{ old('cuisine', $restaurant->cuisine) }}"
                        class="w-full rounded-lg border-gray-300 border shadow-sm focus:border-olive focus:ring-olive text-sm @error('cuisine') border-red-300 @enderror" placeholder="e.g., Nepali, Chinese, Indian">
                    @error('cuisine')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="price_range" class="block text-sm font-medium text-brown-dark mb-1.5">Price Range (Rs.)</label>
                    <input type="number" name="price_range" id="price_range" value="{{ old('price_range', $restaurant->price_range) }}" step="0.01" min="0"
                        class="w-full rounded-lg border-gray-300 border shadow-sm focus:border-olive focus:ring-olive text-sm @error('price_range') border-red-300 @enderror" placeholder="Average price">
                    @error('price_range')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="address" class="block text-sm font-medium text-brown-dark mb-1.5">Address</label>
                    <input type="text" name="address" id="address" value="{{ old('address', $restaurant->address) }}"
                        class="w-full rounded-lg border-gray-300 border shadow-sm focus:border-olive focus:ring-olive text-sm @error('address') border-red-300 @enderror">
                    @error('address')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="city" class="block text-sm font-medium text-brown-dark mb-1.5">City</label>
                    <input type="text" name="city" id="city" value="{{ old('city', $restaurant->city) }}"
                        class="w-full rounded-lg border-gray-300 border shadow-sm focus:border-olive focus:ring-olive text-sm @error('city') border-red-300 @enderror">
                    @error('city')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="phone" class="block text-sm font-medium text-brown-dark mb-1.5">Phone</label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone', $restaurant->phone) }}"
                        class="w-full rounded-lg border-gray-300 border shadow-sm focus:border-olive focus:ring-olive text-sm @error('phone') border-red-300 @enderror">
                    @error('phone')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-brown-dark mb-1.5">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $restaurant->email) }}"
                        class="w-full rounded-lg border-gray-300 border shadow-sm focus:border-olive focus:ring-olive text-sm @error('email') border-red-300 @enderror">
                    @error('email')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="website" class="block text-sm font-medium text-brown-dark mb-1.5">Website</label>
                    <input type="url" name="website" id="website" value="{{ old('website', $restaurant->website) }}"
                        class="w-full rounded-lg border-gray-300 border shadow-sm focus:border-olive focus:ring-olive text-sm @error('website') border-red-300 @enderror" placeholder="https://">
                    @error('website')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-6 flex justify-end">
                <button type="submit" class="inline-flex items-center px-6 py-2.5 bg-olive text-white text-sm font-medium rounded-lg hover:bg-olive-dark transition-colors shadow-sm">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Save Changes
                </button>
            </div>
        </form>
    </div>

    {{-- Branding Tab --}}
    <div x-show="activeTab === 'branding'" x-transition>
        <form action="{{ route('dashboard.owner.restaurant.branding') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 sm:p-8">
            @csrf
            @method('POST')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                {{-- Logo Upload --}}
                <div>
                    <label class="block text-sm font-medium text-brown-dark mb-2">Restaurant Logo</label>
                    <div class="flex items-center gap-4">
                        <div class="w-20 h-20 rounded-xl bg-gray-50 border-2 border-dashed border-gray-200 flex items-center justify-center overflow-hidden flex-shrink-0">
                            @if($restaurant->logo)
                                <img src="{{ asset('storage/' . $restaurant->logo) }}" alt="Logo" class="w-full h-full object-cover">
                            @else
                                <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            @endif
                        </div>
                        <div class="flex-1">
                            <input type="file" name="logo" id="logo" accept="image/*" x-ref="logoInput"
                                class="hidden" @change="previewLogo($event)">
                            <button type="button" @click="$refs.logoInput.click()" class="inline-flex items-center px-4 py-2 bg-olive/10 text-olive text-sm font-medium rounded-lg hover:bg-olive/20 transition-colors">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                Upload Logo
                            </button>
                            <p class="text-xs text-brown-light/50 mt-1">PNG, JPG up to 2MB</p>
                        </div>
                    </div>
                    @error('logo')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Cover Image Upload --}}
                <div>
                    <label class="block text-sm font-medium text-brown-dark mb-2">Cover Image</label>
                    <div class="flex items-center gap-4">
                        <div class="w-24 h-16 rounded-xl bg-gray-50 border-2 border-dashed border-gray-200 flex items-center justify-center overflow-hidden flex-shrink-0">
                            @if($restaurant->cover_image)
                                <img src="{{ asset('storage/' . $restaurant->cover_image) }}" alt="Cover" class="w-full h-full object-cover">
                            @else
                                <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            @endif
                        </div>
                        <div class="flex-1">
                            <input type="file" name="cover_image" id="cover_image" accept="image/*" x-ref="coverInput"
                                class="hidden" @change="previewCover($event)">
                            <button type="button" @click="$refs.coverInput.click()" class="inline-flex items-center px-4 py-2 bg-olive/10 text-olive text-sm font-medium rounded-lg hover:bg-olive/20 transition-colors">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                Upload Cover
                            </button>
                            <p class="text-xs text-brown-light/50 mt-1">PNG, JPG up to 4MB</p>
                        </div>
                    </div>
                    @error('cover_image')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-6 flex justify-end">
                <button type="submit" class="inline-flex items-center px-6 py-2.5 bg-olive text-white text-sm font-medium rounded-lg hover:bg-olive-dark transition-colors shadow-sm">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Save Branding
                </button>
            </div>
        </form>
    </div>

    {{-- Opening Hours Tab --}}
    <div x-show="activeTab === 'hours'" x-transition>
        <form action="{{ route('dashboard.owner.restaurant.update') }}" method="POST" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 sm:p-8" x-data="hoursEditor()">
            @csrf
            @method('PUT')
            <input type="hidden" name="opening_hours" :value="JSON.stringify(hours)">

            <p class="text-sm text-brown-light/70 mb-6">Set your restaurant's opening hours for each day of the week.</p>

            <div class="space-y-3">
                @foreach(['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'] as $day)
                    <div class="flex items-center gap-4 p-3 rounded-lg border border-gray-100 hover:border-gray-200 transition-colors">
                        <div class="w-28 flex-shrink-0">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" x-model="hours['{{ $day }}'].active"
                                    class="w-4 h-4 rounded border-gray-300 text-olive focus:ring-olive">
                                <span class="text-sm font-medium text-brown-dark capitalize">{{ $day }}</span>
                            </label>
                        </div>

                        <div class="flex items-center gap-3 flex-1" x-show="hours['{{ $day }}'].active" x-transition>
                            <input type="time" x-model="hours['{{ $day }}'].open"
                                class="rounded-lg border-gray-300 border shadow-sm focus:border-olive focus:ring-olive text-sm">
                            <span class="text-brown-light/50 text-sm">to</span>
                            <input type="time" x-model="hours['{{ $day }}'].close"
                                class="rounded-lg border-gray-300 border shadow-sm focus:border-olive focus:ring-olive text-sm">
                        </div>

                        <div x-show="!hours['{{ $day }}'].active" class="flex-1">
                            <span class="text-sm text-brown-light/50 italic">Closed</span>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6 flex justify-end">
                <button type="submit" class="inline-flex items-center px-6 py-2.5 bg-olive text-white text-sm font-medium rounded-lg hover:bg-olive-dark transition-colors shadow-sm">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Save Hours
                </button>
            </div>
        </form>
    </div>

    {{-- Settings Tab --}}
    <div x-show="activeTab === 'settings'" x-transition>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 sm:p-8">
            <h3 class="text-lg font-serif font-bold text-brown-dark mb-4">Restaurant Settings</h3>

            <form action="{{ route('dashboard.owner.restaurant.update') }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label for="state" class="block text-sm font-medium text-brown-dark mb-1.5">State / Province</label>
                        <input type="text" name="state" id="state" value="{{ old('state', $restaurant->state) }}"
                            class="w-full rounded-lg border-gray-300 border shadow-sm focus:border-olive focus:ring-olive text-sm">
                    </div>

                    <div>
                        <label for="timezone" class="block text-sm font-medium text-brown-dark mb-1.5">Timezone</label>
                        <select name="timezone" id="timezone" class="w-full rounded-lg border-gray-300 border shadow-sm focus:border-olive focus:ring-olive text-sm">
                            <option value="Asia/Kathmandu" {{ old('timezone', $restaurant->timezone) === 'Asia/Kathmandu' ? 'selected' : '' }}>Asia/Kathmandu (Nepal Time)</option>
                            <option value="Asia/Calcutta" {{ old('timezone', $restaurant->timezone) === 'Asia/Calcutta' ? 'selected' : '' }}>Asia/Calcutta (IST)</option>
                            <option value="UTC" {{ old('timezone', $restaurant->timezone) === 'UTC' ? 'selected' : '' }}>UTC</option>
                        </select>
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="inline-flex items-center px-6 py-2.5 bg-olive text-white text-sm font-medium rounded-lg hover:bg-olive-dark transition-colors shadow-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Save Settings
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
    function previewLogo(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.querySelector('[x-ref="logoInput"]').closest('div').querySelector('img');
                if (img) {
                    img.src = e.target.result;
                }
            };
            reader.readAsDataURL(file);
        }
    }

    function previewCover(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.querySelector('[x-ref="coverInput"]').closest('div').querySelector('img');
                if (img) {
                    img.src = e.target.result;
                }
            };
            reader.readAsDataURL(file);
        }
    }

    function hoursEditor() {
        const defaultHours = @json($restaurant->opening_hours ?? [
            'monday' => ['active' => true, 'open' => '09:00', 'close' => '22:00'],
            'tuesday' => ['active' => true, 'open' => '09:00', 'close' => '22:00'],
            'wednesday' => ['active' => true, 'open' => '09:00', 'close' => '22:00'],
            'thursday' => ['active' => true, 'open' => '09:00', 'close' => '22:00'],
            'friday' => ['active' => true, 'open' => '09:00', 'close' => '22:00'],
            'saturday' => ['active' => true, 'open' => '09:00', 'close' => '22:00'],
            'sunday' => ['active' => false, 'open' => '09:00', 'close' => '22:00'],
        ]);

        return { hours: defaultHours };
    }
</script>
@endsection
