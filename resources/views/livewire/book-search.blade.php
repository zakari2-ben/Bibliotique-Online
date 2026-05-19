<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="text-center mb-12">
        <h2 class="text-4xl font-extrabold text-gray-900">{{ __('messages.search.headline') }}</h2>
        <div class="mt-4 max-w-xl mx-auto">
            <input type="text" wire:model.live.debounce.300ms="search" 
                placeholder="{{ __('messages.home.search_placeholder') }}"
                class="w-full px-4 py-3 rounded-full border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-lg">
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Sidebar (Filters) -->
        <aside class="col-span-1">
            <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-md space-y-8 sticky top-4">
                <div class="flex items-center justify-between border-b border-gray-200 pb-4">
                    <h4 class="text-xl font-semibold text-gray-800">
                        {{ __('messages.search.filter_heading') }}
                    </h4>
                    <div wire:loading class="text-blue-600">
                        <svg class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </div>
                </div>

                <!-- Categories -->
                <div>
                    <h5 class="font-semibold text-gray-800 mb-3">{{ __('messages.search.categories') }}</h5>
                    <select wire:model.live="category"
                        class="w-full bg-gray-50 border border-gray-300 rounded-md text-gray-800 focus:ring-blue-500 focus:border-blue-500 text-sm p-2.5">
                        <option value="">{{ __('messages.search.all') }}</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat }}">{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Types -->
                <div>
                    <h5 class="font-semibold text-gray-800 mb-3">{{ __('messages.search.type') }}</h5>
                    <div class="space-y-2">
                        @foreach (['Texte', 'Audible', 'E-book', 'PDF', 'Vidéo', 'Manga'] as $t)
                            <label class="flex items-center text-gray-600 cursor-pointer">
                                <input type="checkbox" wire:model.live="type" value="{{ $t }}"
                                    class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                <span class="ml-2">{{ $t }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Tags -->
                <div>
                    <h5 class="font-semibold text-gray-800 mb-3">{{ __('messages.search.tags') }}</h5>
                    <div class="space-y-2 max-h-60 overflow-y-auto pr-2 custom-scrollbar">
                        @foreach ($allTags as $tag)
                            <label class="flex items-center text-gray-600 cursor-pointer">
                                <input type="checkbox" wire:model.live="tags" value="{{ $tag->id }}"
                                    class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                <span class="ml-2">{{ $tag->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="pt-4">
                    <button wire:click="resetFilters"
                        class="w-full inline-block text-center px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 transition">
                        {{ __('messages.search.reset_filters') }}
                    </button>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="col-span-1 lg:col-span-3">
            <div class="flex items-center justify-between mb-6 bg-white p-4 rounded-lg border border-gray-200 shadow-sm">
                <span class="text-gray-600 font-medium">
                    {{ trans_choice('messages.search.books_found', $books->total(), ['count' => $books->total()]) }}
                </span>
                
                <div class="flex items-center">
                    <span class="text-gray-600 mr-2">{{ __('messages.search.sort_by') }}</span>
                    <select wire:model.live="sort"
                        class="bg-gray-50 border border-gray-300 rounded-md text-gray-800 focus:ring-blue-500 focus:border-blue-500 text-sm p-2">
                        <option value="recent">{{ __('messages.search.sort.recent') }}</option>
                        <option value="date">{{ __('messages.search.sort.date') }}</option>
                        <option value="price">{{ __('messages.search.sort.price') }}</option>
                        <option value="titre">{{ __('messages.search.sort.title') }}</option>
                    </select>
                </div>
            </div>

            <div wire:loading.class="opacity-50 pointer-events-none" class="transition-opacity">
                @if ($books->count() > 0)
                    <div class="space-y-6">
                        @foreach ($books as $book)
                            <div wire:key="book-{{ $book->id }}" 
                                class="bg-white rounded-lg p-4 flex flex-col sm:flex-row items-center justify-between border border-gray-200 shadow-sm hover:shadow-lg transition group">
                                <div class="flex items-center w-full">
                                    <div class="relative overflow-hidden rounded-md mr-4 flex-shrink-0">
                                        <img src="{{ asset('covers/' . $book->cover) }}" alt="{{ $book->designation }}"
                                            class="w-20 h-28 object-cover transform group-hover:scale-110 transition duration-500"
                                            onerror="this.src='{{ asset('covers/default-book.png') }}'">
                                    </div>
                                    <div class="flex-grow">
                                        <a href="{{ route('book.show', $book->id) }}"
                                            class="text-lg font-bold text-gray-900 group-hover:text-blue-600 transition">
                                            {{ $book->designation }}
                                        </a>
                                        <p class="text-sm text-gray-600 mt-1">
                                            {{ __('messages.search.by_author', ['author' => $book->auteur]) }}
                                        </p>
                                        <div class="mt-2 flex flex-wrap gap-2">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800 border border-gray-200">
                                                {{ $book->categorie }}
                                            </span>
                                            @foreach ($book->tags as $tag)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-50 text-blue-700 border border-blue-100">
                                                    {{ $tag->name }}
                                                </span>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                <div class="text-center sm:text-right mt-4 sm:mt-0 w-full sm:w-auto">
                                    <span class="block text-2xl font-extrabold text-blue-600">{{ $book->prix }} DH</span>
                                    <a href="{{ route('book.show', $book->id) }}" 
                                        class="mt-2 inline-block px-4 py-1.5 bg-blue-600 text-white text-sm font-medium rounded hover:bg-blue-700 transition">
                                        {{ __('messages.search.details') }}
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-12">
                        {{ $books->links() }}
                    </div>
                @else
                    <div class="bg-white rounded-lg p-12 text-center border border-gray-200 shadow-sm">
                        <div class="mx-auto w-24 h-24 text-gray-300 mb-4">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 9.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ __('messages.search.no_results') }}</h3>
                        <p class="text-gray-500 mb-6">Essayez de modifier vos filtres pour trouver ce que vous cherchez.</p>
                        <button wire:click="resetFilters"
                            class="inline-block px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
                            {{ __('messages.search.reset_search') }}
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
