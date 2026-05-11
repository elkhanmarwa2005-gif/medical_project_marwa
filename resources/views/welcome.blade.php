<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'MediCare') }} - {{ __('nav.home') }}</title>
    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .hero-media-layer {
            position: absolute;
            inset: 0;
            z-index: 0;
        }
        .hero-bg-video, .hero-bg-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .hero-text-shadow {
            text-shadow: 0 2px 12px rgba(0,0,0,0.6);
        }
    </style>
</head>
<body class="antialiased bg-slate-50 text-gray-800 font-sans">
    
    <nav class="bg-white/90 backdrop-blur-md fixed w-full z-50 border-b border-gray-100 shadow-sm transition-all">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo -->
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-400 to-teal-500 flex items-center justify-center text-white shadow-lg">
                        <i class="fa-solid fa-staff-snake text-xl"></i>
                    </div>
                    <span class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-emerald-600 to-teal-600">MediCare</span>
                </div>

                <!-- Auth & Language Links -->
                <div class="flex items-center gap-6">
                    <div class="flex items-center gap-2 text-xs font-bold text-gray-400 uppercase tracking-widest border-r pr-6 border-gray-100 rtl:border-r-0 rtl:pr-0 rtl:border-l rtl:pl-6">
                        <a href="{{ route('locale.switch', 'fr') }}" class="{{ app()->getLocale() == 'fr' ? 'text-emerald-600' : 'hover:text-emerald-500 transition-colors' }}">FR</a>
                        <span>/</span>
                        <a href="{{ route('locale.switch', 'en') }}" class="{{ app()->getLocale() == 'en' ? 'text-emerald-600' : 'hover:text-emerald-500 transition-colors' }}">EN</a>
                        <span>/</span>
                        <a href="{{ route('locale.switch', 'ar') }}" class="{{ app()->getLocale() == 'ar' ? 'text-emerald-600' : 'hover:text-emerald-500 transition-colors' }}">AR</a>
                    </div>

                    <div class="flex items-center gap-4">
                        <a href="{{ route('login') }}" class="font-medium text-gray-600 hover:text-teal-600 transition-colors">
                            {{ __('auth.login_btn') }}
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-full bg-gradient-to-r from-emerald-500 to-teal-500 text-white font-medium hover:from-emerald-600 hover:to-teal-600 shadow-md hover:shadow-lg transition-all transform hover:-translate-y-0.5">
                                {{ __('auth.register_btn') }}
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden bg-gray-900">
        <!-- Background Media Layer -->
        <div class="hero-media-layer">
            <img src="https://images.unsplash.com/photo-1512678080530-7760d81faba6?auto=format&fit=crop&q=80&w=2074" class="hero-bg-image" alt="Modern Medical Clinic">
            <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/60 to-black/40"></div>
        </div>

        <div class="absolute inset-0 bg-gradient-to-b from-emerald-50/50 to-slate-50/20 pointer-events-none"></div>
        
        <!-- Decoration circles -->
        <div class="absolute top-20 right-10 w-64 h-64 bg-emerald-200/30 rounded-full blur-3xl"></div>
        <div class="absolute bottom-10 left-10 w-72 h-72 bg-teal-200/30 rounded-full blur-3xl"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-3xl mx-auto">
                <span class="inline-block py-1 px-3 rounded-full bg-emerald-100 text-emerald-700 font-semibold text-sm mb-6 border border-emerald-200">
                    <i class="fa-solid fa-star mr-1"></i> {{ __('welcome.hero_badge') }}
                </span>
                <h1 class="text-5xl md:text-6xl font-extrabold text-white tracking-tight mb-8 leading-tight hero-text-shadow">
                    {{ __('welcome.hero_title') }} <span class="text-emerald-400">{{ __('welcome.hero_accent') }}</span>.
                </h1>
                <p class="text-xl text-gray-100 mb-10 leading-relaxed hero-text-shadow">
                    {{ __('welcome.hero_subtitle') }}
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('register') }}" class="px-8 py-4 rounded-full bg-gradient-to-r from-emerald-500 to-teal-600 text-white font-bold text-lg hover:shadow-xl transition-all transform hover:-translate-y-1">
                        {{ __('welcome.btn_appointment') }}
                    </a>
                    <a href="{{ route('login') }}" class="px-8 py-4 rounded-full bg-white text-gray-700 font-bold text-lg hover:bg-gray-50 hover:shadow-lg border border-gray-200 transition-all transform hover:-translate-y-1">
                        {{ __('welcome.btn_login') }}
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">{{ __('welcome.services_title') }}</h2>
                <p class="text-gray-500 max-w-2xl mx-auto">{{ __('welcome.services_subtitle') }}</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Service 1 -->
                <div class="bg-slate-50 rounded-3xl p-8 border border-gray-100 hover:shadow-xl hover:border-emerald-100 transition-all group">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-emerald-100 to-teal-100 flex items-center justify-center text-teal-600 text-2xl mb-6 group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-heart-pulse"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">{{ __('welcome.service_cardio') }}</h3>
                    <p class="text-gray-600">{{ __('welcome.service_cardio_desc') }}</p>
                </div>

                <!-- Service 2 -->
                <div class="bg-slate-50 rounded-3xl p-8 border border-gray-100 hover:shadow-xl hover:border-emerald-100 transition-all group">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-emerald-100 to-teal-100 flex items-center justify-center text-teal-600 text-2xl mb-6 group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-tooth"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">{{ __('welcome.service_dental') }}</h3>
                    <p class="text-gray-600">{{ __('welcome.service_dental_desc') }}</p>
                </div>

                <!-- Service 3 -->
                <div class="bg-slate-50 rounded-3xl p-8 border border-gray-100 hover:shadow-xl hover:border-emerald-100 transition-all group">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-emerald-100 to-teal-100 flex items-center justify-center text-teal-600 text-2xl mb-6 group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-baby"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">{{ __('welcome.service_pediatrics') }}</h3>
                    <p class="text-gray-600">{{ __('welcome.service_pediatrics_desc') }}</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-400 py-12 border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-staff-snake text-emerald-500 text-xl"></i>
                <span class="text-xl font-bold text-white">MediCare</span>
            </div>
            <p>&copy; {{ date('Y') }} MediCare. {{ __('nav.rights') }}</p>
        </div>
    </footer>
</body>
</html>
