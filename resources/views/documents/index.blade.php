@extends('layouts.app')
@section('title', 'Mes Documents Médicaux')

@section('content')
<div x-data="documentsManager()" x-init="init()" class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Mes Documents Médicaux</h1>
            <p class="text-sm text-gray-500">Retrouvez toutes vos ordonnances, résultats d'analyses et radiographies.</p>
        </div>
        
        <button @click="showUploadModal = true" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors flex items-center gap-2">
            <i class="fa-solid fa-cloud-arrow-up"></i> Ajouter un document
        </button>
    </div>

    <!-- Documents Grid -->
    <div class="relative min-h-[300px]">
        <div x-show="loading" class="absolute inset-0 bg-white/80 z-10 flex flex-col items-center justify-center backdrop-blur-sm rounded-2xl">
            <i class="fa-solid fa-circle-notch fa-spin text-3xl text-emerald-500 mb-2"></i>
            <span class="text-sm text-gray-500 font-medium">Chargement des documents...</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6" x-show="documents.length > 0">
            <template x-for="doc in documents" :key="doc.id">
                <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow group flex flex-col">
                    <div class="flex items-start justify-between mb-4">
                        <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600 text-xl group-hover:scale-110 transition-transform">
                            <i class="fa-solid" :class="getIcon(doc.type)"></i>
                        </div>
                        <span class="text-xs font-semibold text-gray-500 bg-gray-100 px-2 py-1 rounded-md capitalize" x-text="doc.type || 'Document'"></span>
                    </div>
                    
                    <h3 class="font-bold text-gray-800 mb-1 line-clamp-1" x-text="doc.title" :title="doc.title"></h3>
                    <p class="text-xs text-gray-400 mb-4 flex items-center gap-1">
                        <i class="fa-regular fa-calendar"></i> Ajouté le <span x-text="doc.date_formatted"></span>
                    </p>
                    
                    <p class="text-sm text-gray-600 mb-6 flex-1 line-clamp-2" x-text="doc.notes || 'Aucune note ajoutée.'"></p>
                    
                    <div class="mt-auto">
                        <a :href="doc.url" target="_blank" class="w-full py-2 bg-gray-50 hover:bg-emerald-50 text-gray-700 hover:text-emerald-700 font-medium text-sm rounded-lg flex items-center justify-center gap-2 transition-colors border border-gray-100 hover:border-emerald-200">
                            <i class="fa-solid fa-download"></i> Télécharger
                        </a>
                    </div>
                </div>
            </template>
        </div>

        <!-- Empty State -->
        <div x-show="documents.length === 0 && !loading" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">
            <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fa-solid fa-folder-open text-3xl text-gray-300"></i>
            </div>
            <h3 class="text-lg font-bold text-gray-800 mb-2">Aucun document</h3>
            <p class="text-gray-500 mb-6 max-w-sm mx-auto">Vous n'avez pas encore ajouté de documents médicaux à votre dossier.</p>
            <button @click="showUploadModal = true" class="text-emerald-600 hover:text-emerald-700 font-semibold text-sm">
                Ajouter mon premier document
            </button>
        </div>
    </div>

    <!-- Upload Modal -->
    <div x-cloak x-show="showUploadModal" class="fixed inset-0 z-50 bg-gray-900/50 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.away="showUploadModal = false" class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6">
            <div class="flex justify-between items-center mb-5">
                <h3 class="text-xl font-bold text-gray-800">Ajouter un document</h3>
                <button @click="showUploadModal = false" class="text-gray-400 hover:text-gray-600">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>
            
            <form @submit.prevent="submitUpload">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Titre du document *</label>
                        <input type="text" x-model="form.title" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-emerald-500 focus:border-emerald-500" placeholder="Ex: Ordonnance Dr. Dupont">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Type de document</label>
                        <select x-model="form.type" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-emerald-500 focus:border-emerald-500">
                            <option value="ordonnance">Ordonnance</option>
                            <option value="analyse">Résultats d'analyse</option>
                            <option value="radiographie">Radiographie / Scanner</option>
                            <option value="certificat">Certificat Médical</option>
                            <option value="autre">Autre</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Fichier (PDF, JPG, PNG) *</label>
                        <input type="file" x-ref="fileInput" accept=".pdf,.jpg,.jpeg,.png" required class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 border border-gray-200 rounded-lg p-1">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Notes (Optionnel)</label>
                        <textarea x-model="form.notes" rows="2" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-emerald-500 focus:border-emerald-500"></textarea>
                    </div>
                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" @click="showUploadModal = false" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg">
                        Annuler
                    </button>
                    <button type="submit" :disabled="uploading" class="px-4 py-2 text-sm font-medium text-white bg-emerald-600 hover:bg-emerald-700 rounded-lg flex items-center gap-2 disabled:opacity-50">
                        <i x-show="uploading" class="fa-solid fa-spinner fa-spin"></i>
                        Ajouter le document
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('documentsManager', () => ({
            documents: [],
            loading: true,
            uploading: false,
            showUploadModal: false,

            form: {
                title: '',
                type: 'ordonnance',
                notes: ''
            },

            init() {
                this.fetchDocuments();
            },

            async fetchDocuments() {
                this.loading = true;
                try {
                    const res = await axios.get('{{ route("api.documents.index") }}');
                    this.documents = res.data;
                } catch (error) {
                    Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: 'Erreur de chargement', showConfirmButton: false, timer: 3000 });
                } finally {
                    this.loading = false;
                }
            },

            async submitUpload() {
                const file = this.$refs.fileInput.files[0];
                if (!file) return;

                this.uploading = true;
                const formData = new FormData();
                formData.append('title', this.form.title);
                formData.append('type', this.form.type);
                formData.append('notes', this.form.notes);
                formData.append('file', file);

                try {
                    const res = await axios.post('{{ route("api.documents.store") }}', formData, {
                        headers: { 'Content-Type': 'multipart/form-data' }
                    });
                    
                    Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: res.data.message, showConfirmButton: false, timer: 3000 });
                    
                    this.showUploadModal = false;
                    this.form = { title: '', type: 'ordonnance', notes: '' };
                    this.$refs.fileInput.value = '';
                    
                    this.fetchDocuments();
                } catch (error) {
                    let msg = 'Erreur lors de l\'upload';
                    if (error.response?.data?.errors?.file) {
                        msg = error.response.data.errors.file[0];
                    }
                    Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: msg, showConfirmButton: false, timer: 3000 });
                } finally {
                    this.uploading = false;
                }
            },

            getIcon(type) {
                const icons = {
                    'ordonnance': 'fa-file-prescription',
                    'analyse': 'fa-microscope',
                    'radiographie': 'fa-x-ray',
                    'certificat': 'fa-file-medical',
                    'autre': 'fa-file-lines'
                };
                return icons[type] || 'fa-file';
            }
        }));
    });
</script>
<style>
    [x-cloak] { display: none !important; }
</style>
@endpush
@endsection
