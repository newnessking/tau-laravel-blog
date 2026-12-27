<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Categories
        </h2>
    </x-slot>

    <div class="max-w-4xl mx-auto p-6">

        @if(session('success'))
            <p class="text-green-600 mb-4">
                {{ session('success') }}
            </p>
        @endif

        @if(session('error'))
            <p class="text-red-600 mb-4">
                {{ session('error') }}
            </p>
        @endif

        <a href="{{ route('categories.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded">
            Add Category
        </a>

        <div class="bg-white mt-6 p-4 rounded shadow">
            @forelse($categories as $category)
                <div class="flex justify-between items-center border-b py-4">

                    <div>
                        <h3 class="font-bold">{{ $category->name }}</h3>
                        <p class="text-gray-500">{{ $category->slug }}</p>
                    </div>

                    <div class="flex gap-4">
                        <a href="{{ route('categories.edit', $category) }}"
                           class="text-blue-600">
                            Edit
                        </a>

                        <form method="POST"
                              action="{{ route('categories.destroy', $category) }}"
                              onsubmit="return confirm('Delete this category?')">
                            @csrf
                            @method('DELETE')

                            <button class="text-red-600">
                                Delete
                            </button>
                        </form>
                    </div>

                </div>
            @empty
                <p>No categories available.</p>
            @endforelse
        </div>

    </div>
</x-app-layout>