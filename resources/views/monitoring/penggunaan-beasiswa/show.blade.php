<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-slate-900 tracking-tight flex items-center gap-2">
                    <svg class="w-7 h-7 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Detail Monitoring Laporan Penggunaan Dana
                </h2>
                <p class="mt-1 text-sm text-slate-500">Tinjau rincian penggunaan dana beasiswa dan evaluasi kesesuaian laporan.</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('monitoring.penggunaan-beasiswa.index', ['tahun' => request('tahun')]) }}" 
                   class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium rounded-xl transition-colors">
                    ← Kembali
                </a>
                @role('admin')
                <a href="{{ route('monitoring.penggunaan-beasiswa.edit', $penggunaanBeasiswa) }}" 
                   class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl shadow-sm transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Beri Evaluasi
                </a>
                @endrole
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                {{-- Card: Data Mahasiswa --}}
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                    <div class="border-b border-slate-100 bg-slate-50/50 px-6 py-4">
                        <h3 class="font-bold text-slate-900 text-base flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-indigo-600"></span>
                            Profil Mahasiswa Penerima
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="bg-slate-50/50 p-4 rounded-xl border border-slate-200/80">
                                <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Nama Lengkap</p>
                                <p class="mt-1 font-bold text-slate-900 text-sm">{{ $penggunaanBeasiswa->mahasiswa->nama }}</p>
                            </div>
                            <div class="bg-slate-50/50 p-4 rounded-xl border border-slate-200/80">
                                <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">NIM</p>
                                <p class="mt-1 font-bold text-slate-900 text-sm font-mono">{{ $penggunaanBeasiswa->mahasiswa->nim }}</p>
                            </div>
                            <div class="bg-slate-50/50 p-4 rounded-xl border border-slate-200/80">
                                <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Perguruan Tinggi</p>
                                <p class="mt-1 font-bold text-slate-900 text-sm">{{ $penggunaanBeasiswa->mahasiswa->perguruan_tinggi }}</p>
                            </div>
                            <div class="bg-slate-50/50 p-4 rounded-xl border border-slate-200/80">
                                <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Program Studi</p>
                                <p class="mt-1 font-bold text-slate-900 text-sm">{{ $penggunaanBeasiswa->mahasiswa->program_studi }}</p>
                            </div>
                            <div class="bg-slate-50/50 p-4 rounded-xl border border-slate-200/80">
                                <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Jenis Beasiswa</p>
                                <p class="mt-1 font-bold text-indigo-700 text-sm">{{ $penggunaanBeasiswa->mahasiswa->jenis_beasiswa }}</p>
                            </div>
                            <div class="bg-slate-50/50 p-4 rounded-xl border border-slate-200/80">
                                <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Tahun Angkatan</p>
                                <p class="mt-1 font-bold text-slate-900 text-sm">{{ $penggunaanBeasiswa->mahasiswa->tahun }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Penilaian & Rekomendasi WSM --}}
                <x-mahasiswa.wsm-card :mahasiswa="$penggunaanBeasiswa->mahasiswa" class="lg:col-span-2" />

                {{-- Berkas Dokumen Persyaratan --}}
                <x-mahasiswa.dokumen-card :mahasiswa="$penggunaanBeasiswa->mahasiswa" class="lg:col-span-2" />

                {{-- Card: Penggunaan Dana --}}
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                    <div class="border-b border-slate-100 bg-slate-50/50 px-6 py-4">
                        <h3 class="font-bold text-slate-900 text-base flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
                            Rincian Penggunaan Dana
                        </h3>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="bg-slate-50/50 p-4 rounded-xl border border-slate-200/80">
                            <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1">Judul Laporan</p>
                            <h4 class="font-bold text-base text-slate-900">{{ $penggunaanBeasiswa->judul }}</h4>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div class="bg-slate-50/50 p-4 rounded-xl border border-slate-200/80">
                                <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Kategori Penggunaan</p>
                                <p class="mt-1 font-bold text-slate-900 text-sm">{{ $penggunaanBeasiswa->kategori?->nama ?? '-' }}</p>
                            </div>
                            <div class="bg-slate-50/50 p-4 rounded-xl border border-slate-200/80">
                                <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Tanggal Transaksi</p>
                                <p class="mt-1 font-bold text-slate-900 text-sm">{{ $penggunaanBeasiswa->tanggal->format('d F Y') }}</p>
                            </div>
                            <div class="bg-emerald-50/50 p-4 rounded-xl border border-emerald-200/80">
                                <p class="text-[11px] font-semibold text-emerald-800 uppercase tracking-wider">Nominal Realisasi</p>
                                <p class="mt-1 font-bold text-emerald-700 text-base font-mono">Rp {{ number_format($penggunaanBeasiswa->nominal, 0, ',', '.') }}</p>
                            </div>
                        </div>

                        <div>
                            <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Deskripsi Lengkap</p>
                            <div class="p-4 bg-slate-50/80 rounded-xl border border-slate-200/80 text-slate-800 text-xs leading-relaxed min-h-[70px]">
                                {{ $penggunaanBeasiswa->deskripsi }}
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Card: Lampiran --}}
                <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                    <div class="border-b border-slate-100 bg-slate-50/50 px-6 py-4">
                        <h3 class="font-bold text-slate-900 text-base flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-amber-600"></span>
                            Lampiran Bukti Transaksi & Dokumentasi
                        </h3>
                    </div>
                    <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-6" x-data>
                        <div class="flex flex-col p-5 rounded-xl border border-slate-200/80 bg-slate-50/50">
                            <p class="text-xs font-bold text-slate-800 mb-3">Bukti Transaksi (Kwitansi/Nota/Struk)</p>
                            <button @click.prevent="$dispatch('open-document-viewer', { url: '{{ asset('storage/'.$penggunaanBeasiswa->bukti_transaksi) }}', title: 'Bukti Transaksi' })" 
                                    class="mt-auto flex items-center justify-center gap-2 w-full py-2.5 px-4 bg-white border border-slate-200 text-xs font-semibold text-slate-800 rounded-xl hover:bg-slate-50 transition-colors shadow-sm">
                                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                Lihat Bukti Transaksi
                            </button>
                            Rincian Pengeluaran
                        </h3>
                    </div>
                    <div class="p-6 space-y-3.5 text-sm">
                        <div class="flex justify-between py-1.5 border-b border-slate-100">
                            <span class="text-slate-500">Judul Pengeluaran:</span>
                            <span class="font-bold text-slate-900">{{ $penggunaanBeasiswa->judul }}</span>
                        </div>
                        <div class="flex justify-between py-1.5 border-b border-slate-100">
                            <span class="text-slate-500">Kategori:</span>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                {{ $penggunaanBeasiswa->kategori?->nama ?? '-' }}
                            </span>
                        </div>
                        <div class="flex justify-between py-1.5 border-b border-slate-100">
                            <span class="text-slate-500">Tanggal Pengeluaran:</span>
                            <span class="font-semibold text-slate-800">{{ $penggunaanBeasiswa->tanggal->format('d M Y') }}</span>
                        </div>
                        <div class="flex justify-between py-1.5 border-b border-slate-100">
                            <span class="text-slate-500">Nominal Dikeluarkan:</span>
                            <span class="font-bold text-emerald-600 font-mono text-base">Rp {{ number_format($penggunaanBeasiswa->nominal, 0, ',', '.') }}</span>
                        </div>
                        <div class="py-1.5">
                            <span class="text-slate-500 block mb-1">Keterangan / Keperluan:</span>
                            <p class="text-slate-700 bg-slate-50 p-3 rounded-xl border border-slate-100 text-xs leading-relaxed">
                                {{ $penggunaanBeasiswa->keterangan ?: 'Tidak ada keterangan tambahan.' }}
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Bukti Nota Transaksi --}}
                <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                    <div class="border-b border-slate-100 bg-slate-50/50 px-6 py-4">
                        <h3 class="font-bold text-slate-900 text-base flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                            Dokumen Bukti Nota Transaksi
                        </h3>
                    </div>
                    <div class="p-6">
                        @if($penggunaanBeasiswa->file_bukti)
                            <div class="flex items-center justify-between p-4 bg-slate-50 rounded-xl border border-slate-200/80">
                                <div class="flex items-center gap-3">
                                    <div class="p-2.5 bg-indigo-50 text-indigo-600 rounded-lg">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-slate-900 text-sm">Bukti Transaksi Resmi</p>
                                        <p class="text-xs text-slate-500 mt-0.5">Lampiran bukti kuitansi/nota transaksi pengeluaran</p>
                                    </div>
                                </div>
                                <a href="{{ asset('storage/' . $penggunaanBeasiswa->file_bukti) }}" target="_blank"
                                   class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-semibold shadow-sm transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    Lihat Berkas
                                </a>
                            </div>
                        @else
                            <div class="py-6 text-center text-slate-400 text-sm">
                                Tidak Ada File Dokumentasi
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Status Monitoring --}}
                <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                    <div class="border-b border-slate-100 bg-slate-50/50 px-6 py-4">
                        <h3 class="font-bold text-slate-900 text-base flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                            Hasil Monitoring
                        </h3>
                    </div>
                    <div class="p-6 grid md:grid-cols-3 gap-6">
                        <div class="bg-slate-50/50 p-5 rounded-xl border border-slate-200/80 flex flex-col items-center justify-center text-center">
                            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Skor Kesesuaian</p>
                            @if($penggunaanBeasiswa->skor_kesesuaian)
                                <div class="flex items-baseline gap-1">
                                    <span class="text-4xl font-black text-indigo-600">{{ $penggunaanBeasiswa->skor_kesesuaian }}</span>
                                    <span class="text-xl font-bold text-slate-400">/ 5</span>
                                </div>
                            @else
                                <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-500 text-xs font-medium">Belum Dinilai</span>
                            @endif
                        </div>
                        <div class="md:col-span-2 space-y-4">
                            <div>
                                <p class="text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1">Catatan Monitoring</p>
                                <div class="p-4 bg-emerald-50/40 text-slate-800 text-xs rounded-xl border border-emerald-200 min-h-[70px]">
                                    {{ $penggunaanBeasiswa->catatan_monitoring ?? 'Belum ada catatan monitoring.' }}
                                </div>
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1">Peringatan (Jika Ada)</p>
                                <div class="p-4 bg-rose-50/40 text-slate-800 text-xs rounded-xl border border-rose-200 min-h-[50px]">
                                    {{ $penggunaanBeasiswa->peringatan ?? 'Tidak ada peringatan.' }}
                                </div>
                            </div>
                        </div>
                    </div>
                    @if($penggunaanBeasiswa->dimonitor_oleh)
                        <div class="border-t border-slate-100 bg-slate-50/80 px-6 py-3.5 flex flex-wrap gap-4 text-xs text-slate-500">
                            <div class="flex items-center gap-1.5">
                                Petugas Evaluator: <span class="font-bold text-slate-800">{{ optional($penggunaanBeasiswa->petugas)->name }}</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                Waktu Monitoring: <span class="font-bold text-slate-800">{{ optional($penggunaanBeasiswa->tanggal_monitoring)?->format('d M Y, H:i') }} WIT</span>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Rekomendasi Admin Dinas --}}
                @role('admin')
                <x-mahasiswa.rekomendasi-form :mahasiswa="$penggunaanBeasiswa->mahasiswa" class="lg:col-span-2" />
                @endrole

            </div>
        </div>
    </div>
</x-app-layout>