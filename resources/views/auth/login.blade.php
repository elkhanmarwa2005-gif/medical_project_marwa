<x-guest-layout>
    <div class="text-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">{{ __('auth.welcome') }}</h2>
        <p class="text-sm text-gray-500 mt-1">{{ __('auth.login_subtitle') }}</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div class="mb-4">
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">{{ __('auth.email') }}</label>
            <div class="relative">
                <input id="email" class="w-full border border-gray-300 rounded-lg pl-10 pr-4 py-2 text-sm focus:ring-emerald-500 focus:border-emerald-500 rtl:pl-4 rtl:pr-10" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="votre@email.com" />
                <i class="fa-regular fa-envelope absolute left-3 top-3 text-gray-400 rtl:left-auto rtl:right-3"></i>
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mb-4">
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">{{ __('auth.password') }}</label>
            <div class="relative">
                <input id="password" class="w-full border border-gray-300 rounded-lg pl-10 pr-4 py-2 text-sm focus:ring-emerald-500 focus:border-emerald-500 rtl:pl-4 rtl:pr-10"
                                type="password"
                                name="password"
                                required autocomplete="current-password" placeholder="••••••••" />
                <i class="fa-solid fa-lock absolute left-3 top-3 text-gray-400 rtl:left-auto rtl:right-3"></i>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between mb-6">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-emerald-600 shadow-sm focus:ring-emerald-500 focus:ring-offset-0" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('auth.remember_me') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm font-semibold text-emerald-600 hover:text-emerald-700 transition-colors" href="{{ route('password.request') }}">
                    {{ __('auth.forgot_password') }}
                </a>
            @endif
        </div>

        <div>
            <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2.5 rounded-lg transition-colors shadow-lg shadow-emerald-500/30 flex justify-center items-center gap-2">
                {{ __('auth.login_btn') }} <i class="fa-solid fa-arrow-right-to-bracket rtl:rotate-180"></i>
            </button>
        </div>
        
        <div class="mt-6 text-center text-sm text-gray-600">
            {{ __('auth.new_patient') }} 
            <a href="{{ route('register') }}" class="font-semibold text-emerald-600 hover:text-emerald-700">{{ __('auth.create_account') }}</a>
        </div>
    </form>
</x-guest-layout>
