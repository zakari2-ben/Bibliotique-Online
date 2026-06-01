<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.book.create_title') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">

            <div class="max-w-3xl mx-auto text-center mb-8">
                <h2 class="text-3xl font-extrabold text-gray-900">{{ __('messages.book.create_title') }}</h2>
                <p class="mt-2 text-gray-600">{{ __('messages.book.create_subtitle') }}</p>
            </div>

            <div class="max-w-3xl mx-auto bg-white rounded-xl shadow-md overflow-hidden border border-gray-200">
                <form action="{{ route('book.store') }}" method="POST" enctype="multipart/form-data"
                    class="p-8 space-y-6">
                    @csrf

                    @if ($errors->any())
                        <div class="bg-red-50 border-l-4 border-red-400 p-4 mb-6 rounded-r-md">
                            <p class="text-sm text-red-700 font-bold">{{ __('messages.book.fix_errors') }}</p>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700">{{ __('messages.book.label_designation') }}</label>
                            <input type="text" name="designation" value="{{ old('designation') }}" dusk="designation"
                                class="mt-1 block w-full rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2.5 border @error('designation') border-red-500 @else border-gray-300 @enderror">
                            @error('designation')
                                <p class="text-red-600 text-xs mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">{{ __('messages.book.label_author') }}</label>
                            <input type="text" name="auteur" value="{{ old('auteur') }}" dusk="auteur"
                                class="mt-1 block w-full rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2.5 border @error('auteur') border-red-500 @else border-gray-300 @enderror">
                            @error('auteur')
                                <p class="text-red-600 text-xs mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">{{ __('messages.book.label_editor') }}</label>
                            <input type="text" name="editeur" value="{{ old('editeur') }}" dusk="editeur"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2.5 border">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">{{ __('messages.book.label_year') }}</label>
                            <input type="number" name="annee" value="{{ old('annee') }}" dusk="annee"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2.5 border">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">{{ __('messages.book.label_price') }}</label>
                            <input type="number" step="0.01" name="prix" value="{{ old('prix') }}" dusk="prix"
                                class="mt-1 block w-full rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2.5 border @error('prix') border-red-500 @else border-gray-300 @enderror">
                            @error('prix')
                                <p class="text-red-600 text-xs mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">{{ __('messages.book.label_type') }}</label>
                                <select name="type" dusk="type" class="mt-1 block w-full rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2.5 border @error('type') border-red-500 @else border-gray-300 @enderror">
                                    <option value="Texte" {{ old('type') == 'Texte' ? 'selected' : '' }}>Texte</option>
                                    <option value="Audible" {{ old('type') == 'Audible' ? 'selected' : '' }}>Audible</option>
                                    <option value="E-book" {{ old('type') == 'E-book' ? 'selected' : '' }}>E-book</option>
                                    <option value="PDF" {{ old('type') == 'PDF' ? 'selected' : '' }}>PDF</option>
                                    <option value="Vidéo" {{ old('type') == 'Vidéo' ? 'selected' : '' }}>Vidéo</option>
                                    <option value="Manga" {{ old('type') == 'Manga' ? 'selected' : '' }}>Manga</option>
                                </select>
                                @error('type')
                                    <p class="text-red-600 text-xs mt-1 font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">{{ __('messages.book.label_category') }}</label>
                                <input type="text" name="categorie" value="{{ old('categorie') }}" dusk="categorie"
                                    class="mt-1 block w-full rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2.5 border @error('categorie') border-red-500 @else border-gray-300 @enderror">
                                @error('categorie')
                                    <p class="text-red-600 text-xs mt-1 font-medium">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700">{{ __('messages.search.tags') }}</label>
                            <div class="mt-2 grid grid-cols-2 sm:grid-cols-4 gap-2">
                                @foreach ($allTags as $tag)
                                    <label class="inline-flex items-center">
                                        <input type="checkbox" name="tags[]" value="{{ $tag->id }}"
                                            {{ in_array($tag->id, old('tags', [])) ? 'checked' : '' }}
                                            dusk="tag-{{ $tag->id }}"
                                            class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                        <span class="ml-2 text-sm text-gray-600">{{ $tag->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700">{{ __('messages.book.label_description') }}</label>
                            <textarea name="description" rows="4" dusk="description"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2.5 border @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>
                            @error('description')
                                <p class="text-red-600 text-xs mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700">{{ __('messages.book.label_cover') }}</label>
                            <div class="mt-1 flex items-center">
                                <input type="file" name="cover" accept="image/*" dusk="cover"
                                    class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                            </div>
                            @error('cover')
                                <p class="text-red-600 text-xs mt-1 font-medium">{{ $message }}</p>
                            @enderror
                            <p class="text-xs text-gray-500 mt-2">{{ __('messages.book.cover_formats') }}</p>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-4 pt-6 border-t border-gray-100">
                        <a href="{{ route('book.index') }}"
                            class="text-sm font-medium text-gray-600 hover:text-gray-800 transition">{{ __('messages.book.cancel') }}</a>
                        <button type="submit" dusk="submit-button"
                            class="inline-flex justify-center py-2 px-6 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all">
                            {{ __('messages.book.save') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
