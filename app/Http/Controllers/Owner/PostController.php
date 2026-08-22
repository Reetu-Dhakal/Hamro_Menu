<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\BaseController;
use App\Models\RestaurantPost;
use Illuminate\Http\Request;

class PostController extends BaseController
{
    public function index()
    {
        $restaurant = auth()->user()->ownedRestaurants()->firstOrFail();
        $posts = $restaurant->posts()->latest()->paginate(20);

        return view('owner.posts.index', compact('restaurant', 'posts'));
    }

    public function store(Request $request)
    {
        $restaurant = auth()->user()->ownedRestaurants()->firstOrFail();

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string|max:5000',
            'type' => 'nullable|in:announcement,promo,update',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'video_url' => 'nullable|url|max:500',
        ]);

        $data = $request->only('title', 'content', 'type', 'video_url');
        $data['restaurant_id'] = $restaurant->id;
        $data['user_id'] = auth()->id();

        if ($request->hasFile('image')) {
            $data['image'] = $this->uploadImage($request->file('image'), 'posts');
        }

        RestaurantPost::create($data);

        return redirect()->route('dashboard.owner.posts.index')
            ->with('success', 'Post created successfully.');
    }

    public function update(Request $request, RestaurantPost $post)
    {
        $restaurant = auth()->user()->ownedRestaurants()->firstOrFail();

        abort_unless($post->restaurant_id === $restaurant->id, 403);

        $request->validate([
            'title' => 'sometimes|string|max:255',
            'content' => 'sometimes|string|max:5000',
            'type' => 'nullable|in:announcement,promo,update',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'video_url' => 'nullable|url|max:500',
        ]);

        $data = $request->only('title', 'content', 'type', 'video_url');

        if ($request->hasFile('image')) {
            $data['image'] = $this->uploadImage($request->file('image'), 'posts');
        }

        $post->update($data);

        return redirect()->route('dashboard.owner.posts.index')
            ->with('success', 'Post updated successfully.');
    }

    public function destroy(RestaurantPost $post)
    {
        $restaurant = auth()->user()->ownedRestaurants()->firstOrFail();

        abort_unless($post->restaurant_id === $restaurant->id, 403);

        $post->delete();

        return redirect()->route('dashboard.owner.posts.index')
            ->with('success', 'Post deleted successfully.');
    }

    public function togglePin(RestaurantPost $post)
    {
        $restaurant = auth()->user()->ownedRestaurants()->firstOrFail();

        abort_unless($post->restaurant_id === $restaurant->id, 403);

        $post->update(['is_pinned' => ! $post->is_pinned]);

        return back()->with('success', $post->is_pinned ? 'Post pinned.' : 'Post unpinned.');
    }
}
