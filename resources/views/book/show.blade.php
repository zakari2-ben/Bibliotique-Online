<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.book.view') }}
        </h2>
    </x-slot>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <br />
        @if (session('success'))
            <div id="alert-success" class="flex items-center p-4 mb-4 text-green-800 rounded-lg bg-green-50 border border-green-200 transition-opacity duration-500" role="alert">
                <svg class="flex-shrink-0 w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z"/>
                </svg>
                <span class="sr-only">Succès</span>
                <div class="ms-3 text-sm font-medium">
                    {{ session('success') }}
                </div>
                <button type="button" class="ms-auto -mx-1.5 -my-1.5 bg-green-50 text-green-500 rounded-lg focus:ring-2 focus:ring-green-400 p-1.5 hover:bg-green-200 inline-flex items-center justify-center h-8 w-8" data-dismiss-target="#alert-success" aria-label="Close" onclick="this.parentElement.style.display='none'">
                    <span class="sr-only">Fermer</span>
                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                    </svg>
                </button>
            </div>
        @endif

        @if (session('error'))
            <div id="alert-error" class="flex items-center p-4 mb-4 text-red-800 rounded-lg bg-red-50 border border-red-200" role="alert">
                <svg class="flex-shrink-0 w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z"/>
                </svg>
                <span class="sr-only">Erreur</span>
                <div class="ms-3 text-sm font-medium">
                    {{ session('error') }}
                </div>
                <button type="button" class="ms-auto -mx-1.5 -my-1.5 bg-red-50 text-red-500 rounded-lg focus:ring-2 focus:ring-red-400 p-1.5 hover:bg-red-200 inline-flex items-center justify-center h-8 w-8" data-dismiss-target="#alert-error" aria-label="Close" onclick="this.parentElement.style.display='none'">
                    <span class="sr-only">Fermer</span>
                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                    </svg>
                </button>
            </div>
        @endif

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
                            @if ($book->tags->count() > 0)
                                <div class="mt-4 flex flex-wrap gap-2">
                                    @foreach ($book->tags as $tag)
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                            {{ $tag->name }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif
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
                        <form action="{{ route('book.purchase', $book->id) }}" method="POST">
                            @csrf
                            <button type="submit"
                               class="w-full flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 transition duration-150 ease-in-out">
                                {{ __('messages.book.buy') }}
                            </button>
                        </form>
                    </div>
                </div>
            </aside>

        </div>
    </div>
</x-app-layout>
