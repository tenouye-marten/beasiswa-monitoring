<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-slate-900 tracking-tight flex items-center gap-2">
                    <svg class="w-7 h-7 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Biodata & Dokumen Persyaratan
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Lengkapi data akademik, persentase kehadiran, dan unggah 7 dokumen wajib untuk penilaian kelayakan beasiswa (Weighted Sum Method).
                </p>
            </div>

            <div class="shrink-0">
                <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-bold border {{ $mahasiswa->jumlah_dokumen_terunggah === 7 ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-700 border-amber-200' }}">
                    Status Berkas: {{ $mahasiswa->jumlah_dokumen_terunggah }} / 7 Terunggah
                </span>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-800 text-sm font-medium flex items-center gap-3">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 text-rose-800 text-sm">
                    <p class="font-bold">Terdapat kesalahan dalam pengisian form:</p>
                    <ul class="list-disc list-inside mt-2 space-y-1 text-xs">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('mahasiswa.biodata.update') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf

                {{-- Card 1: Informasi Akademik & Kehadiran --}}
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                    <div class="border-b border-slate-100 bg-slate-50/50 px-6 py-4">
                        <h3 class="font-bold text-slate-900 text-base flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-indigo-600"></span>
                            Data Akademik & Kehadiran Semester Ini
                        </h3>
                        <p class="text-xs text-slate-500 mt-0.5">Input nilai IPK kumulatif dan persentase kehadiran kegiatan perkuliahan Anda.</p>
                    </div>
                    <div class="p-6">
                        <div class="grid md:grid-cols-2 gap-6">
                            <div class="bg-slate-50/50 p-5 rounded-xl border border-slate-200/80 space-y-2">
                                <label for="ipk" class="block text-xs font-semibold text-slate-700">IPK Terbaru (Indeks Prestasi Kumulatif) <span class="text-rose-500">*</span></label>
                                <input id="ipk" name="ipk" type="number" step="0.01" min="0" max="4.00"
                                       class="w-full text-sm rounded-xl border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 bg-white"
                                       value="{{ old('ipk', $mahasiswa->ipk) }}" placeholder="Contoh: 3.50" required />
                                <p class="text-[11px] text-slate-500 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Skala nilai 0.00 s/d 4.00
                                </p>
                                <x-input-error :messages="$errors->get('ipk')" class="mt-1" />
                            </div>

                            <div class="bg-slate-50/50 p-5 rounded-xl border border-slate-200/80 space-y-2">
                                <label for="persentase_kehadiran" class="block text-xs font-semibold text-slate-700">Persentase Kehadiran Kuliah (%) <span class="text-rose-500">*</span></label>
                                <input id="persentase_kehadiran" name="persentase_kehadiran" type="number" step="0.1" min="0" max="100"
                                       class="w-full text-sm rounded-xl border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 bg-white"
                                       value="{{ old('persentase_kehadiran', $mahasiswa->persentase_kehadiran) }}" placeholder="Contoh: 95.5" required />
                                <p class="text-[11px] text-slate-500 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Persentase kehadiran (0 - 100%)
                                </p>
                                <x-input-error :messages="$errors->get('persentase_kehadiran')" class="mt-1" />
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Card 2: Unggah 7 Dokumen Wajib --}}
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                    <div class="border-b border-slate-100 bg-slate-50/50 px-6 py-4 flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div>
                            <h3 class="font-bold text-slate-900 text-base flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
                                Unggah 7 Dokumen Persyaratan Wajib
                            </h3>
                            <p class="text-xs text-slate-500 mt-0.5">Format file: PDF, JPG, JPEG, PNG (Maksimal 5 MB per berkas).</p>
                        </div>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold border {{ $mahasiswa->jumlah_dokumen_terunggah === 7 ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-700 border-amber-200' }}">
                            Terunggah: {{ $mahasiswa->jumlah_dokumen_terunggah }} / 7 Dokumen
                        </span>
                    </div>

                    @php
                        $dokumenList = [
                            'file_krs' => ['label' => 'KRS (Kartu Rencana Studi)', 'desc' => 'KRS semester berjalan yang disahkan.'],
                            'file_surat_aktif' => ['label' => 'Surat Keterangan Aktif Kuliah', 'desc' => 'Surat resmi dari fakultas / perguruan tinggi.'],
                            'file_ktp' => ['label' => 'KTP (Kartu Tanda Penduduk)', 'desc' => 'KTP / Surat Keterangan Domisili.'],
                            'file_ktm' => ['label' => 'KTM (Kartu Tanda Mahasiswa)', 'desc' => 'KTM aktif.'],
                            'file_khs' => ['label' => 'KHS (Kartu Hasil Studi)', 'desc' => 'KHS / Transkrip nilai semester terakhir.'],
                            'file_bukti_pembayaran' => ['label' => 'Bukti Pembayaran UKT/SPP', 'desc' => 'Slip / Kwitansi bukti pembayaran kuliah.'],
                            'file_surat_pernyataan' => ['label' => 'Surat Pernyataan Mahasiswa', 'desc' => 'Surat pernyataan keabsahan dokumen penerima beasiswa.'],
                        ];
                    @endphp

                    <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($dokumenList as $field => $info)
                            <div class="p-5 rounded-xl border {{ $mahasiswa->$field ? 'bg-emerald-50/30 border-emerald-200' : 'bg-slate-50/50 border-slate-200/80' }} space-y-3" x-data="{ fileName: '' }">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <label for="{{ $field }}" class="font-bold text-xs text-slate-900 block">
                                            {{ $info['label'] }} <span class="text-rose-500">*</span>
                                        </label>
                                        <p class="text-[11px] text-slate-500 mt-0.5">{{ $info['desc'] }}</p>
                                    </div>
                                    @if($mahasiswa->$field)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-700 shrink-0 border border-emerald-200">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                            </svg>
                                            Sudah Diunggah
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 shrink-0 border border-rose-200">
                                            Belum Ada
                                        </span>
                                    @endif
                                </div>

                                <div class="relative group">
                                    <input type="file" id="{{ $field }}" name="{{ $field }}" accept=".pdf,.jpg,.jpeg,.png"
                                           @change="fileName = $event.target.files[0] ? $event.target.files[0].name : ''"
                                           class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" />
                                    
                                    <div class="bg-white border-2 border-dashed border-slate-300 rounded-xl p-4 flex flex-col items-center justify-center text-center group-hover:border-indigo-400 group-hover:bg-indigo-50/40 transition-colors">
                                        <svg class="w-6 h-6 text-slate-400 mb-1.5 group-hover:text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                        </svg>
                                        <p class="text-xs text-slate-700 font-medium" x-show="!fileName">
                                            Klik untuk memilih file baru
                                        </p>
                                        <p class="text-xs text-indigo-600 font-bold" x-show="fileName" x-text="fileName" style="display: none;"></p>
                                        <p class="text-[11px] text-slate-400 mt-0.5" x-show="!fileName">PDF, JPG, PNG (Maks 5MB)</p>
                                    </div>
                                </div>

                                @if($mahasiswa->$field)
                                    <div class="pt-1 flex items-center justify-between">
                                        <button @click.prevent="$dispatch('open-document-viewer', { url: '{{ asset('storage/' . $mahasiswa->$field) }}', title: '{{ $info['label'] }}' })" 
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 hover:bg-emerald-100 rounded-lg transition-colors shadow-sm">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                            Lihat Dokumen
                                        </button>
                                        <span class="text-[11px] text-slate-400">Berkas tersimpan</span>
                                    </div>
                                @endif

                                <x-input-error :messages="$errors->get($field)" class="mt-1" />
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="flex items-center justify-end gap-3 pt-2">
                    <a href="{{ route('mahasiswa.dashboard') }}" 
                       class="inline-flex items-center gap-1.5 px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium rounded-xl transition-colors">
                        Batal
                    </a>
                    <button type="submit" 
                            class="inline-flex items-center gap-2 px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl shadow-sm transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Simpan Biodata & Dokumen
                    </button>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>
