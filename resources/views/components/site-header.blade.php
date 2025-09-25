<header class="sticky top-0 z-10 bg-[#fff9e1] border-b border-[#e3e3e0] text-black">
    <div class="mx-auto max-w-6xl px-4">
        <div class="h-20 flex items-center justify-between gap-6">
            <div class="flex items-center gap-10">
                <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0 justify-center">
                    <img src="{{ asset('img/spiceylogo.png') }}" alt="logo" class="w-20 h-20" />
                </a>
                <nav class="flex gap-6 text-[15px] font-semibold">
                    <a href="{{ route('home') }}" class="hover:opacity-80">Home</a>
                    <a href="{{ route('shop') }}" class="hover:opacity-80">Shop</a>
                    <a href="{{ route('shipping') }}" class="hover:opacity-80">Shipping Policy</a>
                    <a href="{{ route('about') }}" class="hover:opacity-80">About</a>
                    <a href="{{ route('contact') }}" class="hover:opacity-80">Contact</a>
                </nav>
            </div>

            <div class="flex items-center gap-6 text-[15px] font-semibold">
                @auth
                    <a href="{{ url('/dashboard') }}" class="hover:opacity-80">Dashboard</a>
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
