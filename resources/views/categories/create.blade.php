<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Create Category
        </h2>
    </x-slot>

    <div class="max-w-xl mx-auto p-6">

        <form method="POST"
              action="{{ route('categories.store') }}"
              class="bg-white p-6 rounded shadow">

            @csrf

            <label for="name">Category Name</label>

            <input type="text"
                   name="name"
                   id="name"
                   value="{{ old('name') }}"
                   class="w-full border-gray-300 rounded mt-2"
                   required>

            @foreach($errors->all() as $error)
                <p class="text-red-600">{{ $error }}</p>
            @endforeach

            <button type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded mt-4">
                Save Category
            </button>

            <a href="{{ route('categories.index') }}" class="ml-4">
                Cancel
            </a>

        </form>

    </div>
</x-app-layout>