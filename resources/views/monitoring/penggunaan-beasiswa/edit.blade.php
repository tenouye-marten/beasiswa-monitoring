<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-slate-900 tracking-tight flex items-center gap-2">
                    <svg class="w-7 h-7 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Monitoring Penggunaan Dana Beasiswa
                </h2>
                <p class="mt-1 text-sm text-slate-500">Berikan skor kesesuaian, catatan monitoring, dan peringatan untuk laporan penggunaan dana ini.</p>
            </div>

            <a href="{{ route('monitoring.penggunaan-beasiswa.index', ['tahun' => request('tahun')]) }}" 
               class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium rounded-xl transition-colors self-start md:self-auto">
                ← Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <form action="{{ route('monitoring.penggunaan-beasiswa.update', $penggunaanBeasiswa) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                    {{-- Informasi Mahasiswa & Penggunaan Dana --}}
                    <div class="lg:col-span-2 space-y-6">

                        {{-- Card 1: Data Mahasiswa --}}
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
                                </div>
                            </div>
                        </div>

                        {{-- WSM dan Dokumen Persyaratan --}}
                        <x-mahasiswa.wsm-card :mahasiswa="$penggunaanBeasiswa->mahasiswa" class="rounded-2xl overflow-hidden" />
                        <x-mahasiswa.dokumen-card :mahasiswa="$penggunaanBeasiswa->mahasiswa" class="rounded-2xl overflow-hidden" />

                        {{-- Card 2: Penggunaan Dana --}}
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
                                        <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Kategori</p>
                                        <p class="mt-1 font-bold text-slate-900 text-sm">{{ $penggunaanBeasiswa->kategori?->nama ?? '-' }}</p>
                                    </div>
                                    <div class="bg-slate-50/50 p-4 rounded-xl border border-slate-200/80">
                                        <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Tanggal Transaksi</p>
                                        <p class="mt-1 font-bold text-slate-900 text-sm">{{ $penggunaanBeasiswa->tanggal->format('d F Y') }}</p>
                                    </div>
                                    <div class="bg-emerald-50/50 p-4 rounded-xl border border-emerald-200/80">
                                        <p class="text-[11px] font-semibold text-emerald-800 uppercase tracking-wider">Nominal Dana</p>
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

                        {{-- Card 3: Lampiran --}}
                        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                            <div class="border-b border-slate-100 bg-slate-50/50 px-6 py-4">
                                <h3 class="font-bold text-slate-900 text-base flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-amber-600"></span>
                                    Lampiran Bukti Transaksi & Dokumentasi
                                </h3>
                            </div>
                            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6" x-data>
                                <div class="flex flex-col p-4 rounded-xl border border-slate-200/80 bg-slate-50/50">
                                    <p class="text-xs font-bold text-slate-800 mb-3">Bukti Transaksi (Kwitansi/Nota)</p>
                                    <button type="button" @click.prevent="$dispatch('open-document-viewer', { url: '{{ asset('storage/'.$penggunaanBeasiswa->bukti_transaksi) }}', title: 'Bukti Transaksi' })" 
                                            class="mt-auto flex items-center justify-center gap-2 w-full py-2.5 px-4 bg-white border border-slate-200 text-xs font-semibold text-slate-800 rounded-xl hover:bg-slate-50 transition-colors shadow-sm">
                                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        Lihat Bukti Transaksi
                                    </button>
                                </div>

                                <div class="flex flex-col p-4 rounded-xl border border-slate-200/80 bg-slate-50/50">
                                    <p class="text-xs font-bold text-slate-800 mb-3">Dokumentasi Kegiatan (Opsional)</p>
                                    @if($penggunaanBeasiswa->dokumentasi)
                                        <button type="button" @click.prevent="$dispatch('open-document-viewer', { url: '{{ asset('storage/'.$penggunaanBeasiswa->dokumentasi) }}', title: 'Dokumentasi Tambahan' })" 
                                                class="mt-auto flex items-center justify-center gap-2 w-full py-2.5 px-4 bg-white border border-slate-200 text-xs font-semibold text-slate-800 rounded-xl hover:bg-slate-50 transition-colors shadow-sm">
                                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                            Lihat Dokumentasi
                                        </button>
                                    @else
                                        <div class="mt-auto flex items-center justify-center gap-2 w-full py-2.5 px-4 bg-slate-100 text-xs font-medium text-slate-400 rounded-xl">
                                            Tidak Ada File Dokumentasi
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                    </div>

                    {{-- Form Monitoring --}}
                    <div>
                        @include('monitoring.penggunaan-beasiswa._form')
                    </div>

                </div>
            </form>
        </div>
    </div>
</x-app-layout>