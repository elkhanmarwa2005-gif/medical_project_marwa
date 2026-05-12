@extends('layouts.app')
@section('title', __('nav.dashboard'))

@section('content')

<div x-data="{ isDoctor: {{ $isDoctor ? 'true' : 'false' }} }">
    
    {{-- Header --}}
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-2xl font-bold text-gray-800">{{ __('nav.dashboard') }}</h1>
    </div>



    {{-- Stats Grid (Loaded Data) --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        
        <!-- Total Appointments -->
        <div class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl p-6 text-white shadow-lg relative overflow-hidden group min-h-[140px] flex flex-col justify-between z-0">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-white/10 rounded-full blur-xl group-hover:scale-150 transition-transform duration-500"></div>
            <div class="flex items-center justify-between relative z-10">
                <p class="text-emerald-50 text-sm font-semibold tracking-wide uppercase">{{ $isDoctor ? __('dashboard.total_rdv') : __('dashboard.my_rdv') }}</p>
                <div class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center border border-white/20">
                    <i class="fa-solid fa-calendar-days text-white text-lg"></i>
                </div>
            </div>
            <p class="text-4xl font-extrabold relative z-10 mt-2">{{ $stats['total_rdv'] }}</p>
        </div>

        <!-- Today/Pending Appointments -->
        <div class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl p-6 text-white shadow-lg relative overflow-hidden group min-h-[140px] flex flex-col justify-between z-0">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-white/10 rounded-full blur-xl group-hover:scale-150 transition-transform duration-500"></div>
            <div class="flex items-center justify-between relative z-10">
                <p class="text-emerald-50 text-sm font-semibold tracking-wide uppercase">{{ $isDoctor ? __('dashboard.today') : __('dashboard.pending') }}</p>
                <div class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center border border-white/20">
                    <i class="{{ $isDoctor ? 'fa-solid fa-clock' : 'fa-solid fa-hourglass-half' }} text-white text-lg"></i>
                </div>
            </div>
            <p class="text-4xl font-extrabold relative z-10 mt-2">{{ $isDoctor ? $stats['rdv_aujourdhui'] : $stats['rdv_en_attente'] }}</p>
        </div>

        <!-- Pending/Confirmed -->
        <div class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl p-6 text-white shadow-lg relative overflow-hidden group min-h-[140px] flex flex-col justify-between z-0">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-white/10 rounded-full blur-xl group-hover:scale-150 transition-transform duration-500"></div>
            <div class="flex items-center justify-between relative z-10">
                <p class="text-emerald-50 text-sm font-semibold tracking-wide uppercase">{{ $isDoctor ? __('dashboard.pending') : __('dashboard.confirmed') }}</p>
                <div class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center border border-white/20">
                    <i class="{{ $isDoctor ? 'fa-solid fa-hourglass-half' : 'fa-solid fa-circle-check' }} text-white text-lg"></i>
                </div>
            </div>
            <p class="text-4xl font-extrabold relative z-10 mt-2">{{ $isDoctor ? $stats['rdv_en_attente'] : $stats['rdv_confirmes'] }}</p>
        </div>

        <!-- Total Patients/Upcoming -->
        <div class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl p-6 text-white shadow-lg relative overflow-hidden group min-h-[140px] flex flex-col justify-between z-0">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-white/10 rounded-full blur-xl group-hover:scale-150 transition-transform duration-500"></div>
            <div class="flex items-center justify-between relative z-10">
                <p class="text-emerald-50 text-sm font-semibold tracking-wide uppercase">{{ $isDoctor ? __('dashboard.total_patients') : __('dashboard.upcoming') }}</p>
                <div class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center border border-white/20">
                    <i class="{{ $isDoctor ? 'fa-solid fa-users' : 'fa-solid fa-calendar-plus' }} text-white text-lg"></i>
                </div>
            </div>
            <p class="text-4xl font-extrabold relative z-10 mt-2">{{ $isDoctor ? $stats['total_patients'] : $stats['rdv_prochain'] }}</p>
        </div>
    </div>

    {{-- Charts and Recent Activity --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        
        <!-- Charts -->
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 p-6 relative">
            <h2 class="text-lg font-bold text-gray-800 mb-4">{{ __('dashboard.evolution_rdv') }}</h2>
            
            
            <div id="appointmentsChart" class="w-full h-72"></div>
        </div>

        <!-- Recent Appointments Table -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 flex flex-col relative">
            <div class="flex items-center justify-between px-6 py-5 border-b border-gray-100 bg-gray-50/50 rounded-t-2xl">
                <h2 class="text-lg font-bold text-gray-800">{{ __('dashboard.recent_appointments') }}</h2>
                <a href="{{ route('appointments.index') }}"
                   class="text-sm text-teal-600 hover:text-teal-700 font-semibold flex items-center gap-1 bg-teal-50 px-3 py-1.5 rounded-lg transition-colors">
                    {{ __('dashboard.see_all') }} <i class="fa-solid fa-arrow-right text-xs ml-1"></i>
                </a>
            </div>

            <div class="flex-1 w-full overflow-hidden">
                <table class="w-full text-left">
                    <tbody class="divide-y divide-gray-50">
                        @forelse($recentActivity as $rdv)
                            <tr class="hover:bg-emerald-50/30 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-full bg-gradient-to-br from-emerald-100 to-teal-100 flex items-center justify-center text-teal-700 text-xs font-bold shadow-sm">
                                            {{ strtoupper(substr($rdv->patient->name ?? '?', 0, 1)) }}
                                        </div>
                                        <div>
                                            <p class="font-semibold text-gray-800 text-sm">{{ $rdv->patient->name ?? __('dashboard.unknown') }}</p>
                                            <p class="text-xs text-gray-500">{{ $rdv->service->nom ?? __('dashboard.unknown') }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">
                                    <i class="fa-regular fa-calendar mr-1 text-gray-400"></i> <span>{{ $rdv->date_rdv->format('d/m/Y H:i') }}</span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    @php $color = $rdv->statutColor(); @endphp
                                    <span class="px-3 py-1 rounded-full text-xs font-bold tracking-wide bg-{{ $color }}-100 text-{{ $color }}-700 border border-{{ $color }}-200">
                                        {{ $rdv->statutLabel() }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-12 text-center text-gray-400">
                                    <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-3">
                                        <i class="fa-solid fa-calendar-xmark text-xl text-gray-300"></i>
                                    </div>
                                    <p class="font-medium text-sm">{{ __('appointments.no_appointments') }}</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function initDashboardChart() {
        const chartContainer = document.querySelector("#appointmentsChart");
        if (!chartContainer) return;

        // Clear previous chart if any (to avoid duplicates in SPA)
        chartContainer.innerHTML = '';

        const options = {
            series: [{ 
                name: window.__('dashboard.appointments'), 
                data: @json($chartData) 
            }],
            chart: { 
                type: 'area', 
                height: 280, 
                fontFamily: 'Inter, sans-serif', 
                toolbar: { show: false }, 
                zoom: { enabled: false } 
            },
            colors: ['#10b981'],
            fill: { 
                type: 'gradient', 
                gradient: { shadeIntensity: 1, opacityFrom: 0.4, opacityTo: 0.05, stops: [0, 90, 100] } 
            },
            dataLabels: { enabled: false },
            stroke: { curve: 'smooth', width: 3 },
            xaxis: { 
                categories: @json($chartLabels), 
                axisBorder: { show: false }, 
                axisTicks: { show: false } 
            },
            yaxis: { show: false },
            grid: { borderColor: '#f1f5f9', strokeDashArray: 4, yaxis: { lines: { show: true } } }
        };
        
        new ApexCharts(chartContainer, options).render();
    }

    // Initial load
    document.addEventListener('DOMContentLoaded', initDashboardChart);
    // SPA load
    window.addEventListener('content-loaded', initDashboardChart);
    
    // Fallback if script is executed after event (SPA script re-execution)
    initDashboardChart();
</script>
@endpush
@endsection