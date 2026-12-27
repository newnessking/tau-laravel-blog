<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            View Blog Post
        </h2>
    </x-slot>

    <div class="max-w-4xl mx-auto p-6">

        @if(session('success'))
            <p class="text-green-600 mb-4">
                {{ session('success') }}
            </p>
        @endif

        @foreach($errors->all() as $error)
            <p class="text-red-600 mb-2">{{ $error }}</p>
        @endforeach

        <!-- Blog Post -->
        <div class="bg-white p-6 rounded shadow">

            <h1 class="text-3xl font-bold mb-4">
                {{ $post->title }}
            </h1>

            <p class="text-gray-500 mb-6">
                By {{ $post->user->name }}
                | {{ $post->category->name }}
                | {{ $post->created_at->format('d M Y') }}
            </p>

            <div class="whitespace-pre-wrap">{{ $post->body }}</div>

            <div class="mt-6 flex gap-4">

                <a href="{{ route('posts.index') }}"
                   class="text-blue-600">
                    Back to Posts
                </a>

                @if(auth()->id() === $post->user_id)

                    <a href="{{ route('posts.edit', $post) }}"
                       class="text-green-600">
                        Edit Post
                    </a>

                @endif

            </div>
        </div>

        <!-- Comments Section -->
        <div class="bg-white p-6 rounded shadow mt-6">

            <h2 class="text-2xl font-bold mb-4">
                Comments ({{ $post->comments->count() }})
            </h2>

            <!-- Add Comment Form -->
            <form method="POST"
                  action="{{ route('comments.store', $post) }}"
                  class="mb-6">

                @csrf

                <label for="body">Leave a Comment</label>

                <textarea name="body"
                          id="body"
                          rows="3"
                          maxlength="2000"
                          class="w-full border-gray-300 rounded mt-2"
                          placeholder="Write your comment here..."
                          required>{{ old('body') }}</textarea>

                <button type="submit"
                        class="bg-blue-600 text-white px-4 py-2 rounded mt-2">
                    Post Comment
                </button>

            </form>

            <!-- Display Comments -->
            @forelse($post->comments as $comment)

                <div class="border-t pt-4 mt-4">

                    <p class="font-bold">
                        {{ $comment->user->name }}
                    </p>

                    <p class="text-gray-500 text-sm">
                        {{ $comment->created_at->format('d M Y, h:i A') }}
                    </p>

                    <p class="mt-2 whitespace-pre-wrap">{{ $comment->body }}</p>

                    @if(auth()->id() === $comment->user_id)

                        <!-- Edit Comment -->
                        <details class="mt-3">

                            <summary class="text-green-600 cursor-pointer">
                                Edit Comment
                            </summary>

                            <form method="POST"
                                  action="{{ route('comments.update', $comment) }}"
                                  class="mt-2">

                                @csrf
                                @method('PUT')

                                <textarea name="body"
                                          rows="3"
                                          maxlength="2000"
                                          class="w-full border-gray-300 rounded"
                                          required>{{ $comment->body }}</textarea>

                                <button type="submit"
                                        class="bg-blue-600 text-white px-4 py-2 rounded mt-2">
                                    Update Comment
                                </button>

                            </form>

                        </details>

                        <!-- Delete Comment -->
                        <form method="POST"
                              action="{{ route('comments.destroy', $comment) }}"
                              onsubmit="return confirm('Delete this comment?')"
                              class="mt-2">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="text-red-600">
                                Delete Comment
                            </button>

                        </form>

                    @endif

                </div>

            @empty

                <p class="text-gray-500">
                    No comments yet. Be the first to comment.
                </p>

            @endforelse

        </div>
    </div>
</x-app-layout>