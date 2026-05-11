@extends('layouts.app')

@section('title', __('documents.title') . ' - MediCare')

@section('content')
<div x-data="documentsManager()" x-init="init()" class="max-w-6xl mx-auto">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-10">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">{{ __('documents.title') }}</h1>
            <p class="text-gray-500 mt-1">{{ __('documents.subtitle') }}</p>
        </div>
        <button @click="showUploadModal = true" class="inline-flex items-center justify-center px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow-lg shadow-emerald-200 transition-all transform hover:-translate-y-1 gap-2">
            <i class="fa-solid fa-plus"></i>
            {{ __('documents.add') }}
        </button>
    </div>

    <!-- Documents Grid -->
    <div class="relative min-h-[400px]">
        <!-- Loading State -->
        <div x-show="loading" class="absolute inset-0 flex items-center justify-center bg-slate-50/50 z-10">
            <div class="flex flex-col items-center">
                <div class="w-12 h-12 border-4 border-emerald-200 border-t-emerald-600 rounded-full animate-spin mb-4"></div>
                <p class="text-gray-500 font-medium">{{ __('documents.loading') }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <template x-for="doc in documents" :key="doc.id">
                <div 
                    class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 hover:shadow-xl hover:border-emerald-100 transition-all flex flex-col relative group"
                    :class="doc.isDeleting ? 'opacity-50 scale-95 pointer-events-none' : ''"
                >
                    <!-- Delete Button (Autonomous, Top-Right) -->
                    <button 
                        @click="confirmDelete(doc)"
                        class="absolute top-2 right-2 rtl:right-auto rtl:left-2 w-8 h-8 rounded-full bg-red-50 text-red-500 hover:bg-red-500 hover:text-white flex items-center justify-center transition-all z-10 shadow-sm opacity-0 group-hover:opacity-100"
                        title="{{ __('documents.delete.title') }}"
                    >
                        <i class="fa-solid fa-trash-alt text-xs"></i>
                    </button>

                    <!-- Card Header -->
                    <div class="flex justify-between items-start mb-6 pr-8">
                        <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600 text-xl">
                            <i :class="getIcon(doc.type)"></i>
                        </div>
                        <span 
                            class="px-3 py-1 rounded-full bg-gray-100 text-gray-500 text-[10px] font-bold uppercase tracking-widest border border-gray-200"
                            x-text="getTypeLabel(doc.type)"
                        ></span>
                    </div>
                    
                    <!-- Content -->
                    <h3 class="font-bold text-gray-800 mb-1 line-clamp-1 pr-10" x-text="doc.title" :title="doc.title"></h3>
                    <p class="text-[11px] text-gray-400 mb-4 flex items-center gap-1">
                        <i class="fa-regular fa-calendar"></i> {{ __('documents.added_on') }} <span x-text="doc.date_formatted"></span>
                    </p>
                    
                    <p class="text-sm text-gray-500 mb-6 flex-1 line-clamp-2 leading-relaxed" x-text="doc.notes || '{{ __('documents.no_notes') }}'"></p>
                    
                    <!-- Footer -->
                    <div class="mt-auto pt-4">
                        <a :href="doc.url" class="w-full py-2.5 bg-gray-50 hover:bg-emerald-600 text-gray-600 hover:text-white font-bold text-xs rounded-xl flex items-center justify-center gap-2 transition-all border border-gray-100 hover:border-emerald-600 shadow-sm hover:shadow-emerald-200">
                            <i class="fa-solid fa-download"></i> {{ __('documents.download') }}
                        </a>
                    </div>
                </div>
            </template>
        </div>

        <!-- Empty State -->
        <div x-show="!loading && documents.length === 0" class="flex flex-col items-center justify-center py-20 bg-white rounded-3xl border-2 border-dashed border-gray-200">
            <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center text-gray-300 text-3xl mb-6">
                <i class="fa-solid fa-folder-open"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">{{ __('documents.empty_title') }}</h3>
            <p class="text-gray-500 mb-8">{{ __('documents.empty_desc') }}</p>
            <button @click="showUploadModal = true" class="px-6 py-3 bg-white border-2 border-emerald-600 text-emerald-600 font-bold rounded-xl hover:bg-emerald-50 transition-colors">
                {{ __('documents.empty_btn') }}
            </button>
        </div>
    </div>

    <!-- Upload Modal -->
    <div x-show="showUploadModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div @click="showUploadModal = false" class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm"></div>
        
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md relative z-10 overflow-hidden transform transition-all" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">
            <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <h3 class="text-xl font-bold text-gray-900">{{ __('documents.upload.title') }}</h3>
                <button @click="showUploadModal = false" class="text-gray-400 hover:text-gray-600">
                    <i class="fa-solid fa-times text-xl"></i>
                </button>
            </div>

            <form @submit.prevent="submitUpload" class="p-6 space-y-5">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">{{ __('documents.upload.label_title') }}</label>
                    <input type="text" x-model="newDoc.title" required class="w-full px-4 py-3 rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500" placeholder="Ex: Ordonnance Dr. Martin">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">{{ __('documents.upload.label_type') }}</label>
                    <select x-model="newDoc.type" required class="w-full px-4 py-3 rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500">
                        <option value="ordonnance">{{ __('documents.type.ordonnance') }}</option>
                        <option value="analyse">{{ __('documents.type.analyse') }}</option>
                        <option value="radiographie">{{ __('documents.type.radiographie') }}</option>
                        <option value="certificat">{{ __('documents.type.certificat') }}</option>
                        <option value="autre">{{ __('documents.type.autre') }}</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">{{ __('documents.upload.label_file') }}</label>
                    <input type="file" @change="handleFile" required class="w-full px-4 py-3 rounded-xl border border-gray-200 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">{{ __('documents.upload.label_notes') }}</label>
                    <textarea x-model="newDoc.notes" rows="3" class="w-full px-4 py-3 rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500" placeholder="{{ __('documents.upload.placeholder_notes') }}"></textarea>
                </div>

                <div class="pt-4 flex gap-3">
                    <button type="button" @click="showUploadModal = false" class="flex-1 px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-600 font-bold rounded-xl transition-colors">
                        {{ __('documents.cancel') }}
                    </button>
                    <button type="submit" :disabled="uploading" class="flex-1 px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow-lg shadow-emerald-100 transition-all flex items-center justify-center gap-2">
                        <i x-show="uploading" class="fa-solid fa-spinner animate-spin"></i>
                        <span x-text="uploading ? '{{ __('documents.upload.sending') }}' : '{{ __('documents.upload.btn_submit') }}'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div x-cloak x-show="showDeleteModal" class="fixed inset-0 z-50 bg-gray-900/50 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.away="showDeleteModal = false" class="bg-white rounded-2xl shadow-xl w-full max-w-sm p-6 text-center transform transition-all"
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
            
            <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4 text-red-600 text-2xl">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            
            <h3 class="text-xl font-bold text-gray-800 mb-2">{{ __('documents.delete.title') }}</h3>
            <p class="text-gray-500 text-sm mb-8">{{ __('documents.delete.warning') }}</p>
            
            <div class="flex flex-col gap-3">
                <button @click="confirmDelete" :disabled="deleting" class="w-full py-3 bg-red-600 hover:bg-red-700 text-white font-bold rounded-xl transition-colors flex items-center justify-center gap-2 disabled:opacity-50">
                    <i x-show="deleting" class="fa-solid fa-spinner fa-spin"></i>
                    {{ __('documents.delete.btn_confirm') }}
                </button>
                <button @click="showDeleteModal = false" class="w-full py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold rounded-xl transition-colors">
                    {{ __('documents.cancel') }}
                </button>
            </div>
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
            deleting: false,
            showUploadModal: false,
            showDeleteModal: false,
            selectedDocId: null,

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
                    this.documents = res.data.map(doc => ({ ...doc, deleting: false }));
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

            openDeleteModal(id) {
                this.selectedDocId = id;
                this.showDeleteModal = true;
            },

            async confirmDelete() {
                if (!this.selectedDocId) return;
                this.deleting = true;

                try {
                    const res = await axios.delete(`/api/documents/${this.selectedDocId}`);
                    
                    // Mark for animation
                    const doc = this.documents.find(d => d.id === this.selectedDocId);
                    if (doc) doc.deleting = true;

                    Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: res.data.message, showConfirmButton: false, timer: 3000 });
                    
                    setTimeout(() => {
                        this.documents = this.documents.filter(d => d.id !== this.selectedDocId);
                        this.showDeleteModal = false;
                        this.selectedDocId = null;
                    }, 300);

                } catch (error) {
                    Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: 'Erreur lors de la suppression', showConfirmButton: false, timer: 3000 });
                } finally {
                    this.deleting = false;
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
