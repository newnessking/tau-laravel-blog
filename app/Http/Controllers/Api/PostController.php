<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'category' => 'nullable|string|max:255',
            'search' => 'nullable|string|max:255',
        ]);

        $query = Post::published()
            ->with(['user:id,name', 'category']);

        if (!empty($validated['category'])) {
            $query->whereHas('category', function ($q) use ($validated) {
                $q->where('slug', $validated['category']);
            });
        }

        if (!empty($validated['search'])) {
            $search = $validated['search'];

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('body', 'like', "%{$search}%");
            });
        }

        $posts = $query->latest('published_at')
            ->paginate(10)
            ->withQueryString();

        return PostResource::collection($posts);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'category_id' => 'required|integer|exists:categories,id',
            'status' => 'sometimes|required|in:draft,published',
        ]);

        $validated['slug'] = Str::limit(
            Str::slug($validated['title']), 200, ''
        ) . '-' . Str::uuid();

        $validated['status'] = $validated['status'] ?? 'draft';

        $validated['published_at'] =
            $validated['status'] === 'published' ? now() : null;

        $post = $request->user()->posts()->create($validated);

        return (new PostResource(
            $post->load(['user:id,name', 'category'])
        ))->additional([
            'message' => 'Post created successfully.',
        ])->response()->setStatusCode(201);
    }

    public function show(Post $post)
    {
        abort_unless(
            Post::published()->whereKey($post->id)->exists(),
            404
        );

        return new PostResource(
            $post->load([
                'user:id,name',
                'category',
                'comments.user:id,name',
            ])
        );
    }

    public function update(Request $request, Post $post)
    {
        abort_unless(
            $request->user()->id === $post->user_id,
            403,
            'Unauthorized action.'
        );

        $required = $request->isMethod('PATCH')
            ? 'sometimes|required'
            : 'required';

        $validated = $request->validate([
            'title' => $required . '|string|max:255',
            'body' => $required . '|string',
            'category_id' => $required . '|integer|exists:categories,id',
            'status' => 'sometimes|required|in:draft,published',
        ]);

        if (
            isset($validated['title']) &&
            $validated['title'] !== $post->title
        ) {
            $validated['slug'] = Str::limit(
                Str::slug($validated['title']), 200, ''
            ) . '-' . Str::uuid();
        }

        $status = $validated['status'] ?? $post->status;

        $validated['status'] = $status;

        $validated['published_at'] = $status === 'published'
            ? ($post->published_at ?? now())
            : null;

        $post->update($validated);

        return (new PostResource(
            $post->load(['user:id,name', 'category'])
        ))->additional([
            'message' => 'Post updated successfully.',
        ]);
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