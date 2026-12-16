<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Categories</h2>
            <a href="{{ route('categories.create') }}"
               class="inline-flex items-center px-4 py-2 bg-gray-800 text-white text-xs font-semibold uppercase rounded-md hover:bg-gray-700">
                + New Category
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-3 rounded bg-green-100 text-green-800 text-sm">{{ session('success') }}</div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg divide-y">
                @forelse ($categories as $category)
                    <div class="p-4 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <span class="inline-block w-4 h-4 rounded-full"
                                  style="background-color: {{ $category->color }}"></span>
                            <span class="font-medium text-gray-800">{{ $category->name }}</span>
                            <span class="text-xs text-gray-400">{{ $category->notes_count }} notes</span>
                        </div>
                        <div class="flex items-center gap-4 text-sm">
                            <a href="{{ route('categories.edit', $category) }}" class="text-indigo-600 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('categories.destroy', $category) }}"
                                  onsubmit="return confirm('Delete this category? Its notes will be kept.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Delete</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="p-4 text-gray-500">No categories yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
