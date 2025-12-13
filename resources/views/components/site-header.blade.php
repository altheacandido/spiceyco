<header class="sticky top-0 z-10 bg-[#fff9e1] border-b border-[#e3e3e0] text-black">
    <div class="mx-auto max-w-6xl px-4">
        <div class="h-20 flex items-center justify-between gap-6">
            <div class="flex items-center gap-10">
                <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0 justify-center">
                    <img src="{{ asset('img/spiceylogo.png') }}" alt="logo" class="w-20 h-20" />
                </a>
                @php
                    $hideNavForUserOnProfile = auth()->check() && (auth()->user()->role ?? 'user') === 'user' && request()->routeIs('profile.show');
                @endphp
                @if (! $hideNavForUserOnProfile)
                    <nav class="flex gap-6 text-[15px] font-semibold">
                        <a href="{{ route('home') }}" class="hover:opacity-80">Home</a>
                        <a href="{{ route('shop') }}" class="hover:opacity-80">Shop</a>
                        <a href="{{ route('shipping') }}" class="hover:opacity-80">Shipping Policy</a>
                        <a href="{{ route('about') }}" class="hover:opacity-80">About</a>
                        <a href="{{ route('contact') }}" class="hover:opacity-80">Contact</a>
                    </nav>
                @endif
            </div>

            <div class="flex items-center gap-6 text-[15px] font-semibold">
                @auth
                    @php $role = auth()->user()->role ?? 'user'; @endphp
                    @if($role === 'admin')
                        <a href="{{ url('/dashboard') }}" class="hover:opacity-80">Dashboard</a>
                    @else
                        <div class="relative">
                            <x-dropdown align="right" width="48">
                                <x-slot name="trigger">
                                    @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                                        <button class="flex text-sm border-2 border-transparent rounded-full focus:outline-none focus:border-[#d8d5c7]">
                                            <img class="size-10 rounded-full object-cover" src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" />
                                        </button>
                                    @else
                                        <button type="button" class="inline-flex items-center px-3 py-2 rounded-md text-[#1b1b18] bg-transparent hover:opacity-80 focus:outline-none">
                                            {{ Auth::user()->name }}
                                            <svg class="ms-2 -me-0.5 size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                            </svg>
                                        </button>
                                    @endif
                                </x-slot>

                                <x-slot name="content">
                                    <div class="block px-4 py-2 text-xs text-gray-500">{{ __('Manage Account') }}</div>
                                    <x-dropdown-link href="{{ route('profile.show') }}">{{ __('Profile') }}</x-dropdown-link>
                                    <div class="border-t border-gray-200"></div>
                                    <form method="POST" action="{{ route('logout') }}" x-data>
                                        @csrf
                                        <x-dropdown-link href="{{ route('logout') }}" @click.prevent="$root.submit();">{{ __('Log Out') }}</x-dropdown-link>
                                    </form>
                                </x-slot>
                            </x-dropdown>
                        </div>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="hover:opacity-80">Login</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                           class="px-3.5 py-1.5 border border-[#d7d7d2] rounded hover:bg-[#f7f7f5]">
                            Register
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </div>
</header>
