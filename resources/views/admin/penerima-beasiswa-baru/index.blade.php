<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-slate-900 tracking-tight flex items-center gap-2">
                    <svg class="w-7 h-7 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                    </svg>
                    Penerima Beasiswa Baru
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Daftar mahasiswa yang direkomendasikan dan disetujui untuk menerima bantuan beasiswa.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Form Pencarian --}}
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
                <form method="GET" action="{{ route('admin.penerima-beasiswa-baru.index') }}" class="flex flex-col sm:flex-row items-center gap-3">
                    <div class="relative w-full sm:w-96">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau NIM mahasiswa..."
                               class="w-full pl-9 text-sm rounded-xl border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 bg-slate-50/50">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                    </div>

                    <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl shadow-sm transition-colors w-full sm:w-auto justify-center">
                        Cari Data
                    </button>

                    <a href="{{ route('admin.penerima-beasiswa-baru.index') }}" 
                       class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium rounded-xl transition-colors w-full sm:w-auto justify-center">
                        Reset
                    </a>
                </form>
            </div>

            {{-- Data Table --}}
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm divide-y divide-slate-100">
                        <thead class="bg-slate-50/80 border-b border-slate-200">
                            <tr>
                                <th class="py-3.5 px-4 text-center text-xs font-bold text-slate-600 uppercase tracking-wider w-12">No</th>
                                <th class="py-3.5 px-4 text-xs font-bold text-slate-600 uppercase tracking-wider">Mahasiswa</th>
                                <th class="py-3.5 px-4 text-xs font-bold text-slate-600 uppercase tracking-wider">Perguruan Tinggi</th>
                                <th class="py-3.5 px-4 text-xs font-bold text-slate-600 uppercase tracking-wider">Program Studi</th>
                                <th class="py-3.5 px-4 text-xs font-bold text-slate-600 uppercase tracking-wider">Jenis Beasiswa</th>
                                <th class="py-3.5 px-4 text-center text-xs font-bold text-slate-600 uppercase tracking-wider">Status Rekomendasi</th>
                                <th class="py-3.5 px-4 text-right text-xs font-bold text-slate-600 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($mahasiswas as $item)
                                <tr class="hover:bg-slate-50/60 transition-colors">
                                    <td class="py-4 px-4 text-center text-slate-500 font-medium">
                                        {{ $mahasiswas->firstItem() + $loop->index }}
                                    </td>
                                    <td class="py-4 px-4 whitespace-nowrap">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-full bg-emerald-100 text-emerald-700 font-bold flex items-center justify-center text-xs shrink-0">
                                                {{ strtoupper(substr($item->nama ?? 'M', 0, 2)) }}
                                            </div>
                                            <div>
                                                <p class="font-semibold text-slate-900 leading-tight">{{ $item->nama }}</p>
                                                <p class="text-[11px] font-mono text-slate-500 mt-0.5">NIM: {{ $item->nim }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4 font-medium text-slate-800">
                                        {{ $item->perguruan_tinggi }}
                                    </td>
                                    <td class="py-4 px-4 text-slate-600 text-xs">
                                        {{ $item->program_studi }}
                                    </td>
                                    <td class="py-4 px-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                            {{ $item->jenis_beasiswa }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-4 whitespace-nowrap text-center">
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                            </svg>
                                            {{ $item->rekomendasi_admin }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-4 whitespace-nowrap text-right">
                                        <a href="{{ route('admin.mahasiswa.show', $item) }}" 
                                           class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-semibold transition-colors">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-12 text-center">
                                        <div class="max-w-xs mx-auto text-center space-y-2">
                                            <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                                                </svg>
                                            </div>
                                            <p class="text-sm font-semibold text-slate-800">Belum ada data penerima beasiswa baru</p>
                                            <p class="text-xs text-slate-500">Mahasiswa yang mendapat rekomendasi akan ditampilkan di sini.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-slate-200 px-6 py-4 bg-slate-50/50">
                    {{ $mahasiswas->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
