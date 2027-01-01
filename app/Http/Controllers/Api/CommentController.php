<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CommentResource;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index(Post $post)
    {
        abort_unless(
            Post::published()->whereKey($post->id)->exists(),
            404
        );

        $comments = $post->comments()
            ->with('user:id,name')
            ->latest()
            ->paginate(10);

        return CommentResource::collection($comments);
    }

    public function store(Request $request, Post $post)
    {
        abort_unless(
            Post::published()->whereKey($post->id)->exists(),
            404
        );

        $validated = $request->validate([
            'body' => 'required|string|max:2000',
        ]);

        $comment = $post->comments()->create([
            'user_id' => $request->user()->id,
            'body' => $validated['body'],
        ]);

        return (new CommentResource(
            $comment->load('user:id,name')
        ))->additional([
            'message' => 'Comment created successfully.',
        ])->response()->setStatusCode(201);
    }

    public function show(Comment $comment)
    {
        abort_unless(
            $comment->post()->published()->exists(),
            404
        );

        return new CommentResource(
            $comment->load('user:id,name')
        );
    }

    public function update(Request $request, Comment $comment)
    {
        abort_unless(
            $request->user()->id === $comment->user_id,
            403,
            'Unauthorized action.'
        );

        $validated = $request->validate([
            'body' => 'required|string|max:2000',
        ]);

        $comment->update($validated);

        return (new CommentResource(
            $comment->load('user:id,name')
        ))->additional([
            'message' => 'Comment updated successfully.',
        ]);
    }

    public function destroy(Request $request, Comment $comment)
    {
        abort_unless(
            $request->user()->id === $comment->user_id,
            403,
            'Unauthorized action.'
        );

        $comment->delete();

        return response()->json([
            'message' => 'Comment deleted successfully.',
        ], 200);
    }
}