@extends('layouts.dashboard')

@section('title', 'Restaurant Posts')
@section('page-title', 'Restaurant Posts')

@section('sidebar-links')
    @include('owner._sidebar')
@endsection

@section('content')
<div x-data="{ showAddModal: false, editingPost: null, deleteConfirm: null, typeFilter: '{{ request('type', 'all') }}' }">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-serif font-bold text-brown-dark">Restaurant Posts</h2>
            <p class="text-sm text-brown-light/70 mt-1">Share updates, offers, and announcements with your customers.</p>
        </div>
        <button @click="showAddModal = true; editingPost = null" class="inline-flex items-center px-5 py-2.5 bg-olive text-white text-sm font-medium rounded-lg hover:bg-olive-dark transition-colors shadow-sm">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            Create Post
        </button>
    </div>

    {{-- Type Filter Tabs --}}
    <div class="border-b border-gray-200 mb-6">
        <nav class="flex gap-1 overflow-x-auto" aria-label="Post type filters">
            @php
                $types = [
                    'all' => 'All',
                    'announcement' => 'Announcements',
                    'promo' => 'Offers',
                    'update' => 'Updates',
                ];
            @endphp
            @foreach($types as $value => $label)
                <a href="{{ route('dashboard.owner.posts.index', array_filter(['type' => $value === 'all' ? null : $value])) }}"
                    class="px-4 py-2.5 text-sm font-medium border-b-2 transition-colors whitespace-nowrap
                    {{ (request('type', 'all') === $value || (request('type') === null && $value === 'all')) ? 'border-olive text-olive' : 'border-transparent text-brown-light/60 hover:text-brown-light hover:border-gray-300' }}">
                    {{ $label }}
                </a>
            @endforeach
        </nav>
    </div>

    {{-- Posts Grid --}}
    @if($posts->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($posts as $post)
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden group hover:shadow-md transition-shadow">
                    {{-- Post Image --}}
                    @if($post->image)
                        <div class="h-40 bg-gray-100">
                            <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
                        </div>
                    @endif

                    <div class="p-5">
                        {{-- Badges --}}
                        <div class="flex items-center gap-2 mb-3">
                            @php
                                $typeBadge = [
                                    'announcement' => 'bg-blue-100 text-blue-800',
                                    'promo' => 'bg-amber-100 text-amber-800',
                                    'update' => 'bg-green-100 text-green-800',
                                ];
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $typeBadge[$post->type] ?? 'bg-gray-100 text-gray-600' }}">
                                {{ ucfirst($post->type ?? 'Post') }}
                            </span>
                            @if($post->is_pinned)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-olive/10 text-olive">
                                    <svg class="w-3 h-3 mr-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M16 12V4h1V2H7v2h1v8l-2 2v2h5.2v6h1.6v-6H18v-2l-2-2z"/></svg>
                                    Pinned
                                </span>
                            @endif
                        </div>

                        {{-- Title --}}
                        <h3 class="font-serif font-bold text-brown-dark mb-2 line-clamp-2">{{ $post->title }}</h3>

                        {{-- Content Preview --}}
                        <p class="text-sm text-brown-light/60 line-clamp-3 mb-3">{{ Str::limit(strip_tags($post->content), 150) }}</p>

                        {{-- Meta --}}
                        <div class="flex items-center justify-between text-xs text-brown-light/50 pt-3 border-t border-gray-50">
                            <span>{{ $post->created_at->format('M d, Y') }}</span>
                            <div class="flex items-center gap-3">
                                <span class="flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                                    {{ $post->likes_count ?? 0 }}
                                </span>
                                <span class="flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                    {{ $post->comments_count ?? 0 }}
                                </span>
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="flex items-center gap-2 mt-4 pt-3 border-t border-gray-100">
                            <button @click="editingPost = {{ $post->toJson() }}; showAddModal = true"
                                class="flex-1 inline-flex items-center justify-center px-3 py-2 bg-olive/10 text-olive text-xs font-medium rounded-lg hover:bg-olive/20 transition-colors">
                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                Edit
                            </button>
                            <form action="{{ route('dashboard.owner.posts.pin', $post) }}" method="POST" class="flex-1">
                                @csrf
                                <button type="submit" class="w-full inline-flex items-center justify-center px-3 py-2 {{ $post->is_pinned ? 'bg-amber-50 text-amber-600' : 'bg-gray-50 text-gray-600' }} text-xs font-medium rounded-lg hover:opacity-80 transition-colors">
                                    <svg class="w-3.5 h-3.5 mr-1" fill="currentColor" viewBox="0 0 24 24"><path d="M16 12V4h1V2H7v2h1v8l-2 2v2h5.2v6h1.6v-6H18v-2l-2-2z"/></svg>
                                    {{ $post->is_pinned ? 'Unpin' : 'Pin' }}
                                </button>
                            </form>
                            <button @click="deleteConfirm = {{ $post->id }}"
                                class="px-2 py-2 text-brown-light/50 hover:text-red-500 hover:bg-red-50 rounded-lg transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-6">
            {{ $posts->withQueryString()->links() }}
        </div>
    @else
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-12 text-center">
            <div class="w-16 h-16 rounded-2xl bg-olive/10 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-olive" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
            </div>
            <h3 class="text-lg font-serif font-bold text-brown-dark mb-2">No posts yet</h3>
            <p class="text-sm text-brown-light/60 mb-4">Create your first post to engage with customers.</p>
            <button @click="showAddModal = true" class="inline-flex items-center px-5 py-2.5 bg-olive text-white text-sm font-medium rounded-lg hover:bg-olive-dark transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                Create First Post
            </button>
        </div>
    @endif

    {{-- Add/Edit Modal --}}
    <div x-show="showAddModal" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div class="fixed inset-0 bg-gray-500/75 transition-opacity" @click="showAddModal = false"></div>

            <div class="relative bg-white rounded-2xl shadow-xl max-w-lg w-full mx-auto transform transition-all max-h-[90vh] overflow-y-auto"
                x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">

                <form :action="editingPost ? '{{ url('dashboard/owner/posts') }}/' + (editingPost ? editingPost.id : '') : '{{ route('dashboard.owner.posts.store') }}'"
                    method="POST" enctype="multipart/form-data" class="flex flex-col max-h-[90vh]">
                    @csrf
                    <template x-if="editingPost">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between flex-shrink-0">
                        <h3 class="text-lg font-serif font-bold text-brown-dark" x-text="editingPost ? 'Edit Post' : 'Create Post'"></h3>
                        <button type="button" @click="showAddModal = false; editingPost = null" class="text-brown-light/50 hover:text-brown-dark">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <div class="px-6 py-5 space-y-4 flex-1 overflow-y-auto">
                        <div>
                            <label class="block text-sm font-medium text-brown-dark mb-1.5">Title <span class="text-red-500">*</span></label>
                            <input type="text" name="title" :value="editingPost ? editingPost.title : ''" required
                                class="w-full rounded-lg border-gray-300 border shadow-sm focus:border-olive focus:ring-olive text-sm" placeholder="Post title">
                            @error('title')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-brown-dark mb-1.5">Type</label>
                            <select name="type" class="w-full rounded-lg border-gray-300 border shadow-sm focus:border-olive focus:ring-olive text-sm">
                                <option value="announcement" :selected="editingPost && editingPost.type === 'announcement'">Announcement</option>
                                <option value="promo" :selected="editingPost && editingPost.type === 'promo'">Offer / Promotion</option>
                                <option value="update" :selected="editingPost && editingPost.type === 'update'">Update</option>
                            </select>
                            @error('type')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-brown-dark mb-1.5">Content <span class="text-red-500">*</span></label>
                            <textarea name="content" rows="4" required
                                class="w-full rounded-lg border-gray-300 border shadow-sm focus:border-olive focus:ring-olive text-sm" placeholder="Write your post content..."
                                x-text="editingPost ? editingPost.content : ''"></textarea>
                            @error('content')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-brown-dark mb-1.5">Image (optional)</label>
                            <input type="file" name="image" accept="image/*"
                                class="w-full rounded-lg border-gray-300 border shadow-sm focus:border-olive focus:ring-olive text-sm">
                            @error('image')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-brown-dark mb-1.5">Video URL (optional)</label>
                            <input type="url" name="video_url" :value="editingPost ? editingPost.video_url : ''"
                                class="w-full rounded-lg border-gray-300 border shadow-sm focus:border-olive focus:ring-olive text-sm" placeholder="https://youtube.com/...">
                            @error('video_url')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-end gap-3 flex-shrink-0">
                        <button type="button" @click="showAddModal = false; editingPost = null"
                            class="px-4 py-2 text-sm font-medium text-brown-light hover:text-brown-dark transition-colors">
                            Cancel
                        </button>
                        <button type="submit" class="inline-flex items-center px-5 py-2 bg-olive text-white text-sm font-medium rounded-lg hover:bg-olive-dark transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span x-text="editingPost ? 'Update Post' : 'Publish Post'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Delete Confirmation --}}
    <div x-show="deleteConfirm" x-transition class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div class="fixed inset-0 bg-gray-500/75 transition-opacity" @click="deleteConfirm = null"></div>
            <div class="relative bg-white rounded-2xl shadow-xl max-w-md w-full mx-auto p-6">
                <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <h3 class="text-lg font-serif font-bold text-brown-dark text-center mb-2">Delete Post?</h3>
                <p class="text-sm text-brown-light/70 text-center mb-6">This will permanently delete this post.</p>
                <div class="flex items-center gap-3 justify-center">
                    <button @click="deleteConfirm = null" class="px-4 py-2 text-sm font-medium text-brown-light hover:text-brown-dark transition-colors">
                        Cancel
                    </button>
                    <form :action="'{{ url('dashboard/owner/posts') }}/' + deleteConfirm" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-5 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition-colors">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
