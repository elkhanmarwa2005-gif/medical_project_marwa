<x-guest-layout>
    <div class="text-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Créer un compte</h2>
        <p class="text-sm text-gray-500 mt-1">Rejoignez MediCare en quelques secondes</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nom complet</label>
            <div class="relative">
                <input id="name" class="w-full border border-gray-300 rounded-lg pl-10 pr-4 py-2 text-sm focus:ring-emerald-500 focus:border-emerald-500" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Jean Dupont" />
                <i class="fa-regular fa-user absolute left-3 top-3 text-gray-400"></i>
            </div>
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mb-4">
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <div class="relative">
                <input id="email" class="w-full border border-gray-300 rounded-lg pl-10 pr-4 py-2 text-sm focus:ring-emerald-500 focus:border-emerald-500" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="votre@email.com" />
                <i class="fa-regular fa-envelope absolute left-3 top-3 text-gray-400"></i>
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mb-4">
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Mot de passe</label>
            <div class="relative">
                <input id="password" class="w-full border border-gray-300 rounded-lg pl-10 pr-4 py-2 text-sm focus:ring-emerald-500 focus:border-emerald-500"
                                type="password"
                                name="password"
                                required autocomplete="new-password" placeholder="••••••••" />
                <i class="fa-solid fa-lock absolute left-3 top-3 text-gray-400"></i>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mb-6">
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Confirmer le mot de passe</label>
            <div class="relative">
                <input id="password_confirmation" class="w-full border border-gray-300 rounded-lg pl-10 pr-4 py-2 text-sm focus:ring-emerald-500 focus:border-emerald-500"
                                type="password"
                                name="password_confirmation" required autocomplete="new-password" placeholder="••••••••" />
                <i class="fa-solid fa-lock absolute left-3 top-3 text-gray-400"></i>
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div>
            <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2.5 rounded-lg transition-colors shadow-lg shadow-emerald-500/30 flex justify-center items-center gap-2">
                S'inscrire <i class="fa-solid fa-user-plus"></i>
            </button>
        </div>
        
        <div class="mt-6 text-center text-sm text-gray-600">
            Déjà inscrit ? 
            <a href="{{ route('login') }}" class="font-semibold text-emerald-600 hover:text-emerald-700">Se connecter</a>
        </div>
    </form>
</x-guest-layout>
