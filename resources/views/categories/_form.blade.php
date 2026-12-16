@csrf

<div>
    <x-input-label for="name" value="Name" />
    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
                  :value="old('name', $category->name)" required autofocus />
    <x-input-error :messages="$errors->get('name')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="color" value="Colour" />
    <input id="color" name="color" type="color" value="{{ old('color', $category->color) }}"
           class="mt-1 h-10 w-20 border-gray-300 rounded">
    <x-input-error :messages="$errors->get('color')" class="mt-2" />
</div>

<div class="mt-6 flex items-center gap-4">
    <x-primary-button>Save</x-primary-button>
    <a href="{{ route('categories.index') }}" class="text-sm text-gray-600 hover:underline">Cancel</a>
</div>
