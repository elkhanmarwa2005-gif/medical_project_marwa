<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'MediCare') }} - {{ __('nav.home') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-gray-900 bg-gray-50">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 relative overflow-hidden">
            <!-- Background Decoration -->
            <div class="absolute top-0 inset-x-0 h-96 bg-gradient-to-br from-emerald-600 to-teal-800 transform -skew-y-6 origin-top-left -z-10"></div>
            
            <div class="mb-8 z-10 flex flex-col items-center">
                <a href="/" class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center text-emerald-600 text-2xl shadow-lg">
                        <i class="fa-solid fa-notes-medical"></i>
                    </div>
                    <span class="text-3xl font-extrabold tracking-tight text-white">MediCare</span>
                </a>
            </div>

            <div class="{{ $maxWidth ?? 'sm:max-w-md' }} w-full mt-2 px-8 py-8 bg-white/90 backdrop-blur-md shadow-2xl overflow-hidden sm:rounded-2xl border border-white z-10">
                {{ $slot }}
            </div>
            
            <p class="mt-8 text-sm text-gray-500 z-10">
                &copy; {{ date('Y') }} MediCare. {{ __('nav.rights') }}
            </p>
        </div>
    </body>
</html>
