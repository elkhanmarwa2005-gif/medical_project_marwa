<x-guest-layout :maxWidth="'sm:max-w-2xl'">
    <div class="text-center mb-8">
        <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">{{ __('auth.register_title') }}</h2>
        <p class="text-base text-gray-500 mt-2">{{ __('auth.register_subtitle') }}</p>
    </div>

    <form method="POST" action="{{ route('register') }}" 
            x-data="{ 
                role: '{{ old('role', 'patient') }}',
                service_id: '{{ old('service_id', '') }}'
            }"
            class="space-y-6">
        @csrf

        <!-- ROW 1: Name & Email -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">{{ __('auth.name') }}</label>
                <div class="relative group">
                    <input id="name" class="w-full border border-gray-200 rounded-xl pl-12 pr-4 py-4 text-sm focus:ring-emerald-500 focus:border-emerald-500 shadow-sm transition-all bg-gray-50/30" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Jean Dupont" />
                    <i class="fa-regular fa-user absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-emerald-500 transition-colors"></i>
                </div>
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div>
                <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">{{ __('auth.email') }}</label>
                <div class="relative group">
                    <input id="email" class="w-full border border-gray-200 rounded-xl pl-12 pr-4 py-4 text-sm focus:ring-emerald-500 focus:border-emerald-500 shadow-sm transition-all bg-gray-50/30" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="votre@email.com" />
                    <i class="fa-regular fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-emerald-500 transition-colors"></i>
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>
        </div>

        <!-- ROW 2: Phone & Role -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">{{ __('auth.phone') }}</label>
                <div class="relative group">
                    <input id="phone" class="w-full border border-gray-200 rounded-xl pl-12 pr-4 py-4 text-sm focus:ring-emerald-500 focus:border-emerald-500 shadow-sm transition-all bg-gray-50/30" type="text" name="phone" :value="old('phone')" required placeholder="+33 6 12 34 56 78" />
                    <i class="fa-solid fa-phone absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-emerald-500 transition-colors"></i>
                </div>
                <x-input-error :messages="$errors->get('phone')" class="mt-2" />
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">{{ __('auth.i_am_a') }}</label>
                <div class="grid grid-cols-2 gap-2 p-1 bg-gray-100 rounded-xl border border-gray-200">
                    <label class="flex items-center justify-center py-2.5 rounded-lg cursor-pointer transition-all duration-200" 
                            :class="role === 'patient' ? 'bg-white shadow-sm text-emerald-600' : 'text-gray-500 hover:text-gray-700'">
                        <input type="radio" name="role" value="patient" x-model="role" class="sr-only">
                        <span class="text-xs font-bold uppercase tracking-wider">
                            <i class="fa-solid fa-user-injured mr-1"></i> {{ __('auth.role_patient') }}
                        </span>
                    </label>
                    <label class="flex items-center justify-center py-2.5 rounded-lg cursor-pointer transition-all duration-200" 
                            :class="role === 'doctor' ? 'bg-white shadow-sm text-emerald-600' : 'text-gray-500 hover:text-gray-700'">
                        <input type="radio" name="role" value="doctor" x-model="role" class="sr-only">
                        <span class="text-xs font-bold uppercase tracking-wider">
                            <i class="fa-solid fa-user-doctor mr-1"></i> {{ __('auth.role_doctor') }}
                        </span>
                    </label>
                </div>
                <x-input-error :messages="$errors->get('role')" class="mt-2" />
            </div>
        </div>

        <!-- ROW 3: Doctor Only - Service -->
        <div x-show="role === 'doctor'" 
                x-transition:enter="transition ease-out duration-300" 
                x-transition:enter-start="opacity-0 -translate-y-4" 
                x-transition:enter-end="opacity-100 translate-y-0"
                class="bg-emerald-50/20 p-6 rounded-2xl border border-emerald-100/50">
            
            <div class="max-w-md mx-auto">
                <label for="service_id" class="block text-sm font-semibold text-gray-700 mb-2">{{ __('auth.service') }}</label>
                <div class="relative group">
                    <select id="service_id" name="service_id" x-model="service_id" 
                            class="w-full border border-gray-200 rounded-xl pl-12 pr-4 py-4 text-sm focus:ring-emerald-500 focus:border-emerald-500 shadow-sm transition-all bg-white appearance-none" 
                            :required="role === 'doctor'">
                        <option value="">{{ __('auth.select_service') }}</option>
                        @foreach($services as $service)
                            <option value="{{ $service->id }}">{{ $service->nom }}</option>
                        @endforeach
                    </select>
                    <i class="fa-solid fa-hospital absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-emerald-500 transition-colors"></i>
                    <i class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-300 text-xs pointer-events-none"></i>
                </div>
                <x-input-error :messages="$errors->get('service_id')" class="mt-2" />
            </div>
        </div>

        <!-- ROW 4: Passwords -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">{{ __('auth.password') }}</label>
                <div class="relative group">
                    <input id="password" class="w-full border border-gray-200 rounded-xl pl-12 pr-4 py-4 text-sm focus:ring-emerald-500 focus:border-emerald-500 shadow-sm transition-all bg-gray-50/30"
                                    type="password" name="password" required autocomplete="new-password" placeholder="••••••••" />
                    <i class="fa-solid fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-emerald-500 transition-colors"></i>
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">{{ __('auth.confirm_password') }}</label>
                <div class="relative group">
                    <input id="password_confirmation" class="w-full border border-gray-200 rounded-xl pl-12 pr-4 py-4 text-sm focus:ring-emerald-500 focus:border-emerald-500 shadow-sm transition-all bg-gray-50/30"
                                    type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••" />
                    <i class="fa-solid fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-emerald-500 transition-colors"></i>
                </div>
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full h-14 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-2xl transition-all shadow-lg shadow-emerald-600/20 active:scale-[0.98] flex justify-center items-center gap-3 text-lg">
                {{ __('auth.register_btn') }} <i class="fa-solid fa-user-plus text-base"></i>
            </button>
        </div>
        
        <div class="text-center text-sm text-gray-600">
            {{ __('auth.already_registered') }} 
            <a href="{{ route('login') }}" class="font-bold text-emerald-600 hover:text-emerald-700 transition-colors">{{ __('auth.login_btn') }}</a>
        </div>
    </form>
</x-guest-layout>
