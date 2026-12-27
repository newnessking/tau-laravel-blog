<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with(['user:id,name', 'category'])
            ->latest()
            ->paginate(10);

        return response()->json($posts, 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'category_id' => 'required|integer|exists:categories,id',
        ]);

        $validated['slug'] = Str::slug(
            Str::limit($validated['title'], 200, '')
        ) . '-' . Str::uuid();

        $post = $request->user()->posts()->create($validated);

        return response()->json([
            'message' => 'Post created successfully.',
            'data' => $post->load(['user:id,name', 'category']),
        ], 201);
    }

    public function show(Post $post)
    {
        return response()->json([
            'data' => $post->load([
                'user:id,name',
                'category',
                'comments.user:id,name',
            ]),
        ], 200);
    }

    public function update(Request $request, Post $post)
    {
        abort_unless(
            $request->user()->id === $post->user_id,
            403,
            'Unauthorized action.'
        );

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'category_id' => 'required|integer|exists:categories,id',
        ]);

        if ($validated['title'] !== $post->title) {
            $validated['slug'] = Str::slug(
                Str::limit($validated['title'], 200, '')
            ) . '-' . Str::uuid();
        }

        $post->update($validated);

        return response()->json([
            'message' => 'Post updated successfully.',
            'data' => $post->load(['user:id,name', 'category']),
        ], 200);
    }

    public function destroy(Request $request, Post $post)
    {
        abort_unless(
            $request->user()->id === $post->user_id,
            403,
            'Unauthorized action.'
        );

        $post->delete();

        return response()->json([
            'message' => 'Post deleted successfully.',
        ], 200);
    }
}