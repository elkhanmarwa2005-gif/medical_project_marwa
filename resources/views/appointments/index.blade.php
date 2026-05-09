@extends('layouts.app')
@section('title', __('appointments.title'))

@section('content')
<div x-data="appointmentsManager()" x-init="init()" class="space-y-6">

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
                       class="pl-10 pr-4 py-2 border border-gray-200 rounded-lg text-sm focus:ring-emerald-500 focus:border-emerald-500 w-full sm:w-64">
                <i class="fa-solid fa-search absolute left-3 top-3 text-gray-400"></i>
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
    <div class="flex gap-2 mb-4">
        <template x-for="s in ['all', 'pending', 'accepted', 'completed', 'cancelled_by_patient']">
            <button @click="filterStatus(s === 'all' ? '' : s)"
                    :class="status === (s === 'all' ? '' : s) ? 'bg-gray-800 text-white' : 'bg-white text-gray-600 hover:bg-gray-100'"
                    class="px-4 py-2 rounded-full text-xs font-semibold border border-gray-200 transition-colors">
                <span x-text="s === 'all' ? 'Tous' : s.replace('_', ' ').toUpperCase()"></span>
            </button>
        </template>
    </div>

    <!-- Table Zone -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden relative min-h-[300px]">
        
        <!-- Loading overlay -->
        <div x-show="loading" class="absolute inset-0 bg-white/80 z-10 flex flex-col items-center justify-center backdrop-blur-sm">
            <i class="fa-solid fa-circle-notch fa-spin text-3xl text-emerald-500 mb-2"></i>
            <span class="text-sm text-gray-500 font-medium">Chargement des données...</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 cursor-pointer" @click="sortBy('patient_name')">
                            {{ __('appointments.patient') }} <i x-show="sort === 'patient_name'" class="fa-solid" :class="direction === 'asc' ? 'fa-sort-up' : 'fa-sort-down'"></i>
                        </th>
                        <th class="px-6 py-4 cursor-pointer" @click="sortBy('medecin_name')">
                            {{ __('appointments.medecin') }} <i x-show="sort === 'medecin_name'" class="fa-solid" :class="direction === 'asc' ? 'fa-sort-up' : 'fa-sort-down'"></i>
                        </th>
                        <th class="px-6 py-4">{{ __('appointments.service') }}</th>
                        <th class="px-6 py-4 cursor-pointer" @click="sortBy('date_rdv')">
                            {{ __('appointments.date') }} <i x-show="sort === 'date_rdv'" class="fa-solid" :class="direction === 'asc' ? 'fa-sort-up' : 'fa-sort-down'"></i>
                        </th>
                        <th class="px-6 py-4">{{ __('appointments.status_label') }}</th>
                        <th class="px-6 py-4 text-right">{{ __('appointments.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 text-sm">
                    <template x-for="rdv in appointments" :key="rdv.id">
                        <tr class="hover:bg-emerald-50/30 transition-colors group">
                            <td class="px-6 py-4 font-medium text-gray-800" x-text="rdv.patient_name"></td>
                            <td class="px-6 py-4 text-gray-600" x-text="rdv.medecin_name"></td>
                            <td class="px-6 py-4 text-gray-600" x-text="rdv.service_name"></td>
                            <td class="px-6 py-4 text-gray-600">
                                <i class="fa-regular fa-calendar mr-1 text-gray-400"></i> <span x-text="rdv.date_formatted"></span>
                            </td>
                            <td class="px-6 py-4">
                                <span :class="`px-2.5 py-1 rounded-full text-xs font-semibold bg-${rdv.color}-100 text-${rdv.color}-700`" x-text="rdv.statut_label"></span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <!-- Actions Patient -->
                                @if(auth()->user()->isPatient())
                                    <a x-show="rdv.statut === 'accepted' || rdv.statut === 'completed'" 
                                       :href="`/appointments/${rdv.id}/pdf`" 
                                       target="_blank"
                                       class="text-blue-600 hover:text-blue-800 bg-blue-50 hover:bg-blue-100 p-2 rounded-lg transition-colors mr-1 inline-block" title="Télécharger PDF">
                                        <i class="fa-solid fa-file-pdf"></i>
                                    </a>

                                    <button x-show="rdv.statut === 'pending' || rdv.statut === 'accepted'" 
                                            @click="openCancelModal(rdv)" 
                                            class="text-red-500 hover:text-red-700 bg-red-50 hover:bg-red-100 p-2 rounded-lg transition-colors" title="Annuler">
                                        <i class="fa-solid fa-ban"></i>
                                    </button>
                                @endif

                                <!-- Actions Médecin -->
                                @if(auth()->user()->isMedecin())
                                    <button x-show="rdv.statut === 'pending'" 
                                            @click="updateStatus(rdv.id, 'accepted')" 
                                            class="text-green-600 hover:text-green-800 bg-green-50 hover:bg-green-100 p-2 rounded-lg transition-colors mr-1" title="Accepter">
                                        <i class="fa-solid fa-check"></i>
                                    </button>
                                    <button x-show="rdv.statut === 'pending'" 
                                            @click="updateStatus(rdv.id, 'rejected')" 
                                            class="text-red-500 hover:text-red-700 bg-red-50 hover:bg-red-100 p-2 rounded-lg transition-colors mr-1" title="Refuser">
                                        <i class="fa-solid fa-xmark"></i>
                                    </button>
                                    <button x-show="rdv.statut === 'accepted'" 
                                            @click="updateStatus(rdv.id, 'completed')" 
                                            class="text-emerald-600 hover:text-emerald-800 bg-emerald-50 hover:bg-emerald-100 p-2 rounded-lg transition-colors" title="Marquer Terminé">
                                        <i class="fa-solid fa-check-double"></i>
                                    </button>
                                @endif
                            </td>
                        </tr>
                    </template>
                    
                    <tr x-show="appointments.length === 0 && !loading">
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
        <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-between" x-show="lastPage > 1">
            <span class="text-sm text-gray-500">Page <span x-text="page"></span> sur <span x-text="lastPage"></span></span>
            <div class="flex gap-2">
                <button @click="changePage(page - 1)" :disabled="page <= 1" class="px-3 py-1 rounded-md border border-gray-200 text-sm disabled:opacity-50 hover:bg-gray-50">Précédent</button>
                <button @click="changePage(page + 1)" :disabled="page >= lastPage" class="px-3 py-1 rounded-md border border-gray-200 text-sm disabled:opacity-50 hover:bg-gray-50">Suivant</button>
            </div>
        </div>
    </div>

    <!-- Create Modal (Patient Only) -->
    @if(auth()->user()->isPatient())
    <div x-cloak x-show="showCreateModal" class="fixed inset-0 z-50 bg-gray-900/50 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.away="showCreateModal = false" class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6 transform transition-all"
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
            
            <div class="flex justify-between items-center mb-5">
                <h3 class="text-xl font-bold text-gray-800">{{ __('appointments.create_title') }}</h3>
                <button @click="showCreateModal = false" class="text-gray-400 hover:text-gray-600">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>
            
            <form @submit.prevent="submitCreate">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('appointments.service') }}</label>
                        <select x-model="form.service_id" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-emerald-500 focus:border-emerald-500">
                            <option value="">{{ __('appointments.select_service') }}</option>
                            @foreach($services as $service)
                                <option value="{{ $service->id }}">{{ $service->nom }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('appointments.medecin') }}</label>
                        <select x-model="form.medecin_id" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-emerald-500 focus:border-emerald-500" :disabled="!form.service_id || loadingDoctors">
                            <option value="">Sélectionner un médecin</option>
                            <template x-for="medecin in availableDoctors" :key="medecin.id">
                                <option :value="medecin.id" x-text="`Dr. ${medecin.name}`"></option>
                            </template>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('appointments.date') }}</label>
                        <input type="datetime-local" x-model="form.date_rdv" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-emerald-500 focus:border-emerald-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('appointments.motif') }}</label>
                        <textarea x-model="form.motif" rows="3" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-emerald-500 focus:border-emerald-500"></textarea>
                    </div>
                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" @click="showCreateModal = false" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors">
                        {{ __('appointments.cancel') }}
                    </button>
                    <button type="submit" :disabled="submitting" class="px-4 py-2 text-sm font-medium text-white bg-emerald-600 hover:bg-emerald-700 rounded-lg transition-colors flex items-center gap-2 disabled:opacity-50">
                        <i x-show="submitting" class="fa-solid fa-spinner fa-spin"></i>
                        {{ __('appointments.save') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif

    <!-- Cancel Modal (Patient) -->
    <div x-cloak x-show="showCancelModal" class="fixed inset-0 z-50 bg-gray-900/50 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.away="showCancelModal = false" class="bg-white rounded-2xl shadow-xl w-full max-w-sm p-6 text-center transform transition-all"
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:scale-95">
            
            <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4 text-red-600 text-2xl">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">{{ __('appointments.delete_confirm') }}</h3>
            <p class="text-gray-500 text-sm mb-6">{{ __('appointments.delete_warning') }}</p>
            
            <div class="flex justify-center gap-3">
                <button type="button" @click="showCancelModal = false" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg">
                    {{ __('appointments.cancel') }}
                </button>
                <button type="button" @click="confirmCancel" :disabled="submitting" class="px-4 py-2 text-sm font-medium text-white bg-red-600 hover:bg-red-700 rounded-lg flex items-center gap-2 disabled:opacity-50">
                    <i x-show="submitting" class="fa-solid fa-spinner fa-spin"></i>
                    {{ __('appointments.confirm_delete') }}
                </button>
            </div>
        </div>
    </div>

</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('appointmentsManager', () => ({
            appointments: [],
            loading: true,
            submitting: false,
            
            // Pagination & Filters
            page: 1,
            lastPage: 1,
            search: '',
            status: '',
            sort: 'date_rdv',
            direction: 'asc',

            // Modals
            showCreateModal: false,
            showCancelModal: false,
            selectedRdvId: null,

            availableDoctors: [],
            loadingDoctors: false,

            // Form Data
            form: {
                service_id: '',
                medecin_id: '',
                date_rdv: '',
                motif: ''
            },

            init() {
                this.fetchAppointments();
                
                // Watch for service change to fetch medecins
                this.$watch('form.service_id', async (newVal) => {
                    this.form.medecin_id = '';
                    this.availableDoctors = [];
                    if (!newVal) return;
                    
                    this.loadingDoctors = true;
                    try {
                        const response = await axios.get(`/api/services/${newVal}/doctors`);
                        this.availableDoctors = response.data;
                    } catch (error) {
                        this.toast('Erreur lors du chargement des médecins', 'error');
                    } finally {
                        this.loadingDoctors = false;
                    }
                });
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
                    this.toast('Erreur lors du chargement des données', 'error');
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
                this.submitting = true;
                try {
                    const response = await axios.post('{{ route("api.appointments.store") }}', this.form);
                    this.toast(response.data.message, 'success');
                    this.showCreateModal = false;
                    this.form = { service_id: '', medecin_id: '', date_rdv: '', motif: '' };
                    this.fetchAppointments();
                } catch (error) {
                    if(error.response && error.response.data.errors) {
                        const err = Object.values(error.response.data.errors)[0][0];
                        this.toast(err, 'error');
                    } else {
                        this.toast('Une erreur est survenue', 'error');
                    }
                } finally {
                    this.submitting = false;
                }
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
                    this.toast('Rendez-vous annulé avec succès', 'success');
                    this.showCancelModal = false;
                    this.selectedRdvId = null;
                    this.fetchAppointments();
                } catch (error) {
                    this.toast('Erreur lors de l\'annulation', 'error');
                } finally {
                    this.submitting = false;
                }
            },

            async updateStatus(id, newStatus) {
                try {
                    await axios.patch(`/api/appointments/${id}/status`, { statut: newStatus });
                    this.toast('Statut mis à jour', 'success');
                    this.fetchAppointments();
                } catch (error) {
                    this.toast('Erreur lors de la mise à jour', 'error');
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
        }));
    });
</script>
<style>
    [x-cloak] { display: none !important; }
</style>
@endpush
@endsection
