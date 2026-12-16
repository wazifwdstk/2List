@csrf

<div>
    <x-input-label for="title" value="Title" />
    <x-text-input id="title" name="title" type="text" class="mt-1 block w-full"
                  :value="old('title', $note->title)" required autofocus />
    <x-input-error :messages="$errors->get('title')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="category_id" value="Category" />
    <select id="category_id" name="category_id"
            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        <option value="">— None —</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(old('category_id', $note->category_id) == $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="content" value="Content" />
    <textarea id="content" name="content" rows="8"
              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('content', $note->content) }}</textarea>
    <x-input-error :messages="$errors->get('content')" class="mt-2" />
</div>

<label class="mt-4 inline-flex items-center">
    <input type="checkbox" name="is_pinned" value="1" @checked(old('is_pinned', $note->is_pinned))
           class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
    <span class="ml-2 text-sm text-gray-600">Pin this note</span>
</label>

<div class="mt-6 flex items-center gap-4">
    <x-primary-button>Save</x-primary-button>
    <a href="{{ route('notes.index') }}" class="text-sm text-gray-600 hover:underline">Cancel</a>
</div>
