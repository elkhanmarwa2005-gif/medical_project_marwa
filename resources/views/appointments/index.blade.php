@extends('layouts.app')
@section('title', __('appointments.title'))

@section('content')
<div id="appointments-container" x-data="appointmentsManager()" x-init="init()" class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">{{ __('appointments.title') }}</h1>
            <p class="text-sm text-gray-500">{{ __('appointments.subtitle') }}</p>
        </div>
        
        <div class="flex items-center gap-3">
            <!-- Search -->
            <div class="relative">
                <input type="text" x-model="search" @input.debounce.500ms="fetchAppointments()" placeholder="{{ __('appointments.search_placeholder') }}" 
                       class="pl-10 pr-4 py-2 border border-gray-200 rounded-lg text-sm focus:ring-emerald-500 focus:border-emerald-500 w-full sm:w-64 rtl:pl-4 rtl:pr-10">
                <i class="fa-solid fa-search absolute left-3 top-3 text-gray-400 rtl:left-auto rtl:right-3"></i>
            </div>

            @if(auth()->user()->isPatient())
            <!-- Create Button -->
            <button @click="showCreateModal = true" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors flex items-center gap-2">
                <i class="fa-solid fa-plus"></i> {{ __('appointments.new') }}
            </button>
            @endif
        </div>
    </div>

    <!-- Filters -->
    <div class="flex gap-2 mb-4 overflow-x-auto pb-2 custom-scrollbar">
        <template x-for="s in ['all', 'pending', 'accepted', 'rejected', 'cancelled_by_patient']">
            <button @click="filterStatus(s === 'all' ? '' : s)"
                    :class="status === (s === 'all' ? '' : s) ? 'bg-gray-800 text-white' : 'bg-white text-gray-600 hover:bg-gray-100'"
                    class="px-4 py-2 rounded-full text-xs font-semibold border border-gray-200 transition-colors whitespace-nowrap">
                <span x-text="s === 'all' ? '{{ __('appointments.all') }}' : window.__('appointments.status.' + s)"></span>
            </button>
        </template>
    </div>

    <!-- Table Zone -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden relative min-h-[400px]">
        <div class="overflow-x-auto scrollbar-thin scrollbar-thumb-gray-200">
            <table class="w-full text-left border-collapse table-auto" :dir="document.documentElement.dir">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 cursor-pointer hover:bg-gray-100 transition-colors" @click="sortBy('patient_name')">
                            {{ __('appointments.patient') }} <i x-show="sort === 'patient_name'" class="fa-solid" :class="direction === 'asc' ? 'fa-sort-up' : 'fa-sort-down'"></i>
                        </th>
                        <th class="px-6 py-4 cursor-pointer hover:bg-gray-100 transition-colors" @click="sortBy('doctor_name')">
                            {{ __('appointments.doctor') }} <i x-show="sort === 'doctor_name'" class="fa-solid" :class="direction === 'asc' ? 'fa-sort-up' : 'fa-sort-down'"></i>
                        </th>
                        <th class="px-6 py-4">{{ __('appointments.service') }}</th>
                        <th class="px-6 py-4 cursor-pointer hover:bg-gray-100 transition-colors" @click="sortBy('date_rdv')">
                            {{ __('appointments.date') }} <i x-show="sort === 'date_rdv'" class="fa-solid" :class="direction === 'asc' ? 'fa-sort-up' : 'fa-sort-down'"></i>
                        </th>
                        <th class="px-6 py-4">{{ __('appointments.status_label') }}</th>
                        <th class="px-6 py-4 text-right rtl:text-left">{{ __('appointments.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 text-sm relative">
                    <!-- Skeleton Loader -->
                    <template x-if="loading">
                        <template x-for="i in 5">
                            <tr class="animate-pulse">
                                <td class="px-6 py-4"><div class="h-4 bg-gray-100 rounded w-24"></div></td>
                                <td class="px-6 py-4"><div class="h-4 bg-gray-100 rounded w-32"></div></td>
                                <td class="px-6 py-4"><div class="h-4 bg-gray-100 rounded w-20"></div></td>
                                <td class="px-6 py-4"><div class="h-4 bg-gray-100 rounded w-40"></div></td>
                                <td class="px-6 py-4"><div class="h-6 bg-gray-100 rounded-full w-20"></div></td>
                                <td class="px-6 py-4"><div class="h-8 bg-gray-100 rounded w-8 ml-auto"></div></td>
                            </tr>
                        </template>
                    </template>

                    <!-- Real Content -->
                    <template x-if="!loading">
                        <template x-for="rdv in appointments" :key="rdv.id">
                            <tr class="hover:bg-slate-50 transition-colors group">
                                <td class="px-6 py-4 font-medium text-gray-800" x-text="rdv.patient_name"></td>
                                <td class="px-6 py-4 text-gray-600" x-text="rdv.doctor_name"></td>
                                <td class="px-6 py-4 text-gray-600" x-text="rdv.service_name"></td>
                                <td class="px-6 py-4 text-gray-600">
                                    <i class="fa-regular fa-calendar mr-1 text-gray-400"></i>
                                    <span x-text="rdv.date_formatted"></span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider"
                                          :class="{
                                              'bg-yellow-100 text-yellow-700': rdv.statut === 'pending',
                                              'bg-green-100 text-green-700': rdv.statut === 'accepted',
                                              'bg-red-100 text-red-700': rdv.statut === 'rejected',
                                              'bg-gray-100 text-gray-700': rdv.statut === 'cancelled_by_patient'
                                          }">
                                        <i class="fa-solid" :class="{
                                            'fa-clock': rdv.statut === 'pending',
                                            'fa-circle-check': rdv.statut === 'accepted',
                                            'fa-circle-xmark': rdv.statut === 'rejected',
                                            'fa-ban': rdv.statut === 'cancelled_by_patient'
                                        }"></i>
                                        <span x-text="rdv.statut_label"></span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex justify-end gap-2">
                                        <!-- Actions Médecin -->
                                        @if(auth()->user()->isDoctor())
                                            <template x-if="rdv.statut === 'pending'">
                                                <div class="flex gap-2">
                                                    <button @click="updateStatus(rdv.id, 'accepted')" class="h-9 px-3 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-all shadow-sm hover:shadow-md flex items-center gap-2 text-xs font-bold uppercase">
                                                        <i class="fa-solid fa-check"></i> {{ __('appointments.status.accepted') }}
                                                    </button>
                                                    <button @click="updateStatus(rdv.id, 'rejected')" class="h-9 px-3 bg-white text-rose-600 border border-rose-200 rounded-lg hover:bg-rose-50 transition-all flex items-center gap-2 text-xs font-bold uppercase">
                                                        <i class="fa-solid fa-xmark"></i> {{ __('appointments.status.rejected') }}
                                                    </button>
                                                </div>
                                            </template>
                                        @endif

                                        <!-- Actions Patient -->
                                        @if(auth()->user()->isPatient())
                                            <template x-if="['pending', 'accepted'].includes(rdv.statut)">
                                                <button @click="openCancelModal(rdv)" class="h-9 px-3 bg-white text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50 transition-all flex items-center gap-2 text-xs font-bold uppercase">
                                                    <i class="fa-solid fa-ban"></i> {{ __('appointments.cancel') }}
                                                </button>
                                            </template>
                                            <template x-if="rdv.statut === 'accepted'">
                                                <button @click="downloadPDF(rdv.id)" class="h-9 w-9 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition-all flex items-center justify-center shadow-sm" title="PDF">
                                                    <i class="fa-solid fa-file-pdf"></i>
                                                </button>
                                            </template>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        </template>
                    </template>
                    
                    <tr x-show="!loading && appointments.length === 0">
                        <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                            <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-3">
                                <i class="fa-solid fa-calendar-xmark text-2xl text-gray-300"></i>
                            </div>
                            <p class="font-medium">{{ __('appointments.no_appointments') }}</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-between bg-gray-50/50" x-show="lastPage > 1">
            <span class="text-sm text-gray-500">Page <span x-text="page" class="font-semibold text-gray-700"></span> / <span x-text="lastPage" class="font-semibold text-gray-700"></span></span>
            <div class="flex gap-2">
                <button @click="changePage(page - 1)" :disabled="page <= 1" class="px-3 py-1.5 rounded-lg border border-gray-200 bg-white text-sm font-medium disabled:opacity-40 disabled:cursor-not-allowed hover:bg-gray-50 transition-colors shadow-sm">
                    <i class="fa-solid fa-chevron-left mr-1 rtl:mr-0 rtl:ml-1 rtl:rotate-180"></i> {{ __('appointments.prev') }}
                </button>
                <button @click="changePage(page + 1)" :disabled="page >= lastPage" class="px-3 py-1.5 rounded-lg border border-gray-200 bg-white text-sm font-medium disabled:opacity-40 disabled:cursor-not-allowed hover:bg-gray-50 transition-colors shadow-sm">
                    {{ __('appointments.next') }} <i class="fa-solid fa-chevron-right ml-1 rtl:ml-0 rtl:mr-1 rtl:rotate-180"></i>
                </button>
            </div>
        </div>
    </div>


    <!-- Create Modal (Patient Only) -->
    @if(auth()->user()->isPatient())
    <div x-cloak x-show="showCreateModal" class="fixed inset-0 z-50 bg-gray-900/60 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.away="showCreateModal = false" 
             class="bg-white rounded-3xl shadow-2xl w-full max-w-2xl max-h-[90vh] flex flex-col overflow-hidden transform transition-all"
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100">
            
            <!-- PHASE 1: FIXED HEADER -->
            <div class="px-8 py-6 border-b border-gray-100 flex justify-between items-center bg-white shrink-0 relative z-20">
                <div>
                    <h3 class="text-2xl font-bold text-gray-800 tracking-tight">{{ __('appointments.create.title') }}</h3>
                    <p class="text-gray-500 text-sm mt-1">{{ __('appointments.create.subtitle') }}</p>
                </div>
                <button @click="showCreateModal = false" class="text-gray-400 hover:text-gray-600 transition-all p-2 hover:bg-gray-50 rounded-full">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>
            
            <form @submit.prevent="submitCreate" class="flex-1 flex flex-col min-h-0">
                <!-- PHASE 2: BODY WITH INTERNAL SCROLL FOR SLOTS -->
                <div class="flex-1 p-8 space-y-6 overflow-y-auto custom-scrollbar">
                    
                    <!-- Fixed Form Fields -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-sm font-semibold text-gray-700">{{ __('appointments.label.date') }}</label>
                            <div class="relative group">
                                <input type="date" x-model="form.date" @change="fetchAvailableDoctors()" required min="{{ date('Y-m-d') }}"
                                       class="w-full border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition-all bg-gray-50/30">
                            </div>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-semibold text-gray-700">{{ __('appointments.label.service') }}</label>
                            <div class="relative group">
                                <select x-model="form.service_id" @change="fetchAvailableDoctors()" required 
                                        class="w-full border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition-all appearance-none bg-white">
                                    <option value="">{{ __('appointments.placeholder.service') }}</option>
                                    @foreach($services as $service)
                                        <option value="{{ $service->id }}">{{ $service->nom }}</option>
                                    @endforeach
                                </select>
                                <i class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none text-xs"></i>
                            </div>
                        </div>
                        <div class="md:col-span-2 space-y-2">
                            <label class="text-sm font-semibold text-gray-700">{{ __('appointments.label.doctor') }}</label>
                            <div class="relative group">
                                <select x-model="form.doctor_id" @change="fetchAvailableSlots()" required 
                                        :disabled="!form.service_id || !form.date || loadingDoctors"
                                        class="w-full border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition-all appearance-none bg-white disabled:bg-gray-50 disabled:text-gray-400">
                                    <option value="">{{ __('appointments.placeholder.doctor') }}</option>
                                    <template x-for="doctor in availableDoctors" :key="doctor.id">
                                        <option :value="doctor.id" x-text="`{{ __('common.dr') }} ${doctor.name} (${doctor.specialite || window.__('common.doctor')})`"></option>
                                    </template>
                                </select>
                                <i class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none text-xs"></i>
                                <div x-show="loadingDoctors" class="absolute right-10 top-1/2 -translate-y-1/2">
                                    <i class="fa-solid fa-spinner fa-spin text-emerald-600"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- PHASE 3: INDEPENDENT SCROLLABLE SLOTS CONTAINER -->
                    <div class="space-y-3" x-show="form.doctor_id">
                        <div class="flex items-center justify-between">
                            <h4 class="text-sm font-bold text-gray-800 uppercase tracking-widest">{{ __('appointments.label.slots') }}</h4>
                            <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">{{ __('appointments.label.duration') }}</span>
                        </div>
                        
                        <!-- Internal Scroll Window -->
                        <div class="max-h-64 overflow-y-auto pr-2 custom-scrollbar bg-gray-50/50 rounded-2xl p-4 border border-gray-100">
                            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
                                <template x-for="slot in availableSlots" :key="slot">
                                    <button type="button" @click="form.time = slot"
                                            :class="form.time === slot ? 'bg-emerald-600 text-white border-emerald-600 shadow-md transform scale-105' : 'bg-white text-gray-600 border-gray-200 hover:border-emerald-500 hover:bg-emerald-50 hover:text-emerald-700'"
                                            class="py-3 rounded-xl border text-sm font-medium transition-all duration-200 flex items-center justify-center">
                                        <span x-text="slot"></span>
                                    </button>
                                </template>
                            </div>

                            <!-- Phase 8: Empty State Slots -->
                            <template x-if="availableSlots.length === 0 && !loadingSlots">
                                <div class="py-12 flex flex-col items-center justify-center text-center space-y-3 bg-white rounded-xl border border-dashed border-gray-200">
                                    <div class="w-12 h-12 bg-rose-50 rounded-full flex items-center justify-center text-rose-500">
                                        <i class="fa-solid fa-calendar-xmark text-xl"></i>
                                    </div>
                                    <div class="space-y-1">
                                        <p class="text-sm font-bold text-gray-700">{{ __('appointments.empty_slots') }}</p>
                                        <p class="text-xs text-gray-500">{{ __('appointments.empty_slots_desc') }}</p>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Motif (Fixed in Flow) -->
                    <div class="space-y-2">
                        <label class="text-sm font-semibold text-gray-700">{{ __('appointments.motif') }}</label>
                        <textarea x-model="form.motif" rows="2" required placeholder="{{ __('appointments.motif') }}..."
                                  class="w-full border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition-all resize-none bg-white"></textarea>
                    </div>
                </div>

                <!-- PHASE 7: FIXED FOOTER -->
                <div class="px-8 py-5 bg-gray-50 border-t border-gray-100 flex items-center justify-end gap-3 shrink-0 relative z-20">
                    <button type="button" @click="showCreateModal = false" 
                            class="px-6 h-12 text-sm font-bold text-gray-500 bg-white hover:bg-gray-100 rounded-xl border border-gray-200 transition-all active:scale-95">
                        {{ __('appointments.cancel') }}
                    </button>
                    <button type="submit" :disabled="submitting || !form.time" 
                            class="px-8 h-12 text-sm font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl transition-all shadow-md shadow-emerald-600/10 hover:shadow-emerald-600/20 disabled:opacity-50 disabled:shadow-none flex items-center justify-center gap-2 active:scale-95 group">
                        <i x-show="submitting" class="fa-solid fa-spinner fa-spin"></i>
                        <span>{{ __('appointments.btn_confirm') }}</span>
                        <i x-show="!submitting" class="fa-solid fa-check text-xs group-hover:scale-110 transition-transform"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif

    <!-- Cancel Modal -->
    <div x-cloak x-show="showCancelModal" class="fixed inset-0 z-50 bg-gray-900/60 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.away="showCancelModal = false" class="bg-white rounded-3xl shadow-2xl w-full max-w-sm p-8 text-center transform transition-all"
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100">
            
            <div class="w-20 h-20 bg-rose-100 rounded-full flex items-center justify-center mx-auto mb-6 text-rose-600 text-3xl shadow-inner">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-800 mb-3">{{ __('appointments.delete_confirm') }}</h3>
            <p class="text-gray-500 text-sm leading-relaxed mb-8">{{ __('appointments.delete_warning') }}</p>
            
            <div class="flex flex-col gap-3">
                <button type="button" @click="confirmCancel" :disabled="submitting" 
                        class="w-full py-4 text-sm font-bold text-white bg-rose-600 hover:bg-rose-700 rounded-2xl flex items-center justify-center gap-3 disabled:opacity-50 transition-all duration-200 shadow-lg shadow-rose-600/20 active:scale-95">
                    <i x-show="submitting" class="fa-solid fa-spinner fa-spin"></i>
                    {{ __('appointments.confirm_delete') }}
                </button>
                <button type="button" @click="showCancelModal = false" class="w-full py-4 text-sm font-bold text-gray-500 bg-gray-50 hover:bg-gray-100 rounded-2xl transition-colors">
                    {{ __('appointments.cancel') }}
                </button>
            </div>
        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    (function() {
        const componentName = 'appointmentsManager';
        const componentData = () => ({
            appointments: @json($initialAppointments ?? []),
            loading: false,
            submitting: false,
            
            page: 1,
            lastPage: {{ $initialLastPage ?? 1 }},
            search: '',
            status: '',
            sort: 'date_rdv',
            direction: 'asc',

            showCreateModal: false,
            showCancelModal: false,
            selectedRdvId: null,
            highlightId: new URLSearchParams(window.location.search).get('id'),

            availableDoctors: [],
            loadingDoctors: false,
            availableSlots: [],
            loadingSlots: false,

            form: {
                date: '',
                service_id: '',
                doctor_id: '',
                time: '',
                motif: ''
            },

            init() {
                this.fetchAppointments();
            },

            async fetchAvailableDoctors() {
                if (!this.form.date || !this.form.service_id) return;
                
                this.form.doctor_id = '';
                this.form.time = '';
                this.availableSlots = [];
                this.availableDoctors = [];
                
                this.loadingDoctors = true;
                try {
                    const response = await axios.get('/api/available-doctors', {
                        params: {
                            date: this.form.date,
                            service_id: this.form.service_id
                        }
                    });
                    this.availableDoctors = response.data;
                    if (this.availableDoctors.length === 0) {
                        this.toast(window.__('appointments.toast.no_doctors'), 'info');
                    }
                } catch (error) {
                    this.toast(window.__('appointments.toast.error_doctors'), 'error');
                } finally {
                    this.loadingDoctors = false;
                }
            },

            async fetchAvailableSlots() {
                if (!this.form.date || !this.form.doctor_id) return;
                
                this.form.time = '';
                this.availableSlots = [];
                this.loadingSlots = true;
                
                try {
                    const response = await axios.get('/api/available-slots', {
                        params: {
                            date: this.form.date,
                            doctor_id: this.form.doctor_id
                        }
                    });
                    this.availableSlots = response.data;
                } catch (error) {
                    this.toast(window.__('appointments.toast.error_slots'), 'error');
                } finally {
                    this.loadingSlots = false;
                }
            },

            async fetchAppointments() {
                this.loading = true;
                try {
                    const response = await axios.get('{{ route("api.appointments.index") }}', {
                        params: {
                            page: this.page,
                            search: this.search,
                            status: this.status,
                            sort: this.sort,
                            direction: this.direction
                        }
                    });
                    this.appointments = response.data.data;
                    this.lastPage = response.data.last_page;
                } catch (error) {
                    this.toast(window.__('appointments.toast.error_load'), 'error');
                } finally {
                    this.loading = false;
                }
            },

            filterStatus(status) {
                this.status = status;
                this.page = 1;
                this.fetchAppointments();
            },

            sortBy(column) {
                if (this.sort === column) {
                    this.direction = this.direction === 'asc' ? 'desc' : 'asc';
                } else {
                    this.sort = column;
                    this.direction = 'asc';
                }
                this.fetchAppointments();
            },

            changePage(newPage) {
                if (newPage >= 1 && newPage <= this.lastPage) {
                    this.page = newPage;
                    this.fetchAppointments();
                }
            },

            async submitCreate() {
                if (!this.form.date || !this.form.time) return;
                
                this.submitting = true;
                const payload = {
                    service_id: this.form.service_id,
                    doctor_id: this.form.doctor_id,
                    date_rdv: `${this.form.date} ${this.form.time}`,
                    motif: this.form.motif
                };

                try {
                    const response = await axios.post('{{ route("api.appointments.store") }}', payload);
                    this.toast(response.data.message, 'success');
                    this.showCreateModal = false;
                    this.resetForm();
                    this.fetchAppointments();
                } catch (error) {
                    if(error.response && error.response.data.errors) {
                        const err = Object.values(error.response.data.errors)[0][0];
                        this.toast(err, 'error');
                    } else {
                        this.toast(window.__('appointments.toast.error_create'), 'error');
                    }
                } finally {
                    this.submitting = false;
                }
            },

            resetForm() {
                this.form = { date: '', service_id: '', doctor_id: '', time: '', motif: '' };
                this.availableDoctors = [];
                this.availableSlots = [];
            },

            openCancelModal(rdv) {
                this.selectedRdvId = rdv.id;
                this.showCancelModal = true;
            },

            async confirmCancel() {
                if (!this.selectedRdvId) return;
                this.submitting = true;
                
                try {
                    await axios.patch(`/api/appointments/${this.selectedRdvId}/status`, { statut: 'cancelled_by_patient' });
                    this.toast(window.__('appointments.toast.cancelled'), 'success');
                    this.showCancelModal = false;
                    this.selectedRdvId = null;
                    this.fetchAppointments();
                } catch (error) {
                    this.toast(window.__('appointments.toast.error_cancel'), 'error');
                } finally {
                    this.submitting = false;
                }
            },

            async updateStatus(id, newStatus) {
                try {
                    const response = await axios.patch(`/api/appointments/${id}/status`, { statut: newStatus });
                    this.toast(response.data.message || window.__('appointments.toast.updated'), 'success');
                    this.fetchAppointments();
                } catch (error) {
                    this.toast(window.__('appointments.toast.error_update'), 'error');
                }
            },

            async downloadPDF(id) {
                try {
                    const response = await axios.get(`/appointments/${id}/pdf`, { responseType: 'blob' });
                    const url = window.URL.createObjectURL(new Blob([response.data]));
                    const link = document.createElement('a');
                    link.href = url;
                    link.setAttribute('download', `rendezvous-${id}.pdf`);
                    document.body.appendChild(link);
                    link.click();
                    link.remove();
                    window.URL.revokeObjectURL(url);
                } catch (error) {
                    this.toast(window.__('appointments.toast.error_pdf'), 'error');
                }
            },

            toast(message, icon = 'success') {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: icon,
                    title: message,
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                });
            }
        });

        if (window.Alpine) {
            Alpine.data(componentName, componentData);
        } else {
            document.addEventListener('alpine:init', () => {
                Alpine.data(componentName, componentData);
            });
        }
    })();
</script>
<style>
    [x-cloak] { display: none !important; }
    .custom-scrollbar::-webkit-scrollbar { width: 6px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 20px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #cbd5e1; }
</style>
@endsection
