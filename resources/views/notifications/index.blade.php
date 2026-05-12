@extends('layouts.app')
@section('title', __('common.notifications'))

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-8">
        <div class="flex items-center gap-4">
            <a href="javascript:history.back()" class="w-10 h-10 bg-white border border-gray-200 rounded-xl flex items-center justify-center text-gray-500 hover:text-emerald-600 hover:border-emerald-200 hover:bg-emerald-50 transition-all shadow-sm group" title="{{ __('Retour') }}">
                <i class="fa-solid fa-arrow-left group-hover:-translate-x-1 transition-transform"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">{{ __('common.notifications') }}</h1>
                <p class="text-sm text-gray-500 mt-1">{{ __('Toutes vos alertes et mises à jour en un seul endroit.') }}</p>
            </div>
        </div>
        
        @if($notifications->count() > 0)
        <form action="{{ route('api.notifications.read-all') }}" method="POST">
            @csrf
            <button type="submit" class="text-sm font-semibold text-emerald-600 hover:text-emerald-700 bg-emerald-50 px-4 py-2 rounded-xl transition-all">
                {{ __('Tout marquer comme lu') }}
            </button>
        </form>
        @endif
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="divide-y divide-gray-50">
            @forelse($notifications as $notif)
                <div class="p-5 flex gap-4 transition-all {{ $notif->read_at ? 'opacity-60' : 'bg-emerald-50/20' }}">
                    <div class="flex-shrink-0 w-12 h-12 rounded-full flex items-center justify-center {{ 'bg-' . ($notif->data['color'] ?? 'gray') . '-100 text-' . ($notif->data['color'] ?? 'gray') . '-600' }}">
                        <i class="fa-solid {{ $notif->data['icon'] ?? 'fa-info-circle' }} text-lg"></i>
                    </div>
                    
                    <div class="flex-1">
                        <div class="flex justify-between items-start">
                            <h3 class="font-bold text-gray-900">{{ $notif->data['title'] }}</h3>
                            <span class="text-[10px] font-medium text-gray-400 flex items-center gap-1 uppercase tracking-wider">
                                <i class="fa-regular fa-clock"></i>
                                {{ $notif->created_at->diffForHumans() }}
                            </span>
                        </div>
                        <p class="text-sm text-gray-600 mt-1">{{ $notif->data['message'] }}</p>
                        
                        @if(isset($notif->data['appointment_id']))
                        <div class="mt-4 flex gap-2">
                            <a href="{{ route('appointments.index', ['id' => $notif->data['appointment_id']]) }}" class="text-xs font-bold text-emerald-600 hover:bg-emerald-50 px-3 py-1.5 rounded-lg border border-emerald-100 transition-all">
                                {{ __('Voir le rendez-vous') }}
                            </a>
                        </div>
                        @endif
                    </div>

                    @if(!$notif->read_at)
                    <div class="flex-shrink-0">
                        <div class="w-2.5 h-2.5 bg-emerald-500 rounded-full"></div>
                    </div>
                    @endif
                </div>
            @empty
                <div class="py-20 text-center">
                    <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-300">
                        <i class="fa-regular fa-bell-slash text-3xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800">{{ __('Aucune notification') }}</h3>
                    <p class="text-gray-500 text-sm mt-1">{{ __('Vous n\'avez reçu aucune notification pour le moment.') }}</p>
                </div>
            @endforelse
        </div>

        @if($notifications->hasPages())
        <div class="px-6 py-4 border-t border-gray-50 bg-gray-50/50">
            {{ $notifications->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
