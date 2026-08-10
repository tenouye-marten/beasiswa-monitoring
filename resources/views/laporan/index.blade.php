<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-slate-900 tracking-tight flex items-center gap-2">
                    <svg class="w-7 h-7 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Laporan Penggunaan Dana Beasiswa
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Rekapitulasi dan analisis realisasi dana beasiswa mahasiswa Kabupaten Mamberamo Tengah.
                </p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('laporan.excel', request()->query()) }}" 
                   class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-xl shadow-sm hover:shadow transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Export Excel
                </a>
                <a href="{{ route('laporan.pdf', request()->query()) }}" target="_blank"
                   class="inline-flex items-center gap-2 px-4 py-2.5 bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold rounded-xl shadow-sm hover:shadow transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    Cetak PDF
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Ringkasan Statistik --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                {{-- Total Laporan --}}
                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Transaksi</p>
                            <h3 class="text-2xl font-bold text-slate-900 mt-1">{{ number_format($totalPenggunaan) }}</h3>
                            <p class="text-xs text-slate-500 mt-1">Laporan tercatat</p>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- Total Nominal --}}
                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Realisasi</p>
                            <h3 class="text-2xl font-bold text-emerald-600 mt-1">Rp {{ number_format($totalNominal, 0, ',', '.') }}</h3>
                            <p class="text-xs text-slate-500 mt-1">Total dana digunakan</p>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- Rata-Rata --}}
                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Rata-Rata Nominal</p>
                            <h3 class="text-2xl font-bold text-violet-600 mt-1">
                                Rp {{ number_format($totalPenggunaan > 0 ? $totalNominal / $totalPenggunaan : 0, 0, ',', '.') }}
                            </h3>
                            <p class="text-xs text-slate-500 mt-1">Per transaksi laporan</p>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-violet-50 text-violet-600 flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- Periode / Tahun --}}
                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Tahun Angkatan</p>
                            <h3 class="text-2xl font-bold text-blue-600 mt-1">{{ $tahun ?? '-' }}</h3>
                            <p class="text-xs text-slate-500 mt-1">Tahun aktif filter</p>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Form Filter --}}
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
                <form method="GET" action="{{ route('laporan.index') }}" class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                        {{-- Tahun --}}
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Tahun Angkatan</label>
                            <select name="tahun" class="w-full text-sm rounded-xl border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 bg-slate-50/50">
                                @foreach($tahuns as $item)
                                    <option value="{{ $item }}" @selected($tahun == $item)>Tahun {{ $item }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Perguruan Tinggi --}}
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Perguruan Tinggi</label>
                            <select name="perguruan_tinggi" class="w-full text-sm rounded-xl border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 bg-slate-50/50">
                                <option value="">Semua Perguruan Tinggi</option>
                                @foreach($perguruanTinggis as $item)
                                    <option value="{{ $item }}" @selected($perguruanTinggi == $item)>{{ $item }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Jenis Beasiswa --}}
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Jenis Beasiswa</label>
                            <select name="jenis_beasiswa" class="w-full text-sm rounded-xl border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 bg-slate-50/50">
                                <option value="">Semua Beasiswa</option>
                                @foreach($jenisBeasiswas as $item)
                                    <option value="{{ $item }}" @selected($jenisBeasiswa == $item)>{{ $item }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Kategori Penggunaan --}}
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Kategori Penggunaan</label>
                            <select name="kategori" class="w-full text-sm rounded-xl border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 bg-slate-50/50">
                                <option value="">Semua Kategori</option>
                                @foreach($kategoriPenggunaans as $item)
                                    <option value="{{ $item->id }}" @selected($kategori == $item->id)>{{ $item->nama }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Cari --}}
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Cari Mahasiswa</label>
                            <div class="relative">
                                <input type="text" name="search" value="{{ $search }}" placeholder="Nama / NIM..."
                                       class="w-full pl-9 text-sm rounded-xl border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 bg-slate-50/50">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-2 border-t border-slate-100">
                        <div class="flex items-center gap-2">
                            <button type="submit" 
                                    class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl shadow-sm transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                                </svg>
                                Terapkan Filter
                            </button>
                            <a href="{{ route('laporan.index') }}" 
                               class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium rounded-xl transition-colors">
                                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                </svg>
                                Reset
                            </a>
                        </div>
                        <p class="text-xs text-slate-500 hidden sm:block">
                            Menampilkan <span class="font-semibold text-slate-700">{{ $laporans->count() }}</span> dari <span class="font-semibold text-slate-700">{{ $totalPenggunaan }}</span> data
                        </p>
                    </div>
                </form>
            </div>

            {{-- Table Data --}}
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50/80 border-b border-slate-200">
                            <tr>
                                <th class="py-3.5 px-4 text-center text-xs font-bold text-slate-600 uppercase tracking-wider w-12">No</th>
                                <th class="py-3.5 px-4 text-xs font-bold text-slate-600 uppercase tracking-wider">Mahasiswa</th>
                                <th class="py-3.5 px-4 text-xs font-bold text-slate-600 uppercase tracking-wider">Perguruan Tinggi</th>
                                <th class="py-3.5 px-4 text-xs font-bold text-slate-600 uppercase tracking-wider">Kategori</th>
                                <th class="py-3.5 px-4 text-center text-xs font-bold text-slate-600 uppercase tracking-wider">Tanggal</th>
                                <th class="py-3.5 px-4 text-right text-xs font-bold text-slate-600 uppercase tracking-wider">Nominal</th>
                                <th class="py-3.5 px-4 text-center text-xs font-bold text-slate-600 uppercase tracking-wider">Status Monitoring</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($laporans as $item)
                                <tr class="hover:bg-slate-50/60 transition-colors">
                                    <td class="py-4 px-4 text-center text-slate-500 font-medium">
                                        {{ $loop->iteration + $laporans->firstItem() - 1 }}
                                    </td>
                                    <td class="py-4 px-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-full bg-indigo-100 text-indigo-700 font-bold flex items-center justify-center text-xs shrink-0">
                                                {{ strtoupper(substr($item->mahasiswa->nama ?? 'M', 0, 2)) }}
                                            </div>
                                            <div>
                                                <p class="font-semibold text-slate-900 leading-tight">
                                                    {{ $item->mahasiswa->nama }}
                                                </p>
                                                <div class="flex items-center gap-2 mt-1">
                                                    <span class="inline-block px-1.5 py-0.5 bg-slate-100 text-slate-600 text-[11px] font-mono rounded">
                                                        NIM: {{ $item->mahasiswa->nim }}
                                                    </span>
                                                    <span class="inline-block px-1.5 py-0.5 bg-blue-50 text-blue-700 text-[11px] font-medium rounded">
                                                        {{ $item->mahasiswa->jenis_beasiswa }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4">
                                        <p class="text-slate-800 font-medium text-xs">{{ $item->mahasiswa->perguruan_tinggi }}</p>
                                        <p class="text-slate-500 text-[11px] mt-0.5">{{ $item->mahasiswa->program_studi }}</p>
                                    </td>
                                    <td class="py-4 px-4">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                            {{ $item->kategori?->nama ?? '-' }}
                                        </span>
                                        @if($item->judul)
                                            <p class="text-slate-500 text-[11px] mt-1 line-clamp-1" title="{{ $item->judul }}">
                                                {{ $item->judul }}
                                            </p>
                                        @endif
                                    </td>
                                    <td class="py-4 px-4 text-center text-xs font-medium text-slate-600 whitespace-nowrap">
                                        {{ $item->tanggal->format('d M Y') }}
                                    </td>
                                    <td class="py-4 px-4 text-right">
                                        <span class="font-semibold text-slate-900 font-mono text-sm">
                                            Rp {{ number_format($item->nominal, 0, ',', '.') }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-4 text-center whitespace-nowrap">
                                        @if($item->tanggal_monitoring)
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                </svg>
                                                Sudah Dimonitor
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                                Belum Dimonitor
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-12 text-center">
                                        <div class="max-w-xs mx-auto text-center space-y-3">
                                            <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                </svg>
                                            </div>
                                            <p class="text-sm font-semibold text-slate-800">Tidak ada data laporan</p>
                                            <p class="text-xs text-slate-500">Tidak ditemukan laporan penggunaan dana yang sesuai dengan kriteria filter Anda.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Table Footer / Pagination --}}
                <div class="border-t border-slate-200 px-6 py-4 bg-slate-50/50">
                    {{ $laporans->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>