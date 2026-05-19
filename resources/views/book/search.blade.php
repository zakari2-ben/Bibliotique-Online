<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.search.page_title') }}
        </h2>
    </x-slot>

    @livewire('book-search')

</x-app-layout>
