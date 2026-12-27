<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Category;
use App\Models\Post;
use App\Models\Comment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OwnershipTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;
    private User $otherUser;
    private Post $post;
    private Comment $comment;

    protected function setUp(): void
    {
        parent::setUp();

        $this->owner = User::factory()->create();

        $this->otherUser = User::factory()->create();

        $category = Category::create([
            'name' => 'Technology',
            'slug' => 'technology',
        ]);

        $this->post = Post::create([
            'user_id' => $this->owner->id,
            'category_id' => $category->id,
            'title' => 'Original Post',
            'slug' => 'original-post',
            'body' => 'This is the original post content.',
        ]);

        $this->comment = Comment::create([
            'user_id' => $this->owner->id,
            'post_id' => $this->post->id,
            'body' => 'Original comment.',
        ]);
    }

    public function test_user_cannot_edit_another_users_post(): void
    {
        $this->actingAs($this->otherUser)
            ->get(route('posts.edit', $this->post))
            ->assertForbidden();
    }

    public function test_user_cannot_update_another_users_post(): void
    {
        $this->actingAs($this->otherUser)
            ->put(route('posts.update', $this->post), [
                'title' => 'Unauthorized Update',
                'category_id' => $this->post->category_id,
                'body' => 'Unauthorized content.',
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('posts', [
            'id' => $this->post->id,
            'title' => 'Original Post',
        ]);
    }

    public function test_user_cannot_delete_another_users_post(): void
    {
        $this->actingAs($this->otherUser)
            ->delete(route('posts.destroy', $this->post))
            ->assertForbidden();

        $this->assertDatabaseHas('posts', [
            'id' => $this->post->id,
        ]);
    }

    public function test_user_cannot_update_another_users_comment(): void
    {
        $this->actingAs($this->otherUser)
            ->put(route('comments.update', $this->comment), [
                'body' => 'Unauthorized comment update.',
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('comments', [
            'id' => $this->comment->id,
            'body' => 'Original comment.',
        ]);
    }

    public function test_user_cannot_delete_another_users_comment(): void
    {
        $this->actingAs($this->otherUser)
            ->delete(route('comments.destroy', $this->comment))
            ->assertForbidden();

        $this->assertDatabaseHas('comments', [
            'id' => $this->comment->id,
        ]);
    }

    public function test_guest_cannot_create_post(): void
    {
        $this->get(route('posts.create'))
            ->assertRedirect(route('login'));
    }
}