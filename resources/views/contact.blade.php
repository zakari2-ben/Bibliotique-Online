<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.contact.header') }}
        </h2>
    </x-slot>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-extrabold text-gray-900">{{ __('messages.contact.title') }}</h2>
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            <!-- Form -->
            <div class="lg:col-span-2 bg-white p-8 rounded-lg border border-gray-200 shadow-lg">
                <form class="space-y-6" action="#" method="post">
                    @csrf
                    <div>
                        <label for="message" class="sr-only">{{ __('messages.contact.message_placeholder') }}</label>
                        <textarea id="message" name="message" rows="8"
                            class="w-full px-4 py-3 rounded-md bg-gray-100 border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="{{ __('messages.contact.message_placeholder') }}"></textarea>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="sr-only">{{ __('messages.contact.name_placeholder') }}</label>
                            <input type="text" name="name" id="name"
                                class="w-full px-4 py-3 rounded-md bg-gray-100 border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                placeholder="{{ __('messages.contact.name_placeholder') }}">
                        </div>
                        <div>
                            <label for="email" class="sr-only">{{ __('messages.contact.email_placeholder') }}</label>
                            <input type="email" name="email" id="email"
                                class="w-full px-4 py-3 rounded-md bg-gray-100 border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                placeholder="{{ __('messages.contact.email_placeholder') }}">
                        </div>
                    </div>
                    <div>
                        <label for="subject" class="sr-only">{{ __('messages.contact.subject_placeholder') }}</label>
                        <input type="text" name="subject" id="subject"
                            class="w-full px-4 py-3 rounded-md bg-gray-100 border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="{{ __('messages.contact.subject_placeholder') }}">
                    </div>
                    <div>
                        <button type="submit"
                            class="px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                            {{ __('messages.contact.send_button') }}
                        </button>
                    </div>
                </form>
            </div>

            <!-- Contact Info -->
            <div class="space-y-6 text-gray-600">
                <div class="flex items-start">
                    <span class="mt-1 mr-4 text-blue-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </span>
                    <div>
                        <h3 class="text-lg text-gray-800 font-semibold">{{ __('messages.contact.address_title') }}</h3>
                        <p>{{ __('messages.contact.address_detail') }}</p>
                    </div>
                </div>

                <div class="flex items-start">
                    <span class="mt-1 mr-4 text-blue-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                    </span>
                    <div>
                        <h3 class="text-lg text-gray-800 font-semibold">{{ __('messages.contact.phone') }}</h3>
                    </div>
                </div>

                <div class="flex items-start">
                    <span class="mt-1 mr-4 text-blue-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </span>
                    <div>
                        <h3 class="text-lg text-gray-800 font-semibold">{{ __('messages.contact.email_title') }}</h3>
                        <p>{{ __('messages.contact.email_detail') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
