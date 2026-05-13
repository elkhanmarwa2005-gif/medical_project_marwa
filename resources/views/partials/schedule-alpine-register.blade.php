<script>
(function () {
    const scheduleManagerFactory = () => ({
        saving: false,
        calendar: null,
        days: [
            { id: 'monday', name: window.__('schedule.days.monday'), is_available: true, start_time: '09:00', end_time: '17:00' },
            { id: 'tuesday', name: window.__('schedule.days.tuesday'), is_available: true, start_time: '09:00', end_time: '17:00' },
            { id: 'wednesday', name: window.__('schedule.days.wednesday'), is_available: true, start_time: '09:00', end_time: '17:00' },
            { id: 'thursday', name: window.__('schedule.days.thursday'), is_available: true, start_time: '09:00', end_time: '17:00' },
            { id: 'friday', name: window.__('schedule.days.friday'), is_available: true, start_time: '09:00', end_time: '17:00' },
            { id: 'saturday', name: window.__('schedule.days.saturday'), is_available: false, start_time: '09:00', end_time: '13:00' },
            { id: 'sunday', name: window.__('schedule.days.sunday'), is_available: false, start_time: '09:00', end_time: '12:00' },
        ],

        async init() {
            await this.fetchAvailabilities();
            queueMicrotask(() => this.initCalendar());
        },

        async fetchAvailabilities() {
            try {
                const response = await axios.get('{{ route("api.doctor.availabilities.get") }}');
                const data = response.data;

                if (data && data.length > 0) {
                    data.forEach(serverDay => {
                        let localDay = this.days.find(d => d.id === serverDay.day_of_week);
                        if (localDay) {
                            localDay.is_available = serverDay.is_available === 1 || serverDay.is_available === true;
                            localDay.start_time = serverDay.start_time.substring(0, 5);
                            localDay.end_time = serverDay.end_time.substring(0, 5);
                        }
                    });
                }
            } catch (error) {
                console.error("Could not fetch availabilities", error);
            }
        },

        async submitForm(event) {
            if (event) event.preventDefault();
            if (!event || !event.target) return;
            const formData = new FormData(event.target);
            this.saving = true;

            try {
                await axios.post('{{ route("doctor.availabilities.store") }}', formData);

                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: window.__('schedule.save_success'),
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true
                });

                await this.fetchAvailabilities();
                this.updateCalendarBusinessHours();
                if (this.calendar) {
                    this.calendar.refetchEvents();
                }
            } catch (error) {
                Swal.fire(window.__('common.oops'), window.__('schedule.save_error'), 'error');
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
            if (!calendarEl || typeof FullCalendar === 'undefined') {
                return;
            }

            if (this.calendar) {
                try {
                    this.calendar.destroy();
                } catch (e) { /* noop */ }
                this.calendar = null;
            }

            const currentLocale = '{{ app()->getLocale() }}';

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
                locale: currentLocale,
                direction: currentLocale === 'ar' ? 'rtl' : 'ltr',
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
                eventClick: function (info) {
                    const props = info.event.extendedProps;
                    Swal.fire({
                        title: info.event.title,
                        html: `
                                <div class="text-left rtl:text-right mt-4 space-y-2 text-sm">
                                    <p><strong>${window.__('appointments.patient')} :</strong> ${props.patient_name}</p>
                                    <p><strong>${window.__('common.time')} :</strong> ${info.event.start.toLocaleTimeString(currentLocale, { hour: '2-digit', minute: '2-digit' })}</p>
                                    <p><strong>${window.__('common.reason')} :</strong> ${props.motif || window.__('appointments.motif_none')}</p>
                                </div>
                            `,
                        confirmButtonText: window.__('common.close'),
                        confirmButtonColor: '#10b981'
                    });
                }
            });

            this.calendar.render();
        }
    });

    function registerScheduleManager() {
        if (typeof Alpine === 'undefined' || typeof Alpine.data !== 'function') return;
        Alpine.data('scheduleManager', scheduleManagerFactory);
    }

    if (window.Alpine && typeof window.Alpine.data === 'function') {
        registerScheduleManager();
    } else {
        document.addEventListener('alpine:init', registerScheduleManager, { once: true });
    }
})();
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
