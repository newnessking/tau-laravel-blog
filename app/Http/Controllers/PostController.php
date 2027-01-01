<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with(['user', 'category'])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('posts.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'body' => 'required|string',
            'status' => 'sometimes|required|in:draft,published',
        ]);

        $validated['status'] = $validated['status'] ?? 'draft';

        $validated['slug'] = Str::limit(
            Str::slug($validated['title']), 200, ''
        ) . '-' . Str::uuid();

        $validated['published_at'] =
            $validated['status'] === 'published' ? now() : null;

        $request->user()->posts()->create($validated);

        return redirect()->route('posts.index')
            ->with('success', 'Post created successfully.');
    }

    public function show(Post $post)
    {
        abort_unless(
            auth()->id() === $post->user_id ||
            ($post->status === 'published' &&
             $post->published_at &&
             $post->published_at->lte(now())),
            404
        );

        $post->load(['user', 'category', 'comments.user']);

        return view('posts.show', compact('post'));
    }

    public function edit(Post $post)
    {
        abort_unless(auth()->id() === $post->user_id, 403);

        $categories = Category::orderBy('name')->get();

        return view('posts.edit', compact('post', 'categories'));
    }

    public function update(Request $request, Post $post)
    {
        abort_unless(auth()->id() === $post->user_id, 403);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'body' => 'required|string',
            'status' => 'sometimes|required|in:draft,published',
        ]);

        $validated['status'] =
            $validated['status'] ?? $post->status;

        $validated['published_at'] =
            $validated['status'] === 'published'
                ? ($post->published_at ?? now())
                : null;

        $post->update($validated);

        return redirect()->route('posts.index')
            ->with('success', 'Post updated successfully.');
    }

    public function destroy(Post $post)
    {
        abort_unless(auth()->id() === $post->user_id, 403);

        $post->delete();

        return redirect()->route('posts.index')
            ->with('success', 'Post deleted successfully.');
    }
}
