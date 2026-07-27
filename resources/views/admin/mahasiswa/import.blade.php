<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">
                Import Data Mahasiswa
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Tambahkan banyak data mahasiswa sekaligus menggunakan format file Excel.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-6 rounded-xl border border-green-200 bg-green-50 p-4 flex items-start gap-3">
                    <div class="flex-shrink-0">
                        <svg class="w-5 h-5 text-green-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-green-800">Berhasil</h3>
                        <div class="mt-1 text-sm text-green-700">{!! nl2br(e(session('success'))) !!}</div>
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Petunjuk & Template -->
                <div class="lg:col-span-1 space-y-6">
                    <div class="bg-white rounded-2xl border shadow-sm p-6 relative overflow-hidden">
                        <div class="absolute top-0 right-0 p-4 opacity-10">
                            <svg class="w-24 h-24 text-indigo-600" fill="currentColor" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6zm-1 2l5 5h-5V4zM6 20V4h5v7h7v9H6z"></path></svg>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2 relative z-10">1. Unduh Template</h3>
                        <p class="text-sm text-gray-600 mb-4 relative z-10">
                            Gunakan format Excel resmi dari sistem agar proses import berjalan lancar tanpa error.
                        </p>
                        <a href="{{ route('admin.mahasiswa.template') }}" class="relative z-10 inline-flex items-center justify-center w-full px-4 py-2.5 text-sm font-semibold text-indigo-700 bg-indigo-50 border border-indigo-200 rounded-xl hover:bg-indigo-100 hover:border-indigo-300 transition-colors gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                            Download Template
                        </a>
                    </div>

                    <div class="bg-blue-50/50 rounded-2xl border border-blue-100 p-6">
                        <h3 class="text-sm font-bold text-blue-900 flex items-center gap-2 mb-3">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Ketentuan Pengisian
                        </h3>
                        <ul class="text-xs text-blue-800 space-y-2">
                            <li class="flex items-start gap-2">
                                <span class="mt-0.5 text-blue-500">•</span>
                                <span>Baris pertama wajib berupa nama kolom (header). Jangan dihapus.</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="mt-0.5 text-blue-500">•</span>
                                <span>NIM mahasiswa tidak boleh sama dengan data yang sudah ada di sistem.</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="mt-0.5 text-blue-500">•</span>
                                <span>Email wajib diisi dan memiliki format yang valid.</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="mt-0.5 text-blue-500">•</span>
                                <span>Password otomatis diset menjadi <strong>"password"</strong>.</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Form Upload -->
                <div class="lg:col-span-2">
                    <form method="POST" action="{{ route('admin.mahasiswa.storeImport') }}" enctype="multipart/form-data" class="bg-white rounded-2xl border shadow-sm p-6 sm:p-8">
                        @csrf
                        
                        <h3 class="text-lg font-bold text-gray-900 mb-6">2. Unggah Data</h3>
                        
                        <div x-data="{ fileName: null, filePreview: false }" class="w-full">
                            <!-- Dropzone -->
                            <div class="relative">
                                <input 
                                    id="file" 
                                    name="file" 
                                    type="file" 
                                    accept=".xlsx,.xls" 
                                    class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                                    @change="fileName = $event.target.files[0] ? $event.target.files[0].name : null; filePreview = true;"
                                >
                                
                                <div class="border-2 border-dashed rounded-xl p-10 text-center transition-colors duration-200 ease-in-out" 
                                     :class="filePreview ? 'border-indigo-400 bg-indigo-50' : 'border-gray-300 hover:border-indigo-400 bg-gray-50 hover:bg-indigo-50/50'">
                                    
                                    <template x-if="!fileName">
                                        <div class="flex flex-col items-center pointer-events-none">
                                            <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 mb-4">
                                                <svg class="w-8 h-8 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                                            </div>
                                            <p class="text-sm font-semibold text-gray-700">Klik untuk memilih atau seret file ke sini</p>
                                            <p class="text-xs text-gray-500 mt-1">Mendukung format .XLSX atau .XLS (Maks 10MB)</p>
                                        </div>
                                    </template>
                                    
                                    <template x-if="fileName">
                                        <div class="flex flex-col items-center pointer-events-none">
                                            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mb-4">
                                                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            </div>
                                            <p class="text-sm font-semibold text-indigo-700" x-text="fileName"></p>
                                            <p class="text-xs text-green-600 mt-1">File siap untuk diproses</p>
                                        </div>
                                    </template>
                                </div>
                            </div>
                            
                            <x-input-error :messages="$errors->get('file')" class="mt-2" />
                            
                            <div class="mt-8 flex items-center justify-end gap-3 pt-6 border-t border-gray-100">
                                <a href="{{ route('admin.mahasiswa.index') }}" class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                                    Batal
                                </a>
                                <button type="submit" class="px-5 py-2.5 text-sm font-semibold text-white bg-indigo-600 rounded-xl hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors inline-flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                                    Mulai Import Data
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>