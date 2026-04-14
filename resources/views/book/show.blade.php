<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.book.view') }}
        </h2>
    </x-slot>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <br />
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <div class="lg:col-span-2">
                <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-md">
                    <div class="md:flex items-start">
                        <div class="flex-shrink-0 mr-6 mb-4 md:mb-0">
                            <img class="w-48 h-auto object-cover rounded-md shadow-lg mx-auto"
                                src="{{ asset('covers/' . $book->cover) }}" alt="Book Cover"
                                onerror="this.src='{{ asset('covers/default-book.png') }}'">
                        </div>
                        <div class="flex-grow">
                            <h3 class="text-3xl font-bold text-gray-900">{{ $book->designation }}</h3>
                            <ul class="mt-2 flex flex-wrap gap-x-4 gap-y-2 text-gray-500">
                                <li>{{ __('messages.search.by_author', ['author' => $book->auteur]) }}</li>
                                <li class="list-disc list-inside">{{ $book->type }}</li>
                            </ul>
                        </div>
                    </div>

                    <div class="mt-6 border-t border-gray-200 pt-6">
                        <h4 class="text-xl font-semibold text-gray-800">{{ __('messages.book.description') }}</h4>
                        <p class="mt-4 text-gray-600 leading-relaxed">
                            {{ $book->description }}
                        </p>
                    </div>
                </div>
            </div>

            <aside class="col-span-1">
                <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-md">
                    <h4 class="text-xl font-semibold text-gray-800 border-b border-gray-200 pb-4">
                        {{ __('messages.book.information') }}
                    </h4>

                    <ul class="mt-4 space-y-3 text-gray-600">
                        <li class="flex justify-between">
                            <span>{{ __('messages.book.year') }}:</span>
                            <span class="font-medium text-gray-900">{{ $book->annee }}</span>
                        </li>

                        <li class="flex justify-between">
                            <span>{{ __('messages.book.author') }}:</span>
                            <span class="font-medium text-gray-900">{{ $book->auteur }}</span>
                        </li>

                        <li class="flex justify-between">
                            <span>{{ __('messages.book.publisher') }}:</span>
                            <span class="font-medium text-gray-900">{{ $book->editeur }}</span>
                        </li>

                        <li class="flex justify-between">
                            <span>{{ __('messages.book.category') }}:</span>
                            <span class="font-medium text-gray-900">{{ $book->categorie }}</span>
                        </li>

                        <li class="flex justify-between">
                            <span>{{ __('messages.book.price') }}:</span>
                            <span class="font-medium text-gray-900">${{ $book->prix }}</span>
                        </li>
                    </ul>

                    <div class="mt-6">
                        <a href="#"
                           class="w-full flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                            {{ __('messages.book.buy') }}
                        </a>
                    </div>
                </div>
            </aside>

        </div>
    </div>
</x-app-layout>
