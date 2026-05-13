<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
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
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; }
        .sidebar { transition: all 0.3s ease; }
        .stat-card:hover { transform: translateY(-5px); }
        [x-cloak] { display: none !important; }
        
        /* RTL Adjustments */
        html[dir="rtl"] .ml-auto { margin-right: auto; margin-left: 0; }
        html[dir="rtl"] .mr-2 { margin-left: 0.5rem; margin-right: 0; }
        html[dir="rtl"] .border-l { border-right-width: 1px; border-left-width: 0; }
        html[dir="rtl"] .pl-6 { padding-right: 1.5rem; padding-left: 0; }
    </style>

    <script>
        window.translations = @json($jsTranslations ?? []);
        
        window.__ = function(key) {
            return window.translations[key] || key;
        }
    </script>
</head>
<body class="font-sans antialiased text-gray-900 bg-slate-50 flex h-screen overflow-hidden">

    <!-- Sidebar -->
    <aside class="w-64 flex-shrink-0 bg-white shadow-xl hidden md:flex flex-col sidebar z-20">
        <div class="h-16 flex items-center justify-center border-b border-gray-100 px-4">
            <i class="fa-solid fa-staff-snake text-emerald-600 text-2xl mr-2"></i>
            <span class="text-xl font-bold text-gray-800 tracking-tight">MediCare</span>
        </div>

        <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                <i class="fa-solid fa-chart-pie w-5 text-center {{ request()->routeIs('dashboard') ? 'text-emerald-600' : 'text-gray-400' }}"></i>
                {{ __('nav.dashboard') }}
            </a>
            
            <a href="{{ route('appointments.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('appointments.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                <i class="fa-solid fa-calendar-check w-5 text-center {{ request()->routeIs('appointments.*') ? 'text-emerald-600' : 'text-gray-400' }}"></i>
                {{ __('nav.appointments') }}
            </a>

            @if(auth()->user()->isPatient())
            <a href="{{ route('documents.view') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('documents.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                <i class="fa-solid fa-folder-open w-5 text-center {{ request()->routeIs('documents.*') ? 'text-emerald-600' : 'text-gray-400' }}"></i>
                {{ __('nav.documents') }}
            </a>
            @endif

            @if(auth()->user()->isDoctor())
            <a href="{{ route('doctor.schedule') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('doctor.schedule') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                <i class="fa-solid fa-calendar-days w-5 text-center {{ request()->routeIs('doctor.schedule') ? 'text-emerald-600' : 'text-gray-400' }}"></i>
                {{ __('nav.schedule') }}
            </a>
            @endif
        </nav>

        <div class="p-4 border-t border-gray-100">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 text-red-600 hover:bg-red-50 rounded-lg transition-colors font-medium">
                    <i class="fa-solid fa-arrow-right-from-bracket w-5 text-center"></i>
                    {{ __('nav.logout') }}
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 min-w-0 flex flex-col h-full relative overflow-hidden">
        
        <!-- Header -->
        <header class="h-16 bg-white/80 backdrop-blur-md shadow-sm border-b border-gray-100 flex items-center justify-between px-6 z-50 sticky top-0">
            
            <div class="flex items-center gap-4">
                <!-- Mobile menu button -->
                <button class="md:hidden text-gray-500 hover:text-gray-700">
                    <i class="fa-solid fa-bars text-xl"></i>
                </button>
            </div>

            <div class="flex items-center gap-6">
                <!-- Language Switcher -->
                <div class="flex items-center gap-2 text-sm font-medium">
                    <a href="{{ route('locale.switch', 'fr') }}" class="{{ app()->getLocale() == 'fr' ? 'text-emerald-600' : 'text-gray-400 hover:text-gray-600' }}">FR</a>
                    <span class="text-gray-300">|</span>
                    <a href="{{ route('locale.switch', 'en') }}" class="{{ app()->getLocale() == 'en' ? 'text-emerald-600' : 'text-gray-400 hover:text-gray-600' }}">EN</a>
                    <span class="text-gray-300">|</span>
                    <a href="{{ route('locale.switch', 'ar') }}" class="{{ app()->getLocale() == 'ar' ? 'text-emerald-600' : 'text-gray-400 hover:text-gray-600' }}">AR</a>
                </div>

                <!-- Notifications & Profile -->
            <div class="flex items-center gap-4">
                
                <!-- Notifications Dropdown -->
                <div x-data="notificationsManager()" class="relative">
                    <button @click.stop="showNotifs = !showNotifs; if(showNotifs) markAllAsRead()" class="relative p-2 text-gray-500 hover:text-emerald-600 transition-colors focus:outline-none">
                        <i class="fa-regular fa-bell text-xl"></i>
                        <span x-show="unreadCount > 0" x-cloak x-text="unreadCount" class="absolute top-0 right-0 w-4 h-4 bg-red-500 text-white text-[10px] font-bold rounded-full flex items-center justify-center border-2 border-white"></span>
                    </button>

                    <div x-show="showNotifs" @click.away="showNotifs = false" x-cloak
                         class="absolute right-0 mt-3 w-80 bg-white rounded-2xl shadow-2xl border border-gray-100 py-0 z-[999] transform transition-all origin-top-right overflow-hidden">
                        <div class="px-5 py-4 border-b border-gray-100 bg-emerald-50/30 flex justify-between items-center">
                            <h3 class="font-bold text-gray-800 flex items-center gap-2">
                                <i class="fa-solid fa-bell text-emerald-600"></i>
                                {{ __('common.notifications') }}
                            </h3>
                            <span x-show="unreadCount > 0" class="bg-emerald-100 text-emerald-700 text-[10px] px-2 py-0.5 rounded-full font-bold" x-text="unreadCount + ' ' + (unreadCount > 1 ? 'neuves' : 'neuve')"></span>
                        </div>
                        <div class="max-h-[350px] overflow-y-auto">
                            <template x-for="notif in notifications.slice(0, 3)" :key="notif.id">
                                <div @click="window.location.href = '{{ route('appointments.index') }}?id=' + notif.data.appointment_id" 
                                     class="px-5 py-4 hover:bg-emerald-50/50 border-b border-gray-50 transition-all cursor-pointer group flex gap-4" 
                                     :class="notif.read_at ? 'opacity-50' : 'bg-white'">
                                    
                                    <div class="flex-shrink-0 w-10 h-10 rounded-full flex items-center justify-center" 
                                         :class="'bg-' + (notif.data.color || 'gray') + '-100 text-' + (notif.data.color || 'gray') + '-600'">
                                        <i class="fa-solid" :class="notif.data.icon || 'fa-info-circle'"></i>
                                    </div>

                                    <div class="flex-1">
                                        <p class="text-sm font-bold text-gray-900 group-hover:text-emerald-700 transition-colors" x-text="notif.data.title"></p>
                                        <p class="text-xs text-gray-600 mt-0.5" x-text="notif.data.message"></p>
                                        <p class="text-[10px] text-gray-400 mt-2 font-medium flex items-center gap-1">
                                            <i class="fa-regular fa-clock"></i>
                                            <span x-text="notif.created_at"></span>
                                        </p>
                                    </div>
                                    
                                    <div x-show="!notif.read_at" class="w-2 h-2 bg-emerald-500 rounded-full mt-2"></div>
                                </div>
                            </template>
                            
                            <div x-show="notifications.length === 0" class="px-5 py-12 text-center flex flex-col items-center gap-3">
                                <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center text-gray-300">
                                    <i class="fa-regular fa-bell-slash text-2xl"></i>
                                </div>
                                <p class="text-gray-500 text-sm font-medium">{{ __('common.no_notifications') }}</p>
                            </div>
                        </div>
                        <div class="p-3 bg-gray-50 border-t border-gray-100 text-center">
                            <a href="{{ route('notifications.index') }}" class="text-xs font-bold text-emerald-600 hover:text-emerald-700 transition-colors uppercase tracking-wider">
                                {{ __('notification.view_all') }}
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Profile Dropdown -->
                <div class="flex items-center gap-3 border-l border-gray-200 pl-6 rtl:border-r rtl:border-l-0 rtl:pl-0 rtl:pr-6">
                    <div class="w-9 h-9 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-700 font-bold">
                        {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                    </div>
                    <div class="hidden md:block text-sm">
                        <p class="font-bold text-gray-800 leading-tight">
                            {{ auth()->user()->isDoctor() ? __('common.dr') . ' ' : '' }}{{ auth()->user()->name }}
                        </p>
                        <p class="text-gray-500 text-xs">{{ auth()->user()->isDoctor() ? __('common.medecin') : __('common.patient') }}</p>
                    </div>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main id="main-content" class="flex-1 min-w-0 overflow-x-hidden overflow-y-auto bg-slate-50 p-6">
            
            @if(session('success'))
            <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-r-lg shadow-sm flex items-start rtl:border-l-0 rtl:border-r-4 rtl:rounded-r-none rtl:rounded-l-lg">
                <i class="fa-solid fa-circle-check text-green-500 mt-0.5 mr-3 rtl:mr-0 rtl:ml-3"></i>
                <p class="text-green-700 font-medium">{{ session('success') }}</p>
            </div>
            @endif

            @if($errors->any())
            <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg shadow-sm rtl:border-l-0 rtl:border-r-4 rtl:rounded-r-none rtl:rounded-l-lg">
                <div class="flex items-start mb-2">
                    <i class="fa-solid fa-circle-exclamation text-red-500 mt-0.5 mr-3 rtl:mr-0 rtl:ml-3"></i>
                    <p class="text-red-700 font-bold">{{ __('common.oops') }}</p>
                </div>
                <ul class="list-disc list-inside text-red-600 text-sm ml-7 rtl:ml-0 rtl:mr-7">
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
            &copy; {{ date('Y') }} MediCare. {{ __('nav.rights') }}
        </footer>
    </div>

    @auth
        @if(auth()->user()->isDoctor())
            <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/locales-all.global.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            @include('partials.schedule-alpine-register')
        @endif
    @endauth

    @stack('scripts')
    
    <script>
        // Use a more robust way to set axios defaults once it's available
        document.addEventListener('DOMContentLoaded', () => {
            if (window.axios) {
                window.axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                window.axios.defaults.withCredentials = true;
            }
        });
        
        // Define the data function globally so Alpine can find it even if registered late
        window.notificationsManager = function() {
            return {
                notifications: [],
                unreadCount: 0,
                showNotifs: false,

                init() {
                    this.fetchNotifications();
                    // Polling every 30 seconds
                    setInterval(() => this.fetchNotifications(), 30000);
                },

                async fetchNotifications() {
                    try {
                        const client = window.axios || axios;
                        const response = await client.get('{{ route("api.notifications.index") }}');
                        this.notifications = response.data.notifications;
                        this.unreadCount = response.data.unread_count;
                    } catch (e) {
                        console.error('Erreur notifications', e);
                    }
                },

                async markAllAsRead() {
                    if (this.unreadCount === 0) return;
                    try {
                        const client = window.axios || axios;
                        await client.post('{{ route("api.notifications.read-all") }}');
                        this.unreadCount = 0;
                        this.notifications.forEach(n => n.read_at = new Date());
                    } catch (e) {
                        console.error('Erreur lecture', e);
                    }
                }
            };
        };

        // Register with Alpine if it's already loaded or wait for it
        if (window.Alpine) {
            Alpine.data('notificationsManager', window.notificationsManager);
        } else {
            document.addEventListener('alpine:init', () => {
                Alpine.data('notificationsManager', window.notificationsManager);
            });
        }

        // SPA-like navigation targeting #main-content
        async function navigate(url) {
            try {
                const response = await axios.get(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                const newDoc = new DOMParser().parseFromString(response.data, 'text/html');
                
                const main = document.getElementById('main-content');
                const newMain = newDoc.getElementById('main-content');
                
                if (main && newMain) {
                    main.innerHTML = newMain.innerHTML;
                    
                    // 1. Re-execute scripts inside main first
                    const scripts = Array.from(main.querySelectorAll('script'));
                    for (const oldScript of scripts) {
                        const newScript = document.createElement('script');
                        if (oldScript.src) {
                            newScript.src = oldScript.src;
                            newScript.async = false;
                        } else {
                            newScript.textContent = oldScript.textContent;
                        }
                        oldScript.parentNode.replaceChild(newScript, oldScript);
                    }
                    
                    // 2. Now initialize Alpine for the new content
                    if (window.Alpine) {
                        window.Alpine.initTree(main);
                    }
                    
                    document.title = newDoc.title;
                    history.pushState(null, '', url);

                    // Update active classes on sidebar
                    document.querySelectorAll('.sidebar a').forEach(link => {
                        link.classList.remove('bg-emerald-50', 'text-emerald-700', 'font-semibold');
                        link.classList.add('text-gray-600', 'hover:bg-gray-50', 'hover:text-gray-900');
                        link.querySelector('i').classList.remove('text-emerald-600');
                        link.querySelector('i').classList.add('text-gray-400');
                        if (link.href === url.split('?')[0]) {
                            link.classList.add('bg-emerald-50', 'text-emerald-700', 'font-semibold');
                            link.classList.remove('text-gray-600', 'hover:bg-gray-50', 'hover:text-gray-900');
                            link.querySelector('i').classList.add('text-emerald-600');
                            link.querySelector('i').classList.remove('text-gray-400');
                        }
                    });

                    // Fire event for charts/scripts re-init
                    window.dispatchEvent(new Event('content-loaded'));
                } else {
                    document.body.innerHTML = newDoc.body.innerHTML;
                    document.title = newDoc.title;
                    history.pushState(null, '', url);
                }
            } catch(e) {
                window.location.href = url;
            }
        }

        document.addEventListener('click', async e => {
            const a = e.target.closest('a');
            if (a && a.hostname === window.location.hostname && !a.target && !a.hasAttribute('download') && !a.href.includes('pdf')) {
                e.preventDefault();
                // Special handling for language links
                if (a.href.includes('/locale/')) {
                    await axios.get(a.href); // Let axios follow redirect and set session
                    window.location.reload(); // Reload softly to update all translations in header/sidebar
                } else {
                    navigate(a.href);
                }
            }
        });

        window.addEventListener('popstate', () => navigate(window.location.href));
    </script>
</body>
</html>