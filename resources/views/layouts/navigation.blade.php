<nav x-data="{ open: false, langOpen: false }" class="bg-white border-b border-gray-100 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('home') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                    </a>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    @auth
                        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                            {{ __('messages.nav.dashboard') }}
                        </x-nav-link>
                    @endauth

                    <x-nav-link :href="route('book.index')" :active="request()->routeIs('book.*')">
                        {{ __('messages.nav.books') }}
                    </x-nav-link>
                    <x-nav-link :href="route('contact')" :active="request()->routeIs('contact')">
                        {{ __('messages.nav.contact') }}
                    </x-nav-link>
                    <x-nav-link :href="route('about')" :active="request()->routeIs('about')">
                        {{ __('messages.nav.about') }}
                    </x-nav-link>
                    <x-nav-link :href="route('book.search')" :active="request()->routeIs('book.search')">
                        {{ __('messages.nav.search') }}
                    </x-nav-link>
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6 space-x-3">

                {{-- ═══════════════════════════════════════════════════════
                     Professional Language Switcher (Dropdown with flags)
                    ═══════════════════════════════════════════════════════ --}}
                <div class="relative" x-data="{ langOpen: false }">
                    <button @click="langOpen = !langOpen" @click.outside="langOpen = false"
                        class="inline-flex items-center gap-2 px-3 py-2 text-sm font-medium text-gray-600 bg-gray-50 border border-gray-200 rounded-lg hover:bg-gray-100 hover:text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-500/30 transition-all duration-200">
                        {{-- Current language flag --}}
                        @if(app()->getLocale() === 'fr')
                            <svg class="w-5 h-4 rounded-sm shadow-sm" viewBox="0 0 640 480" xmlns="http://www.w3.org/2000/svg">
                                <rect width="213.3" height="480" fill="#002395"/>
                                <rect x="213.3" width="213.4" height="480" fill="#fff"/>
                                <rect x="426.7" width="213.3" height="480" fill="#ED2939"/>
                            </svg>
                            <span>FR</span>
                        @else
                            <svg class="w-5 h-4 rounded-sm shadow-sm" viewBox="0 0 640 480" xmlns="http://www.w3.org/2000/svg">
                                <rect width="640" height="480" fill="#012169"/>
                                <path d="m75 0 244 181L562 0h78v62L400 241l240 178v61h-80L320 301 81 480H0v-60l239-178L0 64V0h75z" fill="#fff"/>
                                <path d="m424 281 216 159v40L369 281h55zm-184 20 6 35L54 480H0l240-179zM640 0v3L391 191l2-44L590 0h50zM0 0l239 176h-60L0 42V0z" fill="#C8102E"/>
                                <path d="M241 0v480h160V0H241zM0 160v160h640V160H0z" fill="#fff"/>
                                <path d="M0 193v96h640v-96H0zM273 0v480h96V0h-96z" fill="#C8102E"/>
                            </svg>
                            <span>EN</span>
                        @endif
                        <svg class="w-3.5 h-3.5 text-gray-400 transition-transform duration-200" :class="{'rotate-180': langOpen}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    {{-- Dropdown --}}
                    <div x-show="langOpen"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                         x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
                         class="absolute right-0 mt-2 w-44 bg-white rounded-xl shadow-lg ring-1 ring-black/5 border border-gray-100 overflow-hidden z-50"
                         style="display: none;">

                        <div class="py-1">
                            {{-- English Option --}}
                            <a href="{{ route('locale.switch', 'en') }}"
                               class="flex items-center gap-3 px-4 py-2.5 text-sm transition-colors duration-150
                                      {{ app()->getLocale() === 'en' ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-gray-700 hover:bg-gray-50' }}">
                                <svg class="w-5 h-4 rounded-sm shadow-sm flex-shrink-0" viewBox="0 0 640 480" xmlns="http://www.w3.org/2000/svg">
                                    <rect width="640" height="480" fill="#012169"/>
                                    <path d="m75 0 244 181L562 0h78v62L400 241l240 178v61h-80L320 301 81 480H0v-60l239-178L0 64V0h75z" fill="#fff"/>
                                    <path d="m424 281 216 159v40L369 281h55zm-184 20 6 35L54 480H0l240-179zM640 0v3L391 191l2-44L590 0h50zM0 0l239 176h-60L0 42V0z" fill="#C8102E"/>
                                    <path d="M241 0v480h160V0H241zM0 160v160h640V160H0z" fill="#fff"/>
                                    <path d="M0 193v96h640v-96H0zM273 0v480h96V0h-96z" fill="#C8102E"/>
                                </svg>
                                <span>English</span>
                                @if(app()->getLocale() === 'en')
                                    <svg class="w-4 h-4 ml-auto text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                @endif
                            </a>

                            {{-- French Option --}}
                            <a href="{{ route('locale.switch', 'fr') }}"
                               class="flex items-center gap-3 px-4 py-2.5 text-sm transition-colors duration-150
                                      {{ app()->getLocale() === 'fr' ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-gray-700 hover:bg-gray-50' }}">
                                <svg class="w-5 h-4 rounded-sm shadow-sm flex-shrink-0" viewBox="0 0 640 480" xmlns="http://www.w3.org/2000/svg">
                                    <rect width="213.3" height="480" fill="#002395"/>
                                    <rect x="213.3" width="213.4" height="480" fill="#fff"/>
                                    <rect x="426.7" width="213.3" height="480" fill="#ED2939"/>
                                </svg>
                                <span>Français</span>
                                @if(app()->getLocale() === 'fr')
                                    <svg class="w-4 h-4 ml-auto text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                @endif
                            </a>
                        </div>
                    </div>
                </div>

                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button
                                class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                                <div class="flex items-center">
                                    {{ Auth::user()->name }}

                                    @if (auth()->user()->role == 'admin')
                                        <span
                                            class="ms-2 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-white bg-red-500 rounded-full">
                                            {{-- admin --}}
                                        </span>
                                    @endif
                                </div>

                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('messages.nav.profile') }}
                            </x-dropdown-link>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                    {{ __('messages.nav.logout') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <div class="flex items-center space-x-3">
                        <a href="{{ route('login') }}"
                           class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500/30 transition-all duration-200">
                            {{ __('messages.nav.login') }}
                        </a>
                        <a href="{{ route('register') }}"
                           class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500/30 transition-all duration-200">
                            {{ __('messages.nav.register') }}
                        </a>
                    </div>
                @endauth
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open"
                    class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════
         Mobile Responsive Menu
        ═══════════════════════════════════════════════════════ --}}
    <div :class="{ 'block': open, 'hidden': !open }" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            @auth
                <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                    {{ __('messages.nav.dashboard') }}
                </x-responsive-nav-link>
            @endauth
            <x-responsive-nav-link :href="route('book.index')" :active="request()->routeIs('book.*')">
                {{ __('messages.nav.books') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('contact')" :active="request()->routeIs('contact')">
                {{ __('messages.nav.contact') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('about')" :active="request()->routeIs('about')">
                {{ __('messages.nav.about') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('book.search')" :active="request()->routeIs('book.search')">
                {{ __('messages.nav.search') }}
            </x-responsive-nav-link>

            {{-- Mobile Language Switcher --}}
            <div class="px-4 py-3 border-t border-gray-100">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">{{ __('messages.nav.language') }}</p>
                <div class="flex items-center gap-2">
                    <a href="{{ route('locale.switch', 'en') }}"
                       class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium transition-all duration-200
                              {{ app()->getLocale() === 'en' ? 'bg-blue-50 text-blue-700 ring-1 ring-blue-200' : 'text-gray-600 hover:bg-gray-50' }}">
                        <svg class="w-5 h-4 rounded-sm shadow-sm" viewBox="0 0 640 480" xmlns="http://www.w3.org/2000/svg">
                            <rect width="640" height="480" fill="#012169"/>
                            <path d="m75 0 244 181L562 0h78v62L400 241l240 178v61h-80L320 301 81 480H0v-60l239-178L0 64V0h75z" fill="#fff"/>
                            <path d="m424 281 216 159v40L369 281h55zm-184 20 6 35L54 480H0l240-179zM640 0v3L391 191l2-44L590 0h50zM0 0l239 176h-60L0 42V0z" fill="#C8102E"/>
                            <path d="M241 0v480h160V0H241zM0 160v160h640V160H0z" fill="#fff"/>
                            <path d="M0 193v96h640v-96H0zM273 0v480h96V0h-96z" fill="#C8102E"/>
                        </svg>
                        EN
                    </a>
                    <a href="{{ route('locale.switch', 'fr') }}"
                       class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium transition-all duration-200
                              {{ app()->getLocale() === 'fr' ? 'bg-blue-50 text-blue-700 ring-1 ring-blue-200' : 'text-gray-600 hover:bg-gray-50' }}">
                        <svg class="w-5 h-4 rounded-sm shadow-sm" viewBox="0 0 640 480" xmlns="http://www.w3.org/2000/svg">
                            <rect width="213.3" height="480" fill="#002395"/>
                            <rect x="213.3" width="213.4" height="480" fill="#fff"/>
                            <rect x="426.7" width="213.3" height="480" fill="#ED2939"/>
                        </svg>
                        FR
                    </a>
                </div>
            </div>
        </div>

        @auth
            <div class="pt-4 pb-1 border-t border-gray-200">
                <div class="px-4 flex items-center justify-between">
                    <div>
                        <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                        <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                    </div>
                    @if (auth()->user()->role == 'admin')
                        <span
                            class="px-2 py-0.5 text-[10px] font-bold uppercase text-white bg-red-500 rounded-full">Admin</span>
                    @endif
                </div>

                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('profile.edit')">
                        {{ __('messages.nav.profile') }}
                    </x-responsive-nav-link>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();">
                            {{ __('messages.nav.logout') }}
                        </x-responsive-nav-link>
                    </form>
                </div>
            </div>
        @else
            <div class="pt-4 pb-1 border-t border-gray-200 space-y-1">
                <x-responsive-nav-link :href="route('login')">{{ __('messages.nav.login') }}</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('register')">{{ __('messages.nav.register') }}</x-responsive-nav-link>
            </div>
        @endauth
    </div>
</nav>
