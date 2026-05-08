@extends('layouts.app')
@section('title', __('appointments.title'))

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">{{ __('appointments.title') }}</h1>
        <p class="text-sm text-gray-500">{{ __('appointments.subtitle') }}</p>
    </div>
    
    <div class="flex items-center gap-3">
        <!-- Barre de recherche asynchrone -->
        <div class="relative">
            <input type="text" id="searchInput" placeholder="{{ __('appointments.search_placeholder') }}" 
                   class="pl-10 pr-4 py-2 border border-gray-200 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500 w-full sm:w-64">
            <i class="fa-solid fa-search absolute left-3 top-3 text-gray-400"></i>
        </div>

        @if(auth()->user()->isPatient())
        <!-- Bouton Ouvrir Modale Création -->
        <button onclick="openModal('createModal')" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors flex items-center gap-2">
            <i class="fa-solid fa-plus"></i> {{ __('appointments.new') }}
        </button>
        @endif
    </div>
</div>

<!-- Zone de tableau (mise à jour par Axios) -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50 text-xs uppercase text-gray-500 border-b border-gray-100">
                <tr>
                    <th class="px-6 py-4">{{ __('appointments.patient') }}</th>
                    <th class="px-6 py-4">{{ __('appointments.medecin') }}</th>
                    <th class="px-6 py-4">{{ __('appointments.service') }}</th>
                    <th class="px-6 py-4">{{ __('appointments.date') }}</th>
                    <th class="px-6 py-4">{{ __('appointments.status_label') }}</th>
                    <th class="px-6 py-4 text-right">{{ __('appointments.actions') }}</th>
                </tr>
            </thead>
            <tbody id="appointmentsTableBody" class="divide-y divide-gray-50 text-sm">
                <!-- Rempli par Blade au 1er chargement, puis par Axios -->
                @forelse($appointments as $rdv)
                <tr class="hover:bg-gray-50 transition-colors" id="row-{{ $rdv->id }}">
                    <td class="px-6 py-4 font-medium text-gray-800">{{ $rdv->patient->name }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $rdv->medecin?->name ?? '—' }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $rdv->service->nom }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $rdv->date_rdv->format('d/m/Y H:i') }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-{{ $rdv->statutColor() }}-100 text-{{ $rdv->statutColor() }}-700">
                            {{ $rdv->statutLabel() }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        @if(auth()->user()->isPatient() && $rdv->statut === 'en_attente')
                        <button onclick="openDeleteModal({{ $rdv->id }})" class="text-red-500 hover:text-red-700 bg-red-50 hover:bg-red-100 p-2 rounded-lg transition-colors">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                        @endif
                    </td>
                </tr>
                @empty
                <tr id="emptyRow">
                    <td colspan="6" class="px-6 py-10 text-center text-gray-400">
                        {{ __('appointments.no_appointments') }}
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="px-6 py-4 border-t border-gray-100" id="paginationLinks">
        {{ $appointments->links() }}
    </div>
</div>

<!-- Modale de Création -->
<div id="createModal" class="fixed inset-0 z-50 hidden bg-gray-900/50 backdrop-blur-sm flex items-center justify-center">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6 transform transition-all">
        <div class="flex justify-between items-center mb-5">
            <h3 class="text-xl font-bold text-gray-800">{{ __('appointments.create_title') }}</h3>
            <button onclick="closeModal('createModal')" class="text-gray-400 hover:text-gray-600">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>
        
        <form action="{{ route('appointments.store') }}" method="POST">
            @csrf
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('appointments.service') }}</label>
                    <select name="service_id" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">{{ __('appointments.select_service') }}</option>
                        @foreach($services as $service)
                            <option value="{{ $service->id }}">{{ $service->nom }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('appointments.date') }}</label>
                    <input type="datetime-local" name="date_rdv" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('appointments.motif') }}</label>
                    <textarea name="motif" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500"></textarea>
                </div>
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <button type="button" onclick="closeModal('createModal')" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg">
                    {{ __('appointments.cancel') }}
                </button>
                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg">
                    {{ __('appointments.save') }}
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modale de Suppression -->
<div id="deleteModal" class="fixed inset-0 z-50 hidden bg-gray-900/50 backdrop-blur-sm flex items-center justify-center">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-sm p-6 text-center">
        <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4 text-red-600 text-2xl">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>
        <h3 class="text-xl font-bold text-gray-800 mb-2">{{ __('appointments.delete_confirm') }}</h3>
        <p class="text-gray-500 text-sm mb-6">{{ __('appointments.delete_warning') }}</p>
        
        <form id="deleteForm" method="POST">
            @csrf
            @method('DELETE')
            <div class="flex justify-center gap-3">
                <button type="button" onclick="closeModal('deleteModal')" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg">
                    {{ __('appointments.cancel') }}
                </button>
                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-red-600 hover:bg-red-700 rounded-lg">
                    {{ __('appointments.confirm_delete') }}
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
    // --- Gestion des Modales ---
    function openModal(id) {
        document.getElementById(id).classList.remove('hidden');
    }
    
    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
    }

    function openDeleteModal(id) {
        let form = document.getElementById('deleteForm');
        form.action = `/appointments/${id}`;
        openModal('deleteModal');
    }

    // --- Recherche Asynchrone avec Axios ---
    let searchTimeout = null;
    const searchInput = document.getElementById('searchInput');
    const tbody = document.getElementById('appointmentsTableBody');
    const pagination = document.getElementById('paginationLinks');

    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        let query = this.value;
        
        searchTimeout = setTimeout(() => {
            axios.get('{{ route("appointments.index") }}', {
                params: { search: query },
                headers: { 'Accept': 'application/json' }
            })
            .then(response => {
                let rdvList = response.data.appointments;
                tbody.innerHTML = '';
                
                if (rdvList.length === 0) {
                    tbody.innerHTML = `<tr><td colspan="6" class="px-6 py-10 text-center text-gray-400">{{ __('appointments.no_appointments') }}</td></tr>`;
                    pagination.style.display = 'none';
                    return;
                }

                rdvList.forEach(rdv => {
                    let tr = document.createElement('tr');
                    tr.className = 'hover:bg-gray-50 transition-colors';
                    tr.id = `row-${rdv.id}`;
                    
                    let deleteBtn = '';
                    @if(auth()->user()->isPatient())
                        if(rdv.statut === 'en_attente') {
                            deleteBtn = `<button onclick="openDeleteModal(${rdv.id})" class="text-red-500 hover:text-red-700 bg-red-50 hover:bg-red-100 p-2 rounded-lg transition-colors"><i class="fa-solid fa-trash"></i></button>`;
                        }
                    @endif

                    tr.innerHTML = `
                        <td class="px-6 py-4 font-medium text-gray-800">${rdv.patient}</td>
                        <td class="px-6 py-4 text-gray-600">${rdv.medecin}</td>
                        <td class="px-6 py-4 text-gray-600">${rdv.service}</td>
                        <td class="px-6 py-4 text-gray-600">${rdv.date_rdv}</td>
                        <td class="px-6 py-4"><span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-${rdv.statut_color}-100 text-${rdv.statut_color}-700">${rdv.statut_label}</span></td>
                        <td class="px-6 py-4 text-right">${deleteBtn}</td>
                    `;
                    tbody.appendChild(tr);
                });
                
                // Cacher la pagination si on cherche
                if(query.length > 0) {
                    pagination.style.display = 'none';
                } else {
                    pagination.style.display = 'block';
                    // Recharger la page pour ravoir la pagination complète si on vide la recherche
                    window.location.reload(); 
                }
            })
            .catch(error => console.error("Erreur de recherche", error));
        }, 300); // Debounce de 300ms
    });
</script>
@endpush
