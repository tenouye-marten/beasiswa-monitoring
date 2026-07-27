<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">
                Tambah Data Mahasiswa
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Tambahkan data penerima beasiswa secara manual melalui form di bawah ini.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <form method="POST" action="{{ route('admin.mahasiswa.store') }}" class="space-y-6">
                @csrf

                <!-- Card 1: Data Identitas & Akademik -->
                <div class="bg-white rounded-2xl border shadow-sm overflow-hidden">
                    <div class="border-b border-gray-100 bg-gray-50/50 px-6 py-5">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">Data Identitas & Akademik</h3>
                                <p class="text-xs text-gray-500">Informasi dasar tentang profil mahasiswa.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-6">
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="nama" value="Nama Lengkap *" />
                                <x-text-input id="nama" name="nama" type="text" class="mt-1 block w-full bg-gray-50 focus:bg-white" :value="old('nama')" placeholder="Contoh: Ahmad Dahlan" required autofocus />
                                <x-input-error :messages="$errors->get('nama')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="nim" value="NIM (Nomor Induk Mahasiswa) *" />
                                <x-text-input id="nim" name="nim" type="text" class="mt-1 block w-full bg-gray-50 focus:bg-white" :value="old('nim')" placeholder="Contoh: 2024001001" required />
                                <x-input-error :messages="$errors->get('nim')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="perguruan_tinggi" value="Asal Perguruan Tinggi *" />
                                <x-text-input id="perguruan_tinggi" name="perguruan_tinggi" type="text" class="mt-1 block w-full bg-gray-50 focus:bg-white" :value="old('perguruan_tinggi')" placeholder="Contoh: Universitas Cenderawasih" required />
                                <x-input-error :messages="$errors->get('perguruan_tinggi')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="program_studi" value="Program Studi *" />
                                <x-text-input id="program_studi" name="program_studi" type="text" class="mt-1 block w-full bg-gray-50 focus:bg-white" :value="old('program_studi')" placeholder="Contoh: Teknik Informatika" required />
                                <x-input-error :messages="$errors->get('program_studi')" class="mt-2" />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 2: Informasi Beasiswa -->
                <div class="bg-white rounded-2xl border shadow-sm overflow-hidden">
                    <div class="border-b border-gray-100 bg-gray-50/50 px-6 py-5">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">Informasi Pendanaan Beasiswa</h3>
                                <p class="text-xs text-gray-500">Detail periode dan besaran dana beasiswa.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-6">
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="jenis_beasiswa" value="Jenis Beasiswa *" />
                                <select id="jenis_beasiswa" name="jenis_beasiswa" class="mt-1 block w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white focus:border-indigo-500 focus:ring-indigo-500 shadow-sm" required>
                                    <option value="" disabled selected>-- Pilih Jenis --</option>
                                    <option value="OTSUS" @selected(old('jenis_beasiswa') == 'OTSUS')>OTSUS</option>
                                    <option value="ADIK" @selected(old('jenis_beasiswa') == 'ADIK')>ADIK</option>
                                    <option value="Prestasi" @selected(old('jenis_beasiswa') == 'Prestasi')>Prestasi</option>
                                    <option value="Afirmasi" @selected(old('jenis_beasiswa') == 'Afirmasi')>Afirmasi</option>
                                </select>
                                <x-input-error :messages="$errors->get('jenis_beasiswa')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="tahun" value="Tahun Angkatan Beasiswa *" />
                                <x-text-input id="tahun" name="tahun" type="number" class="mt-1 block w-full bg-gray-50 focus:bg-white" :value="old('tahun', date('Y'))" min="2000" max="2100" required />
                                <x-input-error :messages="$errors->get('tahun')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="semester" value="Semester Berjalan *" />
                                <select id="semester" name="semester" class="mt-1 block w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white focus:border-indigo-500 focus:ring-indigo-500 shadow-sm" required>
                                    <option value="" disabled selected>-- Pilih Semester --</option>
                                    @for($i = 1; $i <= 14; $i++)
                                        <option value="{{ $i }}" @selected(old('semester') == $i)>Semester {{ $i }}</option>
                                    @endfor
                                </select>
                                <x-input-error :messages="$errors->get('semester')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="nominal_beasiswa" value="Nominal Beasiswa (Rp) *" />
                                <div class="relative mt-1">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <span class="text-gray-500 sm:text-sm">Rp</span>
                                    </div>
                                    <input id="nominal_beasiswa" name="nominal_beasiswa" type="number" step="1000" class="block w-full pl-10 rounded-xl border-gray-300 bg-gray-50 focus:bg-white focus:border-indigo-500 focus:ring-indigo-500 shadow-sm" value="{{ old('nominal_beasiswa') }}" placeholder="10000000" required />
                                </div>
                                <x-input-error :messages="$errors->get('nominal_beasiswa')" class="mt-2" />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 3: Informasi Kontak & Status -->
                <div class="bg-white rounded-2xl border shadow-sm overflow-hidden">
                    <div class="border-b border-gray-100 bg-gray-50/50 px-6 py-5">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">Kontak & Status Akun</h3>
                                <p class="text-xs text-gray-500">Email untuk login dan status keaktifan mahasiswa.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-6">
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="email" value="Alamat Email *" />
                                <x-text-input id="email" name="email" type="email" class="mt-1 block w-full bg-gray-50 focus:bg-white" :value="old('email')" placeholder="mahasiswa@email.com" required />
                                <p class="text-xs text-gray-500 mt-1">Digunakan sebagai akses login ke sistem.</p>
                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="no_hp" value="Nomor WhatsApp/HP (Opsional)" />
                                <x-text-input id="no_hp" name="no_hp" type="text" class="mt-1 block w-full bg-gray-50 focus:bg-white" :value="old('no_hp')" placeholder="081234567890" />
                                <x-input-error :messages="$errors->get('no_hp')" class="mt-2" />
                            </div>

                            <div class="md:col-span-2">
                                <x-input-label for="status" value="Status Beasiswa *" />
                                <div class="mt-2 flex items-center gap-4">
                                    <label class="relative flex items-center gap-2 p-3 border rounded-xl cursor-pointer hover:bg-gray-50 transition-colors {{ old('status', 'Aktif') == 'Aktif' ? 'border-green-500 bg-green-50/30' : 'border-gray-200' }}">
                                        <input type="radio" name="status" value="Aktif" class="w-4 h-4 text-green-600 focus:ring-green-500 border-gray-300" {{ old('status', 'Aktif') == 'Aktif' ? 'checked' : '' }}>
                                        <span class="text-sm font-medium text-gray-900">Aktif</span>
                                    </label>
                                    
                                    <label class="relative flex items-center gap-2 p-3 border rounded-xl cursor-pointer hover:bg-gray-50 transition-colors {{ old('status') == 'Nonaktif' ? 'border-red-500 bg-red-50/30' : 'border-gray-200' }}">
                                        <input type="radio" name="status" value="Nonaktif" class="w-4 h-4 text-red-600 focus:ring-red-500 border-gray-300" {{ old('status') == 'Nonaktif' ? 'checked' : '' }}>
                                        <span class="text-sm font-medium text-gray-900">Nonaktif</span>
                                    </label>
                                </div>
                                <x-input-error :messages="$errors->get('status')" class="mt-2" />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="flex items-center justify-end gap-4 pt-4">
                    <a href="{{ route('admin.mahasiswa.index') }}" class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                        Batal
                    </a>
                    <button type="submit" class="px-5 py-2.5 text-sm font-semibold text-white bg-indigo-600 rounded-xl hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors inline-flex items-center gap-2 shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Simpan Data Mahasiswa
                    </button>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>
