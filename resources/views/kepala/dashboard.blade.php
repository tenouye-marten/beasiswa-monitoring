<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-slate-900 tracking-tight flex items-center gap-2">
                    <svg class="w-7 h-7 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    Dashboard Kepala Dinas
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Panel Ringkasan Eksekutif Beasiswa & Bantuan Studi Dinas Pendidikan Kabupaten Mamberamo Tengah
                </p>
            </div>

            <div class="flex items-center gap-3">
                <form method="GET" class="w-full md:w-56">
                    <select name="tahun" onchange="this.form.submit()"
                            class="block w-full rounded-xl border-slate-200 bg-white py-2.5 pl-4 pr-10 text-sm font-semibold text-slate-800 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @foreach($tahuns as $item)
                            <option value="{{ $item }}" @selected($tahun == $item)>
                                Tahun Angkatan {{ $item }}
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            {{-- Executive Welcome Banner --}}
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-slate-900 via-indigo-950 to-slate-900 text-white p-6 sm:p-8 shadow-xl">
                <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div class="space-y-2">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                            Panel Ringkasan Eksekutif
                        </span>
                        <h3 class="text-2xl sm:text-3xl font-bold tracking-tight">
                            Selamat Datang, Kepala Dinas
                        </h3>
                        <p class="text-slate-300 text-sm max-w-2xl">
                            Pantau efektivitas alokasi anggaran, status evaluasi monitoring, dan rekomendasi kelayakan beasiswa mahasiswa angkatan tahun <span class="font-bold text-white">{{ $tahun }}</span> secara real-time.
                        </p>
                    </div>

                    <div class="flex items-center gap-3 shrink-0">
                        <a href="{{ route('laporan.index') }}" 
                           class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl text-sm font-semibold shadow-lg transition-all duration-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            Lihat & Cetak Laporan
                        </a>
                    </div>
                </div>
            </div>

            {{-- Ringkasan Statistik (KPI Cards) --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                {{-- Total Mahasiswa --}}
                <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Mahasiswa</p>
                            <h3 class="text-3xl font-bold text-slate-900 mt-2">{{ number_format($totalMahasiswa) }}</h3>
                            <p class="text-xs text-slate-500 mt-1">Penerima beasiswa {{ $tahun }}</p>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- Total Anggaran --}}
                <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Anggaran Beasiswa</p>
                            <h3 class="text-2xl font-bold text-emerald-600 mt-2 font-mono">Rp {{ number_format($totalDana, 0, ',', '.') }}</h3>
                            <p class="text-xs text-slate-500 mt-1">Total alokasi dana {{ $tahun }}</p>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- Dana Terpakai --}}
                <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Dana Terpakai</p>
                            <h3 class="text-2xl font-bold text-amber-600 mt-2 font-mono">Rp {{ number_format($totalDigunakan, 0, ',', '.') }}</h3>
                            <p class="text-xs text-slate-500 mt-1">Realisasi pengeluaran</p>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- Sisa Dana --}}
                <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Sisa Dana Alokasi</p>
                            <h3 class="text-2xl font-bold text-blue-600 mt-2 font-mono">Rp {{ number_format($sisaDana, 0, ',', '.') }}</h3>
                            <p class="text-xs text-slate-500 mt-1">Saldo tersedia</p>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Ringkasan Status Monitoring Eksekutif --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Sudah Dimonitoring</p>
                        <h4 class="text-2xl font-bold text-emerald-600 mt-0.5">{{ number_format($sudahMonitoring) }} Laporan</h4>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Belum Dimonitoring</p>
                        <h4 class="text-2xl font-bold text-amber-600 mt-0.5">{{ number_format($belumMonitoring) }} Laporan</h4>
                    </div>
                </div>
            </div>

            {{-- Grafik Eksekutif --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                {{-- Chart Status Monitoring --}}
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
                        <h3 class="font-bold text-slate-800 text-sm flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
                            Status Monitoring Dana
                        </h3>
                        <span class="text-xs text-slate-400">Persentase</span>
                    </div>
                    <div class="p-6 h-80">
                        <canvas id="monitoringChart"></canvas>
                    </div>
                </div>

                {{-- Chart Rekomendasi --}}
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
                        <h3 class="font-bold text-slate-800 text-sm flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-amber-600"></span>
                            Hasil Rekomendasi Beasiswa
                        </h3>
                        <span class="text-xs text-slate-400">Status Kelayakan</span>
                    </div>
                    <div class="p-6 h-80">
                        <canvas id="rekomendasiChart"></canvas>
                    </div>
                </div>

                {{-- Chart Kategori --}}
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
                        <h3 class="font-bold text-slate-800 text-sm flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-indigo-600"></span>
                            Penggunaan Dana per Kategori
                        </h3>
                        <span class="text-xs text-slate-400">Nominal (Rp)</span>
                    </div>
                    <div class="p-6 h-80">
                        <canvas id="kategoriChart"></canvas>
                    </div>
                </div>

                {{-- Chart Bulanan --}}
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
                        <h3 class="font-bold text-slate-800 text-sm flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                            Tren Penggunaan Dana per Bulan
                        </h3>
                        <span class="text-xs text-slate-400">Grafik Bulanan</span>
                    </div>
                    <div class="p-6 h-80">
                        <canvas id="bulananChart"></canvas>
                    </div>
                </div>
            </div>

            {{-- Tabel Transaksi Terbaru --}}
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-slate-900 text-base">Penggunaan Dana Terbaru</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Daftar transaksi pengeluaran beasiswa yang baru diinput</p>
                    </div>
                    <a href="{{ route('monitoring.penggunaan-beasiswa.index') }}" 
                       class="text-xs font-semibold text-indigo-600 hover:text-indigo-800 transition-colors flex items-center gap-1">
                        Lihat Semua Laporan →
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm divide-y divide-slate-100">
                        <thead class="bg-slate-50/80">
                            <tr>
                                <th class="px-6 py-3.5 text-xs font-bold text-slate-600 uppercase tracking-wider">Tanggal</th>
                                <th class="px-6 py-3.5 text-xs font-bold text-slate-600 uppercase tracking-wider">Mahasiswa</th>
                                <th class="px-6 py-3.5 text-xs font-bold text-slate-600 uppercase tracking-wider">Judul Laporan</th>
                                <th class="px-6 py-3.5 text-xs font-bold text-slate-600 uppercase tracking-wider">Kategori</th>
                                <th class="px-6 py-3.5 text-right text-xs font-bold text-slate-600 uppercase tracking-wider">Nominal</th>
                                <th class="px-6 py-3.5 text-center text-xs font-bold text-slate-600 uppercase tracking-wider">Status Monitoring</th>
                                <th class="px-6 py-3.5 text-right text-xs font-bold text-slate-600 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($penggunaanTerbaru as $item)
                                <tr class="hover:bg-slate-50/60 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap text-slate-500 font-medium text-xs">
                                        {{ $item->tanggal->format('d M Y') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center gap-2.5">
                                            <div class="w-8 h-8 rounded-full bg-indigo-100 text-indigo-700 font-bold flex items-center justify-center text-xs shrink-0">
                                                {{ strtoupper(substr($item->mahasiswa->nama ?? 'M', 0, 2)) }}
                                            </div>
                                            <div>
                                                <p class="font-semibold text-slate-900 leading-tight">{{ $item->mahasiswa->nama }}</p>
                                                <p class="text-[11px] font-mono text-slate-400 mt-0.5">NIM: {{ $item->mahasiswa->nim }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 font-medium text-slate-800">
                                        {{ $item->judul }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                            {{ $item->kategori?->nama ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right font-bold text-slate-900 font-mono">
                                        Rp {{ number_format($item->nominal, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        @if($item->tanggal_monitoring)
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                </svg>
                                                Sudah
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                                Belum
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right">
                                        <a href="{{ route('monitoring.penggunaan-beasiswa.show', $item) }}" 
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
                                    <td colspan="7" class="py-10 text-center text-slate-500 text-sm">
                                        Belum ada data penggunaan dana beasiswa.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    if (typeof renderDashboardCharts === 'function') {
        renderDashboardCharts({
            monitoring: [
                {{ $sudahMonitoring }},
                {{ $belumMonitoring }}
            ],
            rekomendasi: [
                {{ $direkomendasikanCount }},
                {{ $tidakDirekomendasikanCount }},
                {{ $belumDiputuskanCount }}
            ]
        });
    }
});
</script>
@endpush
</x-app-layout>