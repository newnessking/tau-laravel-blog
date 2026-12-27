<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Blog Posts
        </h2>
    </x-slot>

    <div class="max-w-5xl mx-auto p-6">

        @if(session('success'))
            <p class="text-green-600 mb-4">
                {{ session('success') }}
            </p>
        @endif

        <a href="{{ route('posts.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded">
            Create Post
        </a>

        <a href="{{ route('categories.index') }}"
           class="ml-4 text-blue-600">
            Manage Categories
        </a>

        <div class="mt-6">
            @forelse($posts as $post)
                <div class="bg-white p-6 rounded shadow mb-4">

                    <h2 class="text-xl font-bold">
                        {{ $post->title }}
                    </h2>

                    <p class="text-gray-500 text-sm">
                        By {{ $post->user->name }}
                        | {{ $post->category->name }}
                        | {{ $post->created_at->format('d M Y') }}
                    </p>

                    <p class="mt-3">
                        {{ \Illuminate\Support\Str::limit($post->body, 150) }}
                    </p>

                    <div class="flex gap-4 mt-4">

                        <a href="{{ route('posts.show', $post) }}"
                           class="text-blue-600">
                            Read More
                        </a>

                        @if(auth()->id() === $post->user_id)

                            <a href="{{ route('posts.edit', $post) }}"
                               class="text-green-600">
                                Edit
                            </a>

                            <form method="POST"
                                  action="{{ route('posts.destroy', $post) }}"
                                  onsubmit="return confirm('Delete this post?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="text-red-600">
                                    Delete
                                </button>

                            </form>

                        @endif

                    </div>
                </div>
            @empty
                <p>No blog posts available.</p>
            @endforelse
        </div>

        {{ $posts->links() }}

    </div>
</x-app-layout>
