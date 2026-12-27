<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index(Post $post)
    {
        $comments = $post->comments()
            ->with('user:id,name')
            ->latest()
            ->paginate(10);

        return response()->json($comments, 200);
    }

    public function store(Request $request, Post $post)
    {
        $validated = $request->validate([
            'body' => 'required|string|max:2000',
        ]);

        $comment = $post->comments()->create([
            'user_id' => $request->user()->id,
            'body' => $validated['body'],
        ]);

        return response()->json([
            'message' => 'Comment created successfully.',
            'data' => $comment->load('user:id,name'),
        ], 201);
    }

    public function show(Comment $comment)
    {
        return response()->json([
            'data' => $comment->load('user:id,name'),
        ], 200);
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

        return response()->json([
            'message' => 'Comment updated successfully.',
            'data' => $comment->load('user:id,name'),
        ], 200);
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