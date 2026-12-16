{{-- In resources/views/layouts/navigation.blade.php, find the "Dashboard" x-nav-link
     (inside the "Navigation Links" div) and REPLACE it with these two links. --}}
<x-nav-link :href="route('notes.index')" :active="request()->routeIs('notes.*')">
    {{ __('Notes') }}
</x-nav-link>
<x-nav-link :href="route('categories.index')" :active="request()->routeIs('categories.*')">
    {{ __('Categories') }}
</x-nav-link>

{{-- Do the same for the mobile menu: replace the Dashboard x-responsive-nav-link with: --}}
<x-responsive-nav-link :href="route('notes.index')" :active="request()->routeIs('notes.*')">
    {{ __('Notes') }}
</x-responsive-nav-link>
<x-responsive-nav-link :href="route('categories.index')" :active="request()->routeIs('categories.*')">
    {{ __('Categories') }}
</x-responsive-nav-link>
