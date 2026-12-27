<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Edit Category
        </h2>
    </x-slot>

    <div class="max-w-xl mx-auto p-6">
        <form method="POST"
              action="{{ route('categories.update', $category) }}"
              class="bg-white p-6 rounded shadow">

            @csrf
            @method('PUT')

            <label for="name">Category Name</label>

            <input type="text" name="name" id="name"
                   value="{{ old('name', $category->name) }}"
                   class="w-full border-gray-300 rounded mt-2"
                   required>

            @foreach($errors->all() as $error)
                <p class="text-red-600">{{ $error }}</p>
            @endforeach

            <button class="bg-blue-600 text-white px-4 py-2 rounded mt-4">
                Update Category
            </button>

            <a href="{{ route('categories.index') }}" class="ml-4">
                Cancel
            </a>

        </form>
    </div>
</x-app-layout>