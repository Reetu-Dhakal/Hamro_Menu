@extends('layouts.dashboard')

@section('title', 'Features')
@section('page-title', 'Features')

@section('sidebar-links')
    @include('admin._sidebar')
@endsection

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-[#3D2100]">Features</h2>
            <p class="text-sm text-[#333]/60 mt-0.5">Manage features available across subscription plans</p>
        </div>
        <button onclick="document.getElementById('addFeatureModal').classList.remove('hidden')" class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#607456] text-white text-sm font-medium rounded-lg hover:bg-[#607456]/90 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Add Feature
        </button>
    </div>

    {{-- Add Feature Modal --}}
    <div id="addFeatureModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-xl max-w-lg w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6 border-b border-[#EEE0CC] flex items-center justify-between">
                <h3 class="text-lg font-bold text-[#3D2100]">Add New Feature</h3>
                <button onclick="document.getElementById('addFeatureModal').classList.add('hidden')" class="text-[#333]/40 hover:text-[#333]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form method="POST" action="{{ url('/dashboard/admin/features') }}" class="p-6 space-y-4">
                @csrf
                <div>
                    <label for="feature_name" class="block text-sm font-medium text-[#3D2100] mb-1">Feature Name</label>
                    <input type="text" name="name" id="feature_name" required
                        class="w-full px-4 py-2.5 text-sm border border-[#EEE0CC] rounded-lg focus:ring-2 focus:ring-[#607456]/20 focus:border-[#607456] outline-none"
                        placeholder="e.g., Online Ordering">
                </div>
                <div>
                    <label for="feature_slug" class="block text-sm font-medium text-[#3D2100] mb-1">Slug</label>
                    <input type="text" name="slug" id="feature_slug"
                        class="w-full px-4 py-2.5 text-sm border border-[#EEE0CC] rounded-lg focus:ring-2 focus:ring-[#607456]/20 focus:border-[#607456] outline-none bg-gray-50"
                        placeholder="auto-generated">
                </div>
                <div>
                    <label for="feature_description" class="block text-sm font-medium text-[#3D2100] mb-1">Description</label>
                    <textarea name="description" id="feature_description" rows="2"
                        class="w-full px-4 py-2.5 text-sm border border-[#EEE0CC] rounded-lg focus:ring-2 focus:ring-[#607456]/20 focus:border-[#607456] outline-none resize-none"
                        placeholder="Brief description of this feature"></textarea>
                </div>
                <div>
                    <label for="feature_category" class="block text-sm font-medium text-[#3D2100] mb-1">Category</label>
                    <input type="text" name="category" id="feature_category"
                        class="w-full px-4 py-2.5 text-sm border border-[#EEE0CC] rounded-lg focus:ring-2 focus:ring-[#607456]/20 focus:border-[#607456] outline-none"
                        placeholder="e.g., Menu Management, Orders, Analytics" list="categoryList">
                    <datalist id="categoryList">
                        @foreach($featureCategories ?? [] as $cat)
                            <option value="{{ $cat->name }}">
                        @endforeach
                    </datalist>
                </div>
                <div class="flex items-center justify-end gap-3 pt-2">
                    <button type="button" onclick="document.getElementById('addFeatureModal').classList.add('hidden')" class="px-4 py-2 text-sm font-medium rounded-lg border border-[#EEE0CC] hover:bg-[#EEE0CC]/20 text-[#333]/70">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-[#607456] text-white text-sm font-medium rounded-lg hover:bg-[#607456]/90 transition-colors">Add Feature</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Features by Category --}}
    @forelse($featureCategories ?? [] as $category)
        <div class="bg-white rounded-xl border border-[#EEE0CC] overflow-hidden">
            <div class="px-6 py-4 border-b border-[#EEE0CC] bg-[#EEE0CC]/10">
                <h3 class="text-base font-semibold text-[#3D2100]">{{ $category->name }}</h3>
                @if($category->description)
                    <p class="text-xs text-[#333]/50 mt-0.5">{{ $category->description }}</p>
                @endif
            </div>
            <div class="divide-y divide-[#EEE0CC]">
                @forelse($category->features ?? [] as $feature)
                    <div class="px-6 py-4 flex items-center justify-between hover:bg-[#EEE0CC]/10 transition-colors">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-[#607456]/10 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4 text-[#607456]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                                </div>
                                <div>
                                    <p class="font-medium text-[#3D2100]">{{ $feature->name }}</p>
                                    <p class="text-xs text-[#333]/50">{{ $feature->slug }}</p>
                                </div>
                            </div>
                            @if($feature->description)
                                <p class="text-sm text-[#333]/60 mt-1 ml-11">{{ $feature->description }}</p>
                            @endif
                        </div>
                        <div class="flex items-center gap-2 ml-4">
                            <button onclick="openEditFeature({{ $feature->id }}, '{{ $feature->name }}', '{{ $feature->slug }}', '{{ addslashes($feature->description ?? '') }}')" class="p-2 rounded-lg hover:bg-[#607456]/10 text-[#333]/40 hover:text-[#607456] transition-colors" title="Edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </button>
                            <form method="POST" action="{{ url('/dashboard/admin/features/' . $feature->id) }}" onsubmit="return confirm('Delete this feature?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 rounded-lg hover:bg-red-50 text-[#333]/40 hover:text-red-500 transition-colors" title="Delete">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="px-6 py-8 text-center text-[#333]/40 text-sm">No features in this category</div>
                @endforelse
            </div>
        </div>
    @empty
        <div class="bg-white rounded-xl border border-[#EEE0CC] p-12 text-center">
            <svg class="w-16 h-16 text-[#333]/20 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
            <p class="font-medium text-[#3D2100]">No feature categories yet</p>
            <p class="text-sm text-[#333]/50 mt-1">Add your first feature to get started.</p>
        </div>
    @endforelse
</div>

@endsection

@section('scripts')
<script>
    document.getElementById('feature_name').addEventListener('input', function() {
        const slug = this.value.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
        document.getElementById('feature_slug').value = slug;
    });

    function openEditFeature(id, name, slug, description) {
        // This can be expanded to open an edit modal
        console.log('Edit feature:', id, name, slug, description);
    }
</script>
@endsection
