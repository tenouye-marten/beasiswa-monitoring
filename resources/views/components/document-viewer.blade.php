<div 
    x-data="{ 
        isOpen: false, 
        url: '', 
        type: '', 
        title: '',
        
        openViewer(event) {
            this.url = event.detail.url;
            this.title = event.detail.title || 'Dokumen';
            
            // Determine type from URL extension
            const ext = this.url.split('.').pop().toLowerCase();
            if (['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(ext)) {
                this.type = 'image';
            } else if (ext === 'pdf') {
                this.type = 'pdf';
            } else {
                this.type = 'other';
            }
            
            this.isOpen = true;
            document.body.style.overflow = 'hidden';
        },
        
        closeViewer() {
            this.isOpen = false;
            this.url = '';
            document.body.style.overflow = 'auto';
        }
    }"
    @open-document-viewer.window="openViewer($event)"
    @keydown.escape.window="closeViewer()"
    x-show="isOpen"
    style="display: none;"
    class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/75 backdrop-blur-sm p-4 sm:p-6"
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
>
    <!-- Modal Panel -->
    <div 
        @click.away="closeViewer()"
        class="bg-white rounded-xl shadow-2xl flex flex-col w-full max-w-5xl max-h-full overflow-hidden"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
    >
        <!-- Header -->
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 bg-gray-50/50">
            <h3 class="text-lg font-bold text-gray-900" x-text="title"></h3>
            <div class="flex items-center gap-2">
                <a :href="url" target="_blank" class="p-2 text-gray-500 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition" title="Buka di tab baru">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                </a>
                <button @click="closeViewer()" type="button" class="p-2 text-gray-500 hover:text-red-600 hover:bg-red-50 rounded-lg transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
        </div>

        <!-- Body -->
        <div class="flex-1 bg-gray-100 relative overflow-auto p-4 flex items-center justify-center min-h-[50vh]">
            
            <!-- Image Viewer -->
            <template x-if="type === 'image'">
                <img :src="url" class="max-w-full max-h-[80vh] object-contain rounded shadow-sm border border-gray-200 bg-white" alt="Pratinjau Dokumen">
            </template>

            <!-- PDF Viewer -->
            <template x-if="type === 'pdf'">
                <iframe :src="url" class="w-full h-[80vh] border-0 rounded bg-white shadow-sm" title="Pratinjau PDF"></iframe>
            </template>

            <!-- Other Formats (Fallback) -->
            <template x-if="type === 'other'">
                <div class="text-center p-8 bg-white rounded-xl shadow-sm border border-gray-200 max-w-md w-full">
                    <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-indigo-100">
                        <svg class="h-6 w-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <h3 class="mt-4 text-lg font-bold text-gray-900">Format Tidak Didukung</h3>
                    <p class="mt-2 text-sm text-gray-500">Pratinjau tidak tersedia untuk format file ini. Silakan unduh file untuk melihat isinya.</p>
                    <div class="mt-6">
                        <a :href="url" target="_blank" class="inline-flex justify-center w-full px-4 py-2 text-sm font-medium text-white bg-indigo-600 border border-transparent rounded-lg shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Unduh Dokumen
                        </a>
                    </div>
                </div>
            </template>

        </div>
    </div>
</div>
