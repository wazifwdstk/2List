<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">My Notes</h2>
            <a href="{{ route('notes.create') }}"
               class="inline-flex items-center px-4 py-2 bg-gray-800 text-white text-xs font-semibold uppercase rounded-md hover:bg-gray-700">
                + New Note
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-3 rounded bg-green-100 text-green-800 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Search & filter --}}
            <form method="GET" action="{{ route('notes.index') }}" class="mb-6 flex flex-wrap gap-3">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Search notes..."
                       class="border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <select name="category"
                        class="border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">All categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category') == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                <x-primary-button>Filter</x-primary-button>
                @if (request()->hasAny(['q', 'category']))
                    <a href="{{ route('notes.index') }}" class="self-center text-sm text-gray-600 hover:underline">Clear</a>
                @endif
            </form>

            {{-- Notes grid --}}
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($notes as $note)
                    <div class="bg-white shadow-sm rounded-lg p-4 flex flex-col">
                        <div class="flex items-start justify-between">
                            <a href="{{ route('notes.show', $note) }}"
                               class="font-semibold text-gray-800 hover:underline">{{ $note->title }}</a>
                            <form method="POST" action="{{ route('notes.pin', $note) }}">
                                @csrf @method('PATCH')
                                <button type="submit" title="Toggle pin"
                                        class="{{ $note->is_pinned ? 'text-yellow-500' : 'text-gray-300' }}">★</button>
                            </form>
                        </div>

                        @if ($note->category)
                            <span class="mt-2 self-start text-xs text-white px-2 py-0.5 rounded"
                                  style="background-color: {{ $note->category->color }}">
                                {{ $note->category->name }}
                            </span>
                        @endif

                        <p class="mt-3 text-sm text-gray-600 flex-1">{{ \Illuminate\Support\Str::limit($note->content, 120) }}</p>

                        <div class="mt-4 flex items-center gap-4 text-sm">
                            <a href="{{ route('notes.edit', $note) }}" class="text-indigo-600 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('notes.destroy', $note) }}"
                                  onsubmit="return confirm('Delete this note?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Delete</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 col-span-full">No notes found.</p>
                @endforelse
            </div>

            <div class="mt-6">{{ $notes->links() }}</div>
        </div>
    </div>
</x-app-layout>
