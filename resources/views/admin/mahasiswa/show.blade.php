<x-app-layout>

    <x-slot name="header">

        <div>

            <h2 class="text-2xl font-bold">

                Detail Mahasiswa

            </h2>

            <p class="mt-1 text-sm text-gray-500">

                Informasi lengkap mahasiswa penerima bantuan studi.

            </p>

        </div>

    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Card 1: Informasi Mahasiswa --}}
            <div class="bg-white rounded-2xl border shadow-sm overflow-hidden">
                <div class="border-b border-gray-100 bg-gray-50/50 px-6 py-5">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Informasi Pribadi & Akademik</h3>
                        </div>
                    </div>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <div class="bg-gray-50/50 p-4 rounded-xl border border-gray-100">
                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Lengkap</p>
                            <p class="mt-1 font-bold text-gray-900">{{ $mahasiswa->nama }}</p>
                        </div>
                        <div class="bg-gray-50/50 p-4 rounded-xl border border-gray-100">
                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">NIM</p>
                            <p class="mt-1 font-bold text-gray-900">{{ $mahasiswa->nim }}</p>
                        </div>
                        <div class="bg-gray-50/50 p-4 rounded-xl border border-gray-100">
                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Perguruan Tinggi</p>
                            <p class="mt-1 font-bold text-gray-900">{{ $mahasiswa->perguruan_tinggi }}</p>
                        </div>
                        <div class="bg-gray-50/50 p-4 rounded-xl border border-gray-100">
                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Program Studi</p>
                            <p class="mt-1 font-bold text-gray-900">{{ $mahasiswa->program_studi }}</p>
                        </div>
                        <div class="bg-gray-50/50 p-4 rounded-xl border border-gray-100">
                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Email</p>
                            <p class="mt-1 font-bold text-gray-900">{{ $mahasiswa->email ?: '-' }}</p>
                        </div>
                        <div class="bg-gray-50/50 p-4 rounded-xl border border-gray-100">
                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Nomor HP / WA</p>
                            <p class="mt-1 font-bold text-gray-900">{{ $mahasiswa->no_hp ?: '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Card 2: Informasi Beasiswa --}}
            <div class="bg-white rounded-2xl border shadow-sm overflow-hidden">
                <div class="border-b border-gray-100 bg-gray-50/50 px-6 py-5">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Informasi Pendanaan Beasiswa</h3>
                        </div>
                    </div>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        <div class="bg-gray-50/50 p-4 rounded-xl border border-gray-100">
                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis Beasiswa</p>
                            <p class="mt-1 font-bold text-gray-900">{{ $mahasiswa->jenis_beasiswa }}</p>
                        </div>
                        <div class="bg-gray-50/50 p-4 rounded-xl border border-gray-100">
                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Tahun & Semester</p>
                            <p class="mt-1 font-bold text-gray-900">{{ $mahasiswa->tahun }} - Sms. {{ $mahasiswa->semester }}</p>
                        </div>
                        <div class="bg-emerald-50/50 p-4 rounded-xl border border-emerald-100">
                            <p class="text-xs font-medium text-emerald-600 uppercase tracking-wider">Nominal Dana</p>
                            <p class="mt-1 font-bold text-emerald-700">Rp {{ number_format($mahasiswa->nominal_beasiswa,0,',','.') }}</p>
                        </div>
                        <div class="bg-gray-50/50 p-4 rounded-xl border border-gray-100">
                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Status Keaktifan</p>
                            <div class="mt-1">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $mahasiswa->status == 'Aktif' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                    {{ $mahasiswa->status }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Penilaian & Rekomendasi WSM --}}
            <x-mahasiswa.wsm-card :mahasiswa="$mahasiswa" />

            {{-- Berkas Dokumen Persyaratan --}}
            <x-mahasiswa.dokumen-card :mahasiswa="$mahasiswa" />

            {{-- Card 3: Form Rekomendasi Admin --}}
            @role('admin')
            <x-mahasiswa.rekomendasi-form :mahasiswa="$mahasiswa" />
            @endrole

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('admin.mahasiswa.index') }}" class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors shadow-sm">
                    Kembali
                </a>
                <a href="{{ route('admin.mahasiswa.edit', $mahasiswa) }}" class="px-5 py-2.5 text-sm font-semibold text-white bg-indigo-600 rounded-xl hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors inline-flex items-center gap-2 shadow-sm">
                    Edit Data Mahasiswa
                </a>
            </div>

        </div>

    </div>

</x-app-layout>