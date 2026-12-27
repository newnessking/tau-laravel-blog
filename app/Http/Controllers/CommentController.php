<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Post $post)
    {
        $validated = $request->validate([
            'body' => 'required|string|max:2000'
        ]);

        $post->comments()->create([
            'user_id' => $request->user()->id,
            'body' => $validated['body']
        ]);

        return redirect()->route('posts.show', $post)
            ->with('success', 'Comment added successfully.');
    }

    public function update(Request $request, Comment $comment)
    {
        abort_unless(
            auth()->id() === $comment->user_id, 403
        );

        $validated = $request->validate([
            'body' => 'required|string|max:2000'
        ]);

        $comment->update($validated);

        return redirect()->route('posts.show', $comment->post_id)
            ->with('success', 'Comment updated successfully.');
    }

    public function destroy(Comment $comment)
    {
        abort_unless(
            auth()->id() === $comment->user_id, 403
        );

        $postId = $comment->post_id;

        $comment->delete();

        return redirect()->route('posts.show', $postId)
            ->with('success', 'Comment deleted successfully.');
    }
}