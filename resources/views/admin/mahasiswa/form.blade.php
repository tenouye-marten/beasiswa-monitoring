<div class="space-y-6">

    {{-- Card 1: Read-only Info --}}
    <div class="bg-gray-50/50 rounded-2xl border border-gray-200 overflow-hidden">
        <div class="border-b border-gray-200 bg-gray-100/50 px-6 py-4">
            <h3 class="text-sm font-bold text-gray-700 uppercase tracking-wider">Informasi Data Pokok Mahasiswa</h3>
            <p class="text-xs text-gray-500 mt-1">Data di bawah ini tidak dapat diubah di halaman ini. Silakan gunakan fitur Import jika ingin menimpa data.</p>
        </div>
        
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Lengkap</p>
                    <p class="mt-1 font-bold text-gray-900">{{ $mahasiswa->nama }}</p>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">NIM</p>
                    <p class="mt-1 font-bold text-gray-900">{{ $mahasiswa->nim }}</p>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Perguruan Tinggi</p>
                    <p class="mt-1 font-bold text-gray-900">{{ $mahasiswa->perguruan_tinggi }}</p>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Program Studi</p>
                    <p class="mt-1 font-bold text-gray-900">{{ $mahasiswa->program_studi }}</p>
                </div>
                
                <div class="pt-4 border-t border-gray-200 md:col-span-2 lg:col-span-4 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis Beasiswa</p>
                        <p class="mt-1 font-bold text-gray-900">{{ $mahasiswa->jenis_beasiswa }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Tahun / Semester</p>
                        <p class="mt-1 font-bold text-gray-900">{{ $mahasiswa->tahun }} / {{ $mahasiswa->semester }}</p>
                    </div>
                    <div class="lg:col-span-2">
                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Nominal Beasiswa</p>
                        <p class="mt-1 font-bold text-emerald-600">Rp {{ number_format($mahasiswa->nominal_beasiswa,0,',','.') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Card 2: Form Edit --}}
    <div class="bg-white rounded-2xl border border-indigo-100 shadow-sm overflow-hidden">
        <div class="border-b border-indigo-50 bg-indigo-50/30 px-6 py-5">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-indigo-900">Form Pembaruan Data Kontak & Status</h3>
                    <p class="text-xs text-indigo-600/80">Perbarui email untuk login, nomor handphone, atau status keaktifan mahasiswa.</p>
                </div>
            </div>
        </div>
        
        <div class="p-6">
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <x-input-label for="email" value="Alamat Email *" />
                    <x-text-input id="email" name="email" type="email" class="mt-1 block w-full bg-gray-50 focus:bg-white" :value="old('email', $mahasiswa->email)" required />
                    <p class="text-xs text-gray-500 mt-1">Digunakan sebagai akses login ke sistem.</p>
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="no_hp" value="Nomor WhatsApp/HP (Opsional)" />
                    <x-text-input id="no_hp" name="no_hp" type="text" class="mt-1 block w-full bg-gray-50 focus:bg-white" :value="old('no_hp', $mahasiswa->no_hp)" placeholder="081234567890" />
                    <x-input-error :messages="$errors->get('no_hp')" class="mt-2" />
                </div>

                <div class="md:col-span-2">
                    <x-input-label for="status" value="Status Keaktifan Beasiswa *" />
                    <div class="mt-2 flex items-center gap-4">
                        <label class="relative flex items-center gap-2 p-3 border rounded-xl cursor-pointer hover:bg-gray-50 transition-colors {{ old('status', $mahasiswa->status) == 'Aktif' ? 'border-emerald-500 bg-emerald-50/30' : 'border-gray-200' }}">
                            <input type="radio" name="status" value="Aktif" class="w-4 h-4 text-emerald-600 focus:ring-emerald-500 border-gray-300" {{ old('status', $mahasiswa->status) == 'Aktif' ? 'checked' : '' }}>
                            <span class="text-sm font-medium text-gray-900">Aktif</span>
                        </label>
                        
                        <label class="relative flex items-center gap-2 p-3 border rounded-xl cursor-pointer hover:bg-gray-50 transition-colors {{ old('status', $mahasiswa->status) == 'Nonaktif' ? 'border-rose-500 bg-rose-50/30' : 'border-gray-200' }}">
                            <input type="radio" name="status" value="Nonaktif" class="w-4 h-4 text-rose-600 focus:ring-rose-500 border-gray-300" {{ old('status', $mahasiswa->status) == 'Nonaktif' ? 'checked' : '' }}>
                            <span class="text-sm font-medium text-gray-900">Nonaktif</span>
                        </label>
                    </div>
                    <x-input-error :messages="$errors->get('status')" class="mt-2" />
                </div>
            </div>
        </div>
    </div>
</div>