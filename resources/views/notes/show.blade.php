<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $note->title }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                @if ($note->category)
                    <span class="inline-block text-xs text-white px-2 py-1 rounded"
                          style="background-color: {{ $note->category->color }}">
                        {{ $note->category->name }}
                    </span>
                @endif

                <div class="mt-4 text-gray-700 whitespace-pre-line">{{ $note->content }}</div>

                <p class="mt-6 text-xs text-gray-400">
                    Last updated {{ $note->updated_at->diffForHumans() }}
                </p>

                <div class="mt-6 flex items-center gap-4">
                    <a href="{{ route('notes.edit', $note) }}"
                       class="text-sm text-indigo-600 hover:underline">Edit</a>
                    <a href="{{ route('notes.index') }}"
                       class="text-sm text-gray-600 hover:underline">Back to notes</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
