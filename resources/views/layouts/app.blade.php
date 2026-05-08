<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Cabinet Médical'))</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; }
        .sidebar { transition: all 0.3s ease; }
        .stat-card:hover { transform: translateY(-5px); }
    </style>
</head>
<body class="font-sans antialiased text-gray-900 bg-slate-50 flex h-screen overflow-hidden">

    <!-- Sidebar -->
    <aside class="w-64 bg-white shadow-xl hidden md:flex flex-col sidebar z-20">
        <div class="h-16 flex items-center justify-center border-b border-gray-100 px-4">
            <i class="fa-solid fa-staff-snake text-blue-600 text-2xl mr-2"></i>
            <span class="text-xl font-bold text-gray-800 tracking-tight">MediCare</span>
        </div>

        <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                <i class="fa-solid fa-chart-pie w-5 text-center {{ request()->routeIs('dashboard') ? 'text-blue-600' : 'text-gray-400' }}"></i>
                {{ __('nav.dashboard') ?? 'Dashboard' }}
            </a>
            
            <a href="{{ route('appointments.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('appointments.*') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                <i class="fa-solid fa-calendar-check w-5 text-center {{ request()->routeIs('appointments.*') ? 'text-blue-600' : 'text-gray-400' }}"></i>
                {{ __('nav.appointments') ?? 'Rendez-vous' }}
            </a>
        </nav>

        <div class="p-4 border-t border-gray-100">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 text-red-600 hover:bg-red-50 rounded-lg transition-colors font-medium">
                    <i class="fa-solid fa-arrow-right-from-bracket w-5 text-center"></i>
                    {{ __('nav.logout') ?? 'Déconnexion' }}
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col h-full relative overflow-hidden">
        
        <!-- Header -->
        <header class="h-16 bg-white/80 backdrop-blur-md shadow-sm border-b border-gray-100 flex items-center justify-between px-6 z-10 sticky top-0">
            
            <div class="flex items-center gap-4">
                <!-- Mobile menu button -->
                <button class="md:hidden text-gray-500 hover:text-gray-700">
                    <i class="fa-solid fa-bars text-xl"></i>
                </button>
            </div>

            <div class="flex items-center gap-6">
                <!-- Language Switcher -->
                <div class="flex items-center gap-2 text-sm font-medium">
                    <a href="{{ route('locale.switch', 'fr') }}" class="{{ app()->getLocale() == 'fr' ? 'text-blue-600' : 'text-gray-400 hover:text-gray-600' }}">FR</a>
                    <span class="text-gray-300">|</span>
                    <a href="{{ route('locale.switch', 'en') }}" class="{{ app()->getLocale() == 'en' ? 'text-blue-600' : 'text-gray-400 hover:text-gray-600' }}">EN</a>
                </div>

                <!-- User Profile -->
                <div class="flex items-center gap-3 border-l border-gray-200 pl-6">
                    <div class="w-9 h-9 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 font-bold">
                        {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                    </div>
                    <div class="hidden md:block text-sm">
                        <p class="font-bold text-gray-800 leading-tight">{{ auth()->user()->name ?? 'User' }}</p>
                        <p class="text-gray-500 text-xs">{{ auth()->user()->isMedecin() ? 'Médecin' : 'Patient' }}</p>
                    </div>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-slate-50 p-6">
            
            @if(session('success'))
            <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-r-lg shadow-sm flex items-start">
                <i class="fa-solid fa-circle-check text-green-500 mt-0.5 mr-3"></i>
                <p class="text-green-700 font-medium">{{ session('success') }}</p>
            </div>
            @endif

            @if($errors->any())
            <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg shadow-sm">
                <div class="flex items-start mb-2">
                    <i class="fa-solid fa-circle-exclamation text-red-500 mt-0.5 mr-3"></i>
                    <p class="text-red-700 font-bold">Oops! Il y a des erreurs :</p>
                </div>
                <ul class="list-disc list-inside text-red-600 text-sm ml-7">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            @yield('content')
        </main>
        
        <!-- Footer -->
        <footer class="bg-white border-t border-gray-100 py-4 px-6 text-center text-sm text-gray-500">
            &copy; {{ date('Y') }} MediCare. {{ __('nav.rights') ?? 'Tous droits réservés.' }}
        </footer>
    </div>

    @stack('scripts')
</body>
</html>