<x-app-layout>

    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">
                    Detail Penggunaan Dana
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Rincian laporan alokasi penggunaan dana beasiswa Anda.
                </p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('mahasiswa.penggunaan-beasiswa.index') }}" class="px-4 py-2 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded-xl hover:bg-gray-50 transition-colors shadow-sm inline-flex items-center gap-2">
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Kembali
                </a>
                <a href="{{ route('mahasiswa.penggunaan-beasiswa.edit', $penggunaanBeasiswa) }}" class="px-4 py-2 bg-amber-600 text-white text-sm font-semibold rounded-xl hover:bg-amber-700 transition-colors shadow-sm inline-flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    Edit Laporan
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Card 1: Informasi Penggunaan Dana --}}
            <div class="bg-white rounded-2xl border shadow-sm overflow-hidden">
                <div class="border-b border-gray-100 bg-gray-50/50 px-6 py-5">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900">Rincian Penggunaan Dana</h3>
                    </div>
                </div>

                <div class="p-6 space-y-6">
                    <div class="bg-gray-50/50 p-4 rounded-xl border border-gray-100">
                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Judul Laporan</p>
                        <h4 class="font-bold text-lg text-gray-900">{{ $penggunaanBeasiswa->judul }}</h4>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="bg-gray-50/50 p-4 rounded-xl border border-gray-100">
                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori Penggunaan</p>
                            <p class="mt-1 font-bold text-gray-900">{{ $penggunaanBeasiswa->kategori?->nama ?? '-' }}</p>
                        </div>

                        <div class="bg-gray-50/50 p-4 rounded-xl border border-gray-100">
                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Transaksi</p>
                            <p class="mt-1 font-bold text-gray-900">{{ $penggunaanBeasiswa->tanggal->format('d F Y') }}</p>
                        </div>

                        <div class="bg-emerald-50/50 p-4 rounded-xl border border-emerald-100">
                            <p class="text-xs font-medium text-emerald-600 uppercase tracking-wider">Nominal Dana</p>
                            <p class="mt-1 font-black text-xl text-emerald-700">Rp {{ number_format($penggunaanBeasiswa->nominal,0,',','.') }}</p>
                        </div>
                    </div>

                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-2">Keterangan / Deskripsi</p>
                        <div class="p-4 bg-gray-50 rounded-xl border border-gray-100 text-gray-700 text-sm leading-relaxed min-h-[80px]">
                            {{ $penggunaanBeasiswa->deskripsi }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- Card 2: Lampiran Bukti --}}
            <div class="bg-white rounded-2xl border shadow-sm overflow-hidden">
                <div class="border-b border-gray-100 bg-gray-50/50 px-6 py-5">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-amber-100 flex items-center justify-center text-amber-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900">Lampiran & Bukti Laporan</h3>
                    </div>
                </div>

                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="flex flex-col p-4 rounded-xl border border-gray-100 bg-gray-50/50">
                        <p class="text-sm font-medium text-gray-700 mb-3">Bukti Transaksi (Kwitansi/Nota)</p>
                        <button type="button" @click.prevent="$dispatch('open-document-viewer', { url: '{{ asset('storage/'.$penggunaanBeasiswa->bukti_transaksi) }}', title: 'Bukti Transaksi' })" class="mt-auto flex items-center justify-center gap-2 w-full py-2.5 px-4 bg-white border border-gray-200 text-sm font-semibold text-indigo-600 rounded-lg hover:bg-indigo-50 transition-colors shadow-sm focus:ring-2 focus:ring-indigo-500 focus:ring-offset-1">
                            <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            Lihat Bukti Transaksi
                        </button>
                    </div>

                    <div class="flex flex-col p-4 rounded-xl border border-gray-100 bg-gray-50/50">
                        <p class="text-sm font-medium text-gray-700 mb-3">Dokumentasi Kegiatan/Barang</p>
                        @if($penggunaanBeasiswa->dokumentasi)
                            <button type="button" @click.prevent="$dispatch('open-document-viewer', { url: '{{ asset('storage/'.$penggunaanBeasiswa->dokumentasi) }}', title: 'Dokumentasi' })" class="mt-auto flex items-center justify-center gap-2 w-full py-2.5 px-4 bg-white border border-gray-200 text-sm font-semibold text-indigo-600 rounded-lg hover:bg-indigo-50 transition-colors shadow-sm focus:ring-2 focus:ring-indigo-500 focus:ring-offset-1">
                                <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                Lihat Dokumentasi
                            </button>
                        @else
                            <div class="mt-auto flex items-center justify-center gap-2 w-full py-2.5 px-4 bg-gray-100 text-sm font-medium text-gray-400 rounded-lg">
                                Tidak ada dokumentasi
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Card 3: Hasil Evaluasi Monitoring --}}
            <div class="bg-white rounded-2xl border shadow-sm overflow-hidden">
                <div class="border-b border-gray-100 bg-gray-50/50 px-6 py-5">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900">Hasil Monitoring Admin</h3>
                    </div>
                </div>

                <div class="p-6 grid md:grid-cols-2 gap-6">
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Catatan Monitoring</p>
                        <div class="p-4 rounded-xl border border-emerald-100 bg-emerald-50/50 min-h-[100px] text-sm text-gray-800">
                            {{ $penggunaanBeasiswa->catatan_monitoring ?: 'Belum ada catatan monitoring dari admin.' }}
                        </div>
                    </div>

                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Peringatan / Catatan Monitoring</p>
                        <div class="p-4 rounded-xl border border-rose-100 bg-rose-50/50 min-h-[100px] text-sm text-gray-800">
                            {{ $penggunaanBeasiswa->peringatan ?: 'Tidak ada peringatan.' }}
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

</x-app-layout>