@extends('layouts.app')
@section('title', __('nav.dashboard'))

@section('content')

<div x-data="dashboard()" x-init="initDashboard()">
    
    {{-- Header with Loader --}}
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-2xl font-bold text-gray-800">{{ __('nav.dashboard') }}</h1>
        <div x-show="loading" class="flex items-center text-teal-600">
            <i class="fa-solid fa-circle-notch fa-spin text-xl"></i>
            <span class="ml-2 text-sm font-medium">Chargement en direct...</span>
        </div>
    </div>

    {{-- Stats Grid (Skeleton Loading) --}}
    <div x-show="loading" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <template x-for="i in 4">
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 animate-pulse">
                <div class="flex justify-between items-start mb-4">
                    <div class="h-4 bg-gray-200 rounded w-1/2"></div>
                    <div class="w-12 h-12 bg-gray-200 rounded-xl"></div>
                </div>
                <div class="h-8 bg-gray-200 rounded w-1/3"></div>
            </div>
        </template>
    </div>

    {{-- Stats Grid (Loaded Data) --}}
    <div x-cloak x-show="!loading" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        
        <!-- Total Appointments -->
        <div class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl p-6 text-white shadow-lg relative overflow-hidden group min-h-[140px] flex flex-col justify-between">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-white/10 rounded-full blur-xl group-hover:scale-150 transition-transform duration-500"></div>
            <div class="flex items-center justify-between relative z-10">
                <p class="text-emerald-50 text-sm font-semibold tracking-wide uppercase" x-text="isMedecin ? '{{ __('dashboard.total_rdv') }}' : '{{ __('dashboard.my_rdv') }}'"></p>
                <div class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center border border-white/20">
                    <i class="fa-solid fa-calendar-days text-white text-lg"></i>
                </div>
            </div>
            <p class="text-4xl font-extrabold relative z-10 mt-2" x-text="stats.total_rdv"></p>
        </div>

        <!-- Today/Pending Appointments -->
        <div class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl p-6 text-white shadow-lg relative overflow-hidden group min-h-[140px] flex flex-col justify-between">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-white/10 rounded-full blur-xl group-hover:scale-150 transition-transform duration-500"></div>
            <div class="flex items-center justify-between relative z-10">
                <p class="text-emerald-50 text-sm font-semibold tracking-wide uppercase" x-text="isMedecin ? '{{ __('dashboard.today') }}' : '{{ __('dashboard.pending') }}'"></p>
                <div class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center border border-white/20">
                    <i x-show="isMedecin" class="fa-solid fa-clock text-white text-lg"></i>
                    <i x-show="!isMedecin" class="fa-solid fa-hourglass-half text-white text-lg"></i>
                </div>
            </div>
            <p class="text-4xl font-extrabold relative z-10 mt-2" x-text="isMedecin ? stats.rdv_aujourdhui : stats.rdv_en_attente"></p>
        </div>

        <!-- Pending/Confirmed -->
        <div class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl p-6 text-white shadow-lg relative overflow-hidden group min-h-[140px] flex flex-col justify-between">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-white/10 rounded-full blur-xl group-hover:scale-150 transition-transform duration-500"></div>
            <div class="flex items-center justify-between relative z-10">
                <p class="text-emerald-50 text-sm font-semibold tracking-wide uppercase" x-text="isMedecin ? '{{ __('dashboard.pending') }}' : '{{ __('dashboard.confirmed') }}'"></p>
                <div class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center border border-white/20">
                    <i x-show="isMedecin" class="fa-solid fa-hourglass-half text-white text-lg"></i>
                    <i x-show="!isMedecin" class="fa-solid fa-circle-check text-white text-lg"></i>
                </div>
            </div>
            <p class="text-4xl font-extrabold relative z-10 mt-2" x-text="isMedecin ? stats.rdv_en_attente : stats.rdv_confirmes"></p>
        </div>

        <!-- Total Patients/Upcoming -->
        <div class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl p-6 text-white shadow-lg relative overflow-hidden group min-h-[140px] flex flex-col justify-between">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-white/10 rounded-full blur-xl group-hover:scale-150 transition-transform duration-500"></div>
            <div class="flex items-center justify-between relative z-10">
                <p class="text-emerald-50 text-sm font-semibold tracking-wide uppercase" x-text="isMedecin ? '{{ __('dashboard.total_patients') }}' : '{{ __('dashboard.upcoming') }}'"></p>
                <div class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center border border-white/20">
                    <i x-show="isMedecin" class="fa-solid fa-users text-white text-lg"></i>
                    <i x-show="!isMedecin" class="fa-solid fa-calendar-plus text-white text-lg"></i>
                </div>
            </div>
            <p class="text-4xl font-extrabold relative z-10 mt-2" x-text="isMedecin ? stats.total_patients : stats.rdv_prochain"></p>
        </div>
    </div>

    {{-- Charts and Recent Activity --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        
        <!-- Charts -->
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 p-6 relative">
            <h2 class="text-lg font-bold text-gray-800 mb-4">Évolution des Rendez-vous</h2>
            
            <div x-show="loading" class="absolute inset-0 bg-white/80 z-10 flex items-center justify-center rounded-2xl">
                <i class="fa-solid fa-circle-notch fa-spin text-3xl text-emerald-500"></i>
            </div>
            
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

            <div x-show="loading" class="absolute inset-0 mt-16 bg-white/80 z-10 flex items-center justify-center">
                <i class="fa-solid fa-circle-notch fa-spin text-2xl text-emerald-500"></i>
            </div>

            <div class="flex-1 w-full overflow-hidden">
                <table class="w-full text-left">
                    <tbody class="divide-y divide-gray-50">
                        <template x-for="rdv in recent" :key="rdv.id">
                            <tr class="hover:bg-emerald-50/30 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-full bg-gradient-to-br from-emerald-100 to-teal-100 flex items-center justify-center text-teal-700 text-xs font-bold shadow-sm" x-text="rdv.patient_name.substring(0,1).toUpperCase()">
                                        </div>
                                        <div>
                                            <p class="font-semibold text-gray-800 text-sm" x-text="rdv.patient_name"></p>
                                            <p class="text-xs text-gray-500" x-text="rdv.service_name"></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">
                                    <i class="fa-regular fa-calendar mr-1 text-gray-400"></i> <span x-text="rdv.date"></span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <span :class="`px-3 py-1 rounded-full text-xs font-bold tracking-wide bg-${rdv.color}-100 text-${rdv.color}-700 border border-${rdv.color}-200`" x-text="rdv.statut_label">
                                    </span>
                                </td>
                            </tr>
                        </template>
                        <tr x-show="!loading && recent.length === 0">
                            <td colspan="3" class="px-6 py-12 text-center text-gray-400">
                                <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-3">
                                    <i class="fa-solid fa-calendar-xmark text-xl text-gray-300"></i>
                                </div>
                                <p class="font-medium text-sm">{{ __('appointments.no_appointments') }}</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('dashboard', () => ({
            loading: true,
            isMedecin: false,
            stats: {
                total_rdv: 0, rdv_aujourdhui: 0, rdv_en_attente: 0,
                total_patients: 0, rdv_confirmes: 0, rdv_prochain: 0
            },
            recent: [],
            chartData: null,
            chartInstance: null,

            async initDashboard() {
                try {
                    const response = await axios.get('{{ route("api.dashboard.stats") }}');
                    const data = response.data;
                    
                    this.isMedecin = data.isMedecin;
                    this.stats = data.stats;
                    this.recent = data.recent;
                    this.chartData = data.charts;

                    this.renderChart();
                } catch (error) {
                    console.error('Erreur lors du chargement du dashboard', error);
                } finally {
                    this.loading = false;
                }
            },

            renderChart() {
                if(!this.chartData) return;

                const options = {
                    series: [{
                        name: 'Rendez-vous',
                        data: this.chartData.appointments
                    }],
                    chart: {
                        type: 'area',
                        height: 280,
                        fontFamily: 'Inter, sans-serif',
                        toolbar: { show: false },
                        zoom: { enabled: false }
                    },
                    colors: ['#10b981'], // Emerald 500
                    fill: {
                        type: 'gradient',
                        gradient: {
                            shadeIntensity: 1,
                            opacityFrom: 0.4,
                            opacityTo: 0.05,
                            stops: [0, 90, 100]
                        }
                    },
                    dataLabels: { enabled: false },
                    stroke: { curve: 'smooth', width: 3 },
                    xaxis: {
                        categories: this.chartData.months,
                        axisBorder: { show: false },
                        axisTicks: { show: false }
                    },
                    yaxis: { show: false },
                    grid: {
                        borderColor: '#f1f5f9',
                        strokeDashArray: 4,
                        yaxis: { lines: { show: true } }
                    }
                };

                if (this.chartInstance) {
                    this.chartInstance.destroy();
                }

                this.chartInstance = new ApexCharts(document.querySelector("#appointmentsChart"), options);
                this.chartInstance.render();
            }
        }));
    });
</script>
<style>
    [x-cloak] { display: none !important; }
</style>
@endpush
@endsection