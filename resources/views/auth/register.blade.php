<x-guest-layout>
    {{-- Background layer that fills the whole page --}}
    <div class="fixed inset-0 bg-cover bg-center" style="background-image: url('{{ asset('img/bg3.png') }}')"></div>

    {{-- Foreground (same style as login) --}}
    <div class="relative z-10 min-h-screen flex items-center justify-end pr-[10rem]">
        <div class="w-full max-w-md md:max-w-2xl bg-[#fff9e1] backdrop-blur rounded-lg p-16 md:p-20">
            
            {{-- Logo --}}
            <div class="flex justify-center mb-4">
                <img src="{{ asset('img/spiceylogo.png') }}" alt="logo" class="w-40 h-40" />
            </div>

            {{-- Validation Errors --}}
            <x-validation-errors class="mb-4" />

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div>
                    <x-label for="name" value="{{ __('Name') }}" />
                    <x-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                </div>

                <div class="mt-4">
                    <x-label for="email" value="{{ __('Email') }}" />
                    <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
                </div>

                <div class="mt-4">
                    <x-label for="password" value="{{ __('Password') }}" />
                    <x-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
                </div>

                <div class="mt-4">
                    <x-label for="password_confirmation" value="{{ __('Confirm Password') }}" />
                    <x-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
                </div>

                {{-- Terms & Privacy (if enabled) --}}
                @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                    <div class="mt-4">
                        <x-label for="terms">
                            <div class="flex items-center">
                                <x-checkbox name="terms" id="terms" required />
                                <div class="ms-2">
                                    {!! __('I agree to the :terms_of_service and :privacy_policy', [
                                        'terms_of_service' => '<a target="_blank" href="'.route('terms.show').'" class="underline text-sm text-gray-600 hover:text-gray-900">'.__('Terms of Service').'</a>',
                                        'privacy_policy' => '<a target="_blank" href="'.route('policy.show').'" class="underline text-sm text-gray-600 hover:text-gray-900">'.__('Privacy Policy').'</a>',
                                    ]) !!}
                                </div>
                            </div>
                        </x-label>
                    </div>
                @endif

                <div class="flex items-center justify-between mt-6">
                    <a href="{{ route('login') }}" class="underline text-sm text-gray-600 hover:text-gray-900">
                        {{ __('Already registered?') }}
                    </a>

                    <x-button>{{ __('Register') }}</x-button>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>
