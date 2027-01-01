
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Create Blog Post
        </h2>
    </x-slot>

    <div class="max-w-3xl mx-auto p-6">

        <form method="POST"
              action="{{ route('posts.store') }}"
              class="bg-white p-6 rounded shadow">

            @csrf

            @foreach($errors->all() as $error)
                <p class="text-red-600 mb-2">{{ $error }}</p>
            @endforeach

            <div class="mb-4">
                <label for="title">Post Title</label>

                <input type="text"
                       name="title"
                       id="title"
                       value="{{ old('title') }}"
                       class="w-full border-gray-300 rounded mt-2"
                       required>
            </div>

            <div class="mb-4">
                <label for="category_id">Category</label>

                <select name="category_id"
                        id="category_id"
                        class="w-full border-gray-300 rounded mt-2"
                        required>

                    <option value="">Select Category</option>

                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            @selected(old('category_id') == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="mb-4">
                <label for="body">Post Content</label>

                <textarea name="body"
                          id="body"
                          rows="8"
                          class="w-full border-gray-300 rounded mt-2"
                          required>{{ old('body') }}</textarea>
            </div>

            <div class="mb-4">
                <label for="status">Publication Status</label>

                <select name="status"
                        id="status"
                        class="w-full border-gray-300 rounded mt-2"
                        required>

                    <option value="draft"
                        @selected(old('status', 'draft') === 'draft')>
                        Save as Draft
                    </option>

                    <option value="published"
                        @selected(old('status') === 'published')>
                        Publish
                    </option>

                </select>
            </div>

            <button type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded">
                Save Post
            </button>

            <a href="{{ route('posts.index') }}" class="ml-4">
                Cancel
            </a>

        </form>
    </div>
</x-app-layout>
