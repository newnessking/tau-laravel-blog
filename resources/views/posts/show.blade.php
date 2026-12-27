<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            View Blog Post
        </h2>
    </x-slot>

    <div class="max-w-4xl mx-auto p-6">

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
    </div>
</x-app-layout>