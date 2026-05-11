@extends('layouts.app')
@section('title', 'Mon Agenda & Disponibilités')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Agenda & Disponibilités</h1>
        <p class="text-sm text-gray-500">Gérez vos horaires de travail et consultez vos rendez-vous.</p>
    </div>
</div>

<div x-data="scheduleManager()" x-init="init()" class="grid grid-cols-1 xl:grid-cols-3 gap-6">

    <!-- Section Disponibilités (Left Column) -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 xl:col-span-1 h-fit">
        <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i class="fa-solid fa-clock text-emerald-500"></i> Mes Disponibilités
        </h2>

        @php
            $days = [
                ['id' => 'monday', 'name' => 'Lundi'],
                ['id' => 'tuesday', 'name' => 'Mardi'],
                ['id' => 'wednesday', 'name' => 'Mercredi'],
                ['id' => 'thursday', 'name' => 'Jeudi'],
                ['id' => 'friday', 'name' => 'Vendredi'],
                ['id' => 'saturday', 'name' => 'Samedi'],
                ['id' => 'sunday', 'name' => 'Dimanche'],
            ];
            $availabilities = auth()->user()->availabilities;
        @endphp

        <form @submit.prevent="submitForm" class="space-y-4">
            @csrf
            @foreach($days as $index => $day)
                @php
                    $av = $availabilities->where('day_of_week', $day['id'])->first();
                    $isAvailable = $av ? $av->is_available : in_array($day['id'], ['monday', 'tuesday', 'wednesday', 'thursday', 'friday']);
                    $start = $av ? substr($av->start_time, 0, 5) : '09:00';
                    $end = $av ? substr($av->end_time, 0, 5) : '17:00';
                @endphp
                <div x-data="{ available: {{ $isAvailable ? 'true' : 'false' }} }" class="p-4 rounded-xl border transition-colors" :class="available ? 'border-emerald-200 bg-emerald-50/30' : 'border-gray-100 bg-gray-50'">
                    <div class="flex items-center justify-between mb-3">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="availabilities[{{ $index }}][is_available]" x-model="available" value="1" {{ $isAvailable ? 'checked' : '' }} class="rounded text-emerald-600 focus:ring-emerald-500 w-4 h-4">
                            <input type="hidden" name="availabilities[{{ $index }}][day_of_week]" value="{{ $day['id'] }}">
                            <span class="font-semibold text-gray-700 capitalize">{{ $day['name'] }}</span>
                        </label>
                    </div>
                    
                    <div x-show="available" class="flex items-center gap-2" x-transition>
                        <input type="time" name="availabilities[{{ $index }}][start_time]" value="{{ $start }}" :required="available" class="w-full border border-gray-300 rounded-lg px-2 py-1.5 text-sm focus:ring-emerald-500 focus:border-emerald-500">
                        <span class="text-gray-400 text-sm">à</span>
                        <input type="time" name="availabilities[{{ $index }}][end_time]" value="{{ $end }}" :required="available" class="w-full border border-gray-300 rounded-lg px-2 py-1.5 text-sm focus:ring-emerald-500 focus:border-emerald-500">
                    </div>
                    <div x-show="!available" class="text-xs text-gray-400 font-medium italic">
                        Indisponible ce jour
                    </div>
                </div>
            @endforeach

            <button type="submit" :disabled="saving" class="w-full py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-medium transition-colors flex justify-center items-center gap-2 shadow-md hover:shadow-lg disabled:opacity-50 disabled:cursor-not-allowed">
                <i x-show="!saving" class="fa-solid fa-floppy-disk"></i>
                <i x-show="saving" class="fa-solid fa-spinner fa-spin"></i>
                <span x-text="saving ? 'Enregistrement...' : 'Enregistrer les horaires'"></span>
            </button>
        </form>
    </div>

    <!-- Section Calendrier (Right Column) -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 xl:col-span-2">
        <div id="calendar" class="min-h-[600px]"></div>
    </div>

</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/locales/fr.global.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('scheduleManager', () => ({
            saving: false,
            calendar: null,
            days: [
                { id: 'monday', name: 'Lundi', is_available: true, start_time: '09:00', end_time: '17:00' },
                { id: 'tuesday', name: 'Mardi', is_available: true, start_time: '09:00', end_time: '17:00' },
                { id: 'wednesday', name: 'Mercredi', is_available: true, start_time: '09:00', end_time: '17:00' },
                { id: 'thursday', name: 'Jeudi', is_available: true, start_time: '09:00', end_time: '17:00' },
                { id: 'friday', name: 'Vendredi', is_available: true, start_time: '09:00', end_time: '17:00' },
                { id: 'saturday', name: 'Samedi', is_available: false, start_time: '09:00', end_time: '13:00' },
                { id: 'sunday', name: 'Dimanche', is_available: false, start_time: '09:00', end_time: '12:00' },
            ],

            async init() {
                await this.fetchAvailabilities();
                this.initCalendar();
            },

            async fetchAvailabilities() {
                try {
                    const response = await axios.get('{{ route("api.doctor.availabilities.get") }}');
                    const data = response.data;
                    
                    if (data && data.length > 0) {
                        // Map the fetched data to our local state
                        data.forEach(serverDay => {
                            let localDay = this.days.find(d => d.id === serverDay.day_of_week);
                            if(localDay) {
                                localDay.is_available = serverDay.is_available === 1 || serverDay.is_available === true;
                                localDay.start_time = serverDay.start_time.substring(0, 5); // get HH:mm
                                localDay.end_time = serverDay.end_time.substring(0, 5);
                            }
                        });
                    }
                } catch (error) {
                    console.error("Could not fetch availabilities", error);
                }
            },

            async submitForm(e) {
                const formData = new FormData(e.target);
                this.saving = true;
                
                try {
                    const response = await axios.post('{{ route("doctor.availabilities.store") }}', formData);
                    
                    // Show success toast
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: response.data.message,
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true
                    });

                    // Update local state and calendar
                    await this.fetchAvailabilities();
                    this.updateCalendarBusinessHours();
                    this.calendar.refetchEvents();

                } catch (error) {
                    Swal.fire('Erreur', 'Impossible d\'enregistrer les disponibilités', 'error');
                } finally {
                    this.saving = false;
                }
            },

            updateCalendarBusinessHours() {
                if (!this.calendar) return;
                
                const bHours = this.days.filter(d => d.is_available).map(d => {
                    let dayNum = ['sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'].indexOf(d.id);
                    return {
                        daysOfWeek: [dayNum],
                        startTime: d.start_time,
                        endTime: d.end_time
                    };
                });
                
                this.calendar.setOption('businessHours', bHours);
            },

            initCalendar() {
                const calendarEl = document.getElementById('calendar');
                
                // Map local days to FullCalendar businessHours format
                let bHours = this.days.filter(d => d.is_available).map(d => {
                    let dayNum = ['sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'].indexOf(d.id);
                    return {
                        daysOfWeek: [dayNum],
                        startTime: d.start_time,
                        endTime: d.end_time
                    };
                });
                
                this.calendar = new FullCalendar.Calendar(calendarEl, {
                    initialView: 'timeGridWeek',
                    locale: 'fr',
                    headerToolbar: {
                        left: 'prev,next today',
                        center: 'title',
                        right: 'dayGridMonth,timeGridWeek,timeGridDay'
                    },
                    slotMinTime: '08:00:00',
                    slotMaxTime: '20:00:00',
                    allDaySlot: false,
                    businessHours: bHours,
                    selectConstraint: 'businessHours',
                    events: '{{ route("api.doctor.events") }}',
                    eventClick: function(info) {
                        const props = info.event.extendedProps;
                        Swal.fire({
                            title: info.event.title,
                            html: `
                                <div class="text-left mt-4 space-y-2 text-sm">
                                    <p><strong>Patient :</strong> ${props.patient_name}</p>
                                    <p><strong>Heure :</strong> ${info.event.start.toLocaleTimeString('fr-FR', {hour: '2-digit', minute:'2-digit'})}</p>
                                    <p><strong>Motif :</strong> ${props.motif || 'Aucun motif renseigné'}</p>
                                </div>
                            `,
                            confirmButtonText: 'Fermer',
                            confirmButtonColor: '#10b981'
                        });
                    }
                });
                
                this.calendar.render();
            }
        }));
    });
</script>
<style>
    .fc-theme-standard td, .fc-theme-standard th { border-color: #f1f5f9; }
    .fc-col-header-cell { background-color: #f8fafc; padding: 8px 0; font-size: 0.875rem; text-transform: uppercase; color: #64748b; }
    .fc-v-event { border-radius: 6px; box-shadow: 0 1px 2px 0 rgb(0 0 0 / 0.05); padding: 2px 4px; font-size: 0.75rem; }
    .fc-bg-event { opacity: 0.8 !important; }
    .fc-event-main { font-weight: 500; }
    .fc-button-primary { background-color: #10b981 !important; border-color: #10b981 !important; text-transform: capitalize; }
    .fc-button-primary:hover { background-color: #059669 !important; border-color: #059669 !important; }
    .fc-button-active { background-color: #047857 !important; border-color: #047857 !important; }
</style>
@endpush
@endsection
