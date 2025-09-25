<x-guest-layout>
    {{-- Background layer that fills the whole page --}}
<div class="fixed inset-0 bg-cover bg-center" style="background-image: url('{{ asset('img/bg3.png') }}')"></div>

    {{-- Foreground (put it above the bg) --}}
    <div class="relative z-10 min-h-screen flex items-center justify-end pr-[10rem]">
        <div class="w-full max-w-md md:max-w-2xl bg-[#fff9e1] backdrop-blur rounded-lg p-16 md:p-20">
            <div class="flex justify-center mb-4">
                <img src="{{ asset('img/spiceylogo.png') }}" alt="logo" class="w-40 h-40" />
            </div>

            <x-validation-errors class="mb-4" />

            @session('status')
                <div class="mb-4 font-medium text-sm text-green-600">
                    {{ $value }}
                </div>
            @endsession

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div>
                    <x-label for="email" value="{{ __('Email') }}" />
                    <x-input id="email" class="block mt-1 w-full" type="email"
                             name="email" :value="old('email')" required autofocus autocomplete="username" />
                </div>

                <div class="mt-4">
                    <x-label for="password" value="{{ __('Password') }}" />
                    <x-input id="password" class="block mt-1 w-full" type="password"
                             name="password" required autocomplete="current-password" />
                </div>

                <label for="remember_me" class="flex items-center mt-4">
                    <x-checkbox id="remember_me" name="remember" />
                    <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
                </label>

                <div class="flex items-center justify-between mt-4">
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                           class="underline text-sm text-gray-600 hover:text-gray-900">
                            {{ __('Forgot your password?') }}
                        </a>
                    @endif

                    <x-button>{{ __('Log in') }}</x-button>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>
