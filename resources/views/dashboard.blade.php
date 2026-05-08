@extends('layouts.app')
@section('title', __('nav.dashboard'))

@section('content')

{{-- Stats Grid --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">

    @if(auth()->user()->isMedecin())
    {{-- Médecin Stats --}}
    <div class="stat-card bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl p-5 text-white shadow-lg">
        <div class="flex items-center justify-between mb-3">
            <p class="text-blue-100 text-sm font-medium">{{ __('dashboard.total_rdv') }}</p>
            <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                <i class="fa-solid fa-calendar-days text-white"></i>
            </div>
        </div>
        <p class="text-3xl font-bold">{{ $stats['total_rdv'] }}</p>
    </div>

    <div class="stat-card bg-gradient-to-br from-teal-500 to-teal-600 rounded-2xl p-5 text-white shadow-lg">
        <div class="flex items-center justify-between mb-3">
            <p class="text-teal-100 text-sm font-medium">{{ __('dashboard.today') }}</p>
            <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                <i class="fa-solid fa-clock text-white"></i>
            </div>
        </div>
        <p class="text-3xl font-bold">{{ $stats['rdv_aujourdhui'] }}</p>
    </div>

    <div class="stat-card bg-gradient-to-br from-amber-500 to-orange-500 rounded-2xl p-5 text-white shadow-lg">
        <div class="flex items-center justify-between mb-3">
            <p class="text-amber-100 text-sm font-medium">{{ __('dashboard.pending') }}</p>
            <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                <i class="fa-solid fa-hourglass-half text-white"></i>
            </div>
        </div>
        <p class="text-3xl font-bold">{{ $stats['rdv_en_attente'] }}</p>
    </div>

    <div class="stat-card bg-gradient-to-br from-violet-500 to-purple-600 rounded-2xl p-5 text-white shadow-lg">
        <div class="flex items-center justify-between mb-3">
            <p class="text-violet-100 text-sm font-medium">{{ __('dashboard.total_patients') }}</p>
            <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                <i class="fa-solid fa-users text-white"></i>
            </div>
        </div>
        <p class="text-3xl font-bold">{{ $stats['total_patients'] }}</p>
    </div>

    @else
    {{-- Patient Stats --}}
    <div class="stat-card bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl p-5 text-white shadow-lg">
        <div class="flex items-center justify-between mb-3">
            <p class="text-blue-100 text-sm font-medium">{{ __('dashboard.my_rdv') }}</p>
            <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                <i class="fa-solid fa-calendar text-white"></i>
            </div>
        </div>
        <p class="text-3xl font-bold">{{ $stats['total_rdv'] }}</p>
    </div>

    <div class="stat-card bg-gradient-to-br from-amber-500 to-orange-500 rounded-2xl p-5 text-white shadow-lg">
        <div class="flex items-center justify-between mb-3">
            <p class="text-amber-100 text-sm font-medium">{{ __('dashboard.pending') }}</p>
            <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                <i class="fa-solid fa-hourglass-half text-white"></i>
            </div>
        </div>
        <p class="text-3xl font-bold">{{ $stats['rdv_en_attente'] }}</p>
    </div>

    <div class="stat-card bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl p-5 text-white shadow-lg">
        <div class="flex items-center justify-between mb-3">
            <p class="text-green-100 text-sm font-medium">{{ __('dashboard.confirmed') }}</p>
            <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                <i class="fa-solid fa-circle-check text-white"></i>
            </div>
        </div>
        <p class="text-3xl font-bold">{{ $stats['rdv_confirmes'] }}</p>
    </div>

    <div class="stat-card bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-2xl p-5 text-white shadow-lg">
        <div class="flex items-center justify-between mb-3">
            <p class="text-indigo-100 text-sm font-medium">{{ __('dashboard.upcoming') }}</p>
            <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                <i class="fa-solid fa-calendar-plus text-white"></i>
            </div>
        </div>
        <p class="text-3xl font-bold">{{ $stats['rdv_prochain'] }}</p>
    </div>
    @endif
</div>

{{-- Tableau Récents --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100">
    <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
        <h2 class="text-lg font-bold text-gray-800">{{ __('dashboard.recent_appointments') }}</h2>
        <a href="{{ route('appointments.index') }}"
           class="text-sm text-blue-600 hover:text-blue-700 font-medium flex items-center gap-1">
            {{ __('dashboard.see_all') }} <i class="fa-solid fa-arrow-right text-xs"></i>
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                <tr>
                    <th class="px-6 py-3 text-left">{{ __('appointments.patient') }}</th>
                    <th class="px-6 py-3 text-left">{{ __('appointments.service') }}</th>
                    <th class="px-6 py-3 text-left">{{ __('appointments.date') }}</th>
                    <th class="px-6 py-3 text-left">{{ __('appointments.status_label') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($recent as $rdv)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 text-xs font-bold">
                                {{ strtoupper(substr($rdv->patient->name ?? $rdv->service->nom, 0, 1)) }}
                            </div>
                            <span class="font-medium text-gray-800 text-sm">
                                {{ $rdv->patient->name ?? auth()->user()->name }}
                            </span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $rdv->service->nom }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $rdv->date_rdv->format('d/m/Y H:i') }}</td>
                    <td class="px-6 py-4">
                        @php $color = $rdv->statutColor(); @endphp
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                            bg-{{ $color }}-100 text-{{ $color }}-700">
                            {{ $rdv->statutLabel() }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-10 text-center text-gray-400">
                        <i class="fa-solid fa-calendar-xmark text-3xl mb-2 block"></i>
                        {{ __('appointments.no_appointments') }}
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection