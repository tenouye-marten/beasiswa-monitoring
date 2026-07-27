@csrf
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
    <div class="border-b border-slate-100 bg-slate-50/50 px-6 py-4">
        <h3 class="font-bold text-slate-900 text-base flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full bg-indigo-600"></span>
            Form Rincian Penggunaan Dana
        </h3>
        <p class="text-xs text-slate-500 mt-0.5">Isi rincian transaksi pengeluaran dana beasiswa sesuai bukti transaksi aktual.</p>
    </div>
    
    <div class="p-6 space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Judul --}}
            <div class="md:col-span-2 space-y-1.5">
                <label for="judul" class="block text-xs font-semibold text-slate-700">Judul Penggunaan Dana <span class="text-rose-500">*</span></label>
                <input id="judul" name="judul" type="text"
                       class="w-full text-sm rounded-xl border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 bg-slate-50/50 focus:bg-white"
                       value="{{ old('judul', $penggunaanBeasiswa->judul ?? '') }}"
                       placeholder="Contoh: Pembayaran UKT Semester Genap 2025" required />
                <x-input-error :messages="$errors->get('judul')" class="mt-1" />
            </div>

            {{-- Kategori --}}
            <div class="space-y-1.5">
                <label for="kategori_penggunaan_id" class="block text-xs font-semibold text-slate-700">Kategori Penggunaan <span class="text-rose-500">*</span></label>
                <select id="kategori_penggunaan_id" name="kategori_penggunaan_id"
                        class="w-full text-sm rounded-xl border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 bg-slate-50/50" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($kategoriPenggunaans as $kategori)
                        <option value="{{ $kategori->id }}" @selected(old('kategori_penggunaan_id', $penggunaanBeasiswa->kategori_penggunaan_id ?? '') == $kategori->id)>
                            {{ $kategori->nama }}
                        </option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('kategori_penggunaan_id')" class="mt-1" />
            </div>

            {{-- Tanggal --}}
            <div class="space-y-1.5">
                <label for="tanggal" class="block text-xs font-semibold text-slate-700">Tanggal Transaksi <span class="text-rose-500">*</span></label>
                <input id="tanggal" type="date" name="tanggal"
                       class="w-full text-sm rounded-xl border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 bg-slate-50/50 focus:bg-white"
                       value="{{ old('tanggal', isset($penggunaanBeasiswa) ? optional($penggunaanBeasiswa->tanggal)->format('Y-m-d') : '') }}" required />
                <x-input-error :messages="$errors->get('tanggal')" class="mt-1" />
            </div>

            {{-- Nominal --}}
            <div class="md:col-span-2 bg-emerald-50/40 p-5 rounded-xl border border-emerald-200/80 space-y-2">
                <label for="nominal" class="block text-xs font-semibold text-emerald-900">Nominal Penggunaan Dana (Rp) <span class="text-rose-500">*</span></label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-emerald-700 font-bold text-sm">
                        Rp
                    </div>
                    <input id="nominal" type="number" name="nominal"
                           class="pl-11 w-full text-sm font-semibold rounded-xl border-emerald-300 focus:border-emerald-500 focus:ring-emerald-500 bg-white font-mono"
                           value="{{ old('nominal', $penggunaanBeasiswa->nominal ?? '') }}"
                           placeholder="Contoh: 3500000" required />
                </div>
                <p class="text-[11px] text-slate-500">Masukkan besaran dana tanpa menggunakan titik atau koma.</p>
                <x-input-error :messages="$errors->get('nominal')" class="mt-1" />
            </div>

            {{-- Deskripsi --}}
            <div class="md:col-span-2 space-y-1.5">
                <label for="deskripsi" class="block text-xs font-semibold text-slate-700">Keterangan / Deskripsi Lengkap <span class="text-rose-500">*</span></label>
                <textarea id="deskripsi" name="deskripsi" rows="4"
                          class="w-full text-sm rounded-xl border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 bg-slate-50/50 focus:bg-white"
                          placeholder="Tuliskan penjelasan detail peruntukan dana yang digunakan..." required>{{ old('deskripsi', $penggunaanBeasiswa->deskripsi ?? '') }}</textarea>
                <x-input-error :messages="$errors->get('deskripsi')" class="mt-1" />
            </div>
        </div>
    </div>
</div>

<div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden mt-6">
    <div class="border-b border-slate-100 bg-slate-50/50 px-6 py-4">
        <h3 class="font-bold text-slate-900 text-base flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
            Unggah Berkas & Bukti Pendukung
        </h3>
        <p class="text-xs text-slate-500 mt-0.5">Unggah foto/file kwitansi, nota, atau struk pembayaran (Maksimal 5 MB per file).</p>
    </div>
    
    <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
        {{-- Bukti Transaksi --}}
        <div class="p-5 rounded-xl border {{ isset($penggunaanBeasiswa) && $penggunaanBeasiswa->bukti_transaksi ? 'bg-emerald-50/30 border-emerald-200' : 'bg-slate-50/50 border-slate-200/80' }} space-y-3" x-data="{ fileName: '' }">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <label for="bukti_transaksi" class="font-bold text-xs text-slate-900 block">
                        Bukti Transaksi / Struk Pembayaran <span class="text-rose-500">*</span>
                    </label>
                    <p class="text-[11px] text-slate-500 mt-0.5">Kwitansi, nota, atau bukti transfer resmi.</p>
                </div>
                @isset($penggunaanBeasiswa)
                    @if($penggunaanBeasiswa->bukti_transaksi)
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-700 shrink-0 border border-emerald-200">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Sudah Ada
                        </span>
                    @endif
                @endisset
            </div>
            
            <div class="relative group">
                <input id="bukti_transaksi" type="file" name="bukti_transaksi" accept=".pdf,.jpg,.jpeg,.png"
                       @change="fileName = $event.target.files[0] ? $event.target.files[0].name : ''"
                       class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                
                <div class="bg-white border-2 border-dashed border-slate-300 rounded-xl p-4 flex flex-col items-center justify-center text-center group-hover:border-indigo-400 group-hover:bg-indigo-50/40 transition-colors">
                    <svg class="w-6 h-6 text-slate-400 mb-1.5 group-hover:text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                    </svg>
                    <p class="text-xs text-slate-700 font-medium" x-show="!fileName">
                        Klik untuk memilih file bukti transaksi
                    </p>
                    <p class="text-xs text-indigo-600 font-bold" x-show="fileName" x-text="fileName" style="display: none;"></p>
                    <p class="text-[11px] text-slate-400 mt-0.5" x-show="!fileName">PDF, JPG, PNG (Maks 5MB)</p>
                </div>
            </div>

            @isset($penggunaanBeasiswa)
                @if($penggunaanBeasiswa->bukti_transaksi)
                    <div class="pt-1 flex items-center justify-between">
                        <button type="button" @click.prevent="$dispatch('open-document-viewer', { url: '{{ asset('storage/'.$penggunaanBeasiswa->bukti_transaksi) }}', title: 'Bukti Transaksi' })" 
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 hover:bg-emerald-100 rounded-lg transition-colors shadow-sm">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            Lihat Berkas Saat Ini
                        </button>
                        <span class="text-[11px] text-slate-400">File tersimpan</span>
                    </div>
                @endif
            @endisset
            <x-input-error :messages="$errors->get('bukti_transaksi')" class="mt-1" />
        </div>

        {{-- Dokumentasi --}}
        <div class="p-5 rounded-xl border {{ isset($penggunaanBeasiswa) && $penggunaanBeasiswa->dokumentasi ? 'bg-emerald-50/30 border-emerald-200' : 'bg-slate-50/50 border-slate-200/80' }} space-y-3" x-data="{ fileName: '' }">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <label for="dokumentasi" class="font-bold text-xs text-slate-900 block">
                        Foto Dokumentasi Kegiatan <span class="text-slate-400 font-normal">(Opsional)</span>
                    </label>
                    <p class="text-[11px] text-slate-500 mt-0.5">Foto barang yang dibeli atau foto fisik kegiatan.</p>
                </div>
                @isset($penggunaanBeasiswa)
                    @if($penggunaanBeasiswa->dokumentasi)
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-700 shrink-0 border border-emerald-200">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Sudah Ada
                        </span>
                    @endif
                @endisset
            </div>
            
            <div class="relative group">
                <input id="dokumentasi" type="file" name="dokumentasi" accept=".pdf,.jpg,.jpeg,.png"
                       @change="fileName = $event.target.files[0] ? $event.target.files[0].name : ''"
                       class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                
                <div class="bg-white border-2 border-dashed border-slate-300 rounded-xl p-4 flex flex-col items-center justify-center text-center group-hover:border-indigo-400 group-hover:bg-indigo-50/40 transition-colors">
                    <svg class="w-6 h-6 text-slate-400 mb-1.5 group-hover:text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                    </svg>
                    <p class="text-xs text-slate-700 font-medium" x-show="!fileName">
                        Klik untuk memilih file foto dokumentasi
                    </p>
                    <p class="text-xs text-indigo-600 font-bold" x-show="fileName" x-text="fileName" style="display: none;"></p>
                    <p class="text-[11px] text-slate-400 mt-0.5" x-show="!fileName">PDF, JPG, PNG (Maks 5MB)</p>
                </div>
            </div>

            @isset($penggunaanBeasiswa)
                @if($penggunaanBeasiswa->dokumentasi)
                    <div class="pt-1 flex items-center justify-between">
                        <button type="button" @click.prevent="$dispatch('open-document-viewer', { url: '{{ asset('storage/'.$penggunaanBeasiswa->dokumentasi) }}', title: 'Dokumentasi' })" 
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 hover:bg-emerald-100 rounded-lg transition-colors shadow-sm">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            Lihat Berkas Saat Ini
                        </button>
                        <span class="text-[11px] text-slate-400">File tersimpan</span>
                    </div>
                @endif
            @endisset
            <x-input-error :messages="$errors->get('dokumentasi')" class="mt-1" />
        </div>
    </div>
</div>

<div class="flex items-center justify-end gap-3 mt-8">
    <a href="{{ route('mahasiswa.penggunaan-beasiswa.index') }}" 
       class="inline-flex items-center gap-1.5 px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium rounded-xl transition-colors">
        Batal
    </a>
    <button type="submit" 
            class="inline-flex items-center gap-2 px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl shadow-sm transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
        </svg>
        Simpan Laporan Penggunaan
    </button>
</div>