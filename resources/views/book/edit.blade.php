<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.book.edit_title') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">

            <div class="max-w-3xl mx-auto text-center mb-8">
                <h2 class="text-3xl font-extrabold text-gray-900">{{ __('messages.book.edit_title') }}</h2>
                <p class="mt-2 text-gray-600">
                    {{ __('messages.book.change_info', ['title' => $book->designation]) }}
                    <span class="text-blue-600 font-bold">{{ $book->designation }}</span>
                </p>
            </div>

            <div class="max-w-3xl mx-auto bg-white rounded-xl shadow-md overflow-hidden border border-gray-200">
                <form action="{{ route('book.update', $book->id) }}" method="POST" enctype="multipart/form-data"
                    class="p-8 space-y-6">
                    @csrf
                    @method('PUT')

                    @if ($errors->any())
                        <div class="bg-red-50 border-l-4 border-red-400 p-4 mb-6 rounded-r-md">
                            <p class="text-sm text-red-700 font-bold">{{ __('messages.form.errors') }}</p>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700">{{ __('messages.book.designation') }}</label>
                            <input type="text" name="designation" value="{{ old('designation', $book->designation) }}"
                                class="mt-1 block w-full rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2.5 border @error('designation') border-red-500 @else border-gray-300 @enderror">
                            @error('designation')
                                <p class="text-red-600 text-xs mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">{{ __('messages.book.author') }}</label>
                            <input type="text" name="auteur" value="{{ old('auteur', $book->auteur) }}"
                                class="mt-1 block w-full rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2.5 border @error('auteur') border-red-500 @else border-gray-300 @enderror">
                            @error('auteur')
                                <p class="text-red-600 text-xs mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">{{ __('messages.book.editor') }}</label>
                            <input type="text" name="editeur" value="{{ old('editeur', $book->editeur) }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2.5 border">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">{{ __('messages.book.year') }}</label>
                            <input type="number" name="annee" value="{{ old('annee', $book->annee) }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2.5 border">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">{{ __('messages.book.price') }}</label>
                            <input type="number" step="0.01" name="prix" value="{{ old('prix', $book->prix) }}"
                                class="mt-1 block w-full rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2.5 border @error('prix') border-red-500 @else border-gray-300 @enderror">
                            @error('prix')
                                <p class="text-red-600 text-xs mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">{{ __('messages.book.type') }}</label>
                            <select name="type" class="mt-1 block w-full rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2.5 border @error('type') border-red-500 @else border-gray-300 @enderror">
                                <option value="Texte" {{ old('type', $book->type) == 'Texte' ? 'selected' : '' }}>Texte</option>
                                <option value="Audible" {{ old('type', $book->type) == 'Audible' ? 'selected' : '' }}>Audible</option>
                                <option value="E-book" {{ old('type', $book->type) == 'E-book' ? 'selected' : '' }}>E-book</option>
                                <option value="PDF" {{ old('type', $book->type) == 'PDF' ? 'selected' : '' }}>PDF</option>
                                <option value="Vidéo" {{ old('type', $book->type) == 'Vidéo' ? 'selected' : '' }}>Vidéo</option>
                                <option value="Manga" {{ old('type', $book->type) == 'Manga' ? 'selected' : '' }}>Manga</option>
                            </select>
                            @error('type')
                                <p class="text-red-600 text-xs mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700">{{ __('messages.search.tags') }}</label>
                            <div class="mt-2 grid grid-cols-2 sm:grid-cols-4 gap-2">
                                @foreach ($allTags as $tag)
                                    <label class="inline-flex items-center">
                                        <input type="checkbox" name="tags[]" value="{{ $tag->id }}"
                                            {{ in_array($tag->id, old('tags', $book->tags->pluck('id')->toArray())) ? 'checked' : '' }}
                                            class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                        <span class="ml-2 text-sm text-gray-600">{{ $tag->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700">{{ __('messages.book.description') }}</label>
                            <textarea name="description" rows="4"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2.5 border @error('description') border-red-500 @enderror">{{ old('description', $book->description) }}</textarea>
                            @error('description')
                                <p class="text-red-600 text-xs mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700">{{ __('messages.book.cover_image') }}</label>
                            <div class="mt-2 flex items-center gap-4">
                                <div class="w-16 h-20 bg-gray-100 rounded border overflow-hidden flex-shrink-0">
                                    <img src="{{ asset('covers/' . $book->cover) }}" class="w-full h-full object-cover"
                                        onerror="this.src='{{ asset('covers/default-book.png') }}'">
                                </div>
                                <div class="flex-grow">
                                    <input type="file" name="cover" accept="image/*"
                                        class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">

                                    @if ($book->cover !== 'default-book.png')
                                        <div class="mt-2 flex items-center">
                                            <input type="checkbox" name="remove_cover" id="remove_cover" value="1"
                                                class="h-4 w-4 text-red-600 border-gray-300 rounded focus:ring-red-500">
                                            <label for="remove_cover" class="ml-2 text-sm text-red-600 font-medium cursor-pointer">
                                                {{ __('messages.book.remove_cover') }}
                                            </label>
                                        </div>
                                    @endif

                                    @error('cover')
                                        <p class="text-red-600 text-xs mt-1 font-medium">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-4 pt-6 border-t border-gray-100">
                        <a href="{{ route('book.index') }}"
                            class="text-sm font-medium text-gray-600 hover:text-gray-800 transition">{{ __('messages.book.cancel') }}</a>
                        <button type="submit"
                            class="inline-flex justify-center py-2 px-6 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-amber-600 hover:bg-amber-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-amber-500 transition-all">
                            {{ __('messages.book.update') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
