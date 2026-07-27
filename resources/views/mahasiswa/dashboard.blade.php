<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-slate-900 tracking-tight flex items-center gap-2">
                    <svg class="w-7 h-7 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    Dashboard Mahasiswa
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Sistem Monitoring Dana Bantuan Studi Mahasiswa Kabupaten Mamberamo Tengah
                </p>
            </div>
            <div>
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold {{ $mahasiswa->status === 'Aktif' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                    <span class="w-2 h-2 rounded-full {{ $mahasiswa->status === 'Aktif' ? 'bg-emerald-500 animate-pulse' : 'bg-rose-500' }}"></span>
                    Status Beasiswa: {{ $mahasiswa->status }}
                </span>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            {{-- Welcome Banner --}}
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-slate-900 via-indigo-950 to-slate-900 text-white p-6 sm:p-8 shadow-xl">
                <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div class="space-y-2">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                            Panel Mahasiswa Penerima
                        </span>
                        <h3 class="text-2xl sm:text-3xl font-bold tracking-tight">
                            Selamat Datang, {{ $mahasiswa->nama }}
                        </h3>
                        <p class="text-slate-300 text-sm max-w-2xl">
                            NIM: <span class="font-mono font-semibold text-white">{{ $mahasiswa->nim }}</span> &bull; {{ $mahasiswa->perguruan_tinggi }} &bull; {{ $mahasiswa->program_studi }} (Angkatan {{ $mahasiswa->tahun }})
                        </p>
                    </div>

                    <div class="flex items-center gap-3 shrink-0">
                        <a href="{{ route('mahasiswa.penggunaan-beasiswa.create') }}" 
                           class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl text-sm font-semibold shadow-lg transition-all duration-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Input Laporan Penggunaan
                        </a>
                    </div>
                </div>
            </div>

            {{-- Alert Kelengkapan Data --}}
            @if(!$mahasiswa->isProfileComplete())
                <div class="bg-gradient-to-r from-amber-500/10 via-amber-500/5 to-transparent border-l-4 border-amber-500 rounded-2xl p-6 shadow-sm">
                    <div class="flex items-start justify-between flex-wrap gap-4">
                        <div class="flex items-start gap-4">
                            <div class="p-3 bg-amber-100 rounded-xl text-amber-700 shrink-0 mt-0.5">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-amber-900 text-base">
                                    Peringatan: Data Akademik & Dokumen Belum Lengkap!
                                </h3>
                                <p class="text-xs text-amber-800 mt-1 max-w-2xl leading-relaxed">
                                    Anda diwajibkan melengkapi nilai IPK, persentase kehadiran, dan 7 dokumen wajib agar evaluasi kelayakan beasiswa (Weighted Sum Method) dapat diproses oleh sistem.
                                </p>
                                <div class="flex items-center gap-4 mt-3 text-xs text-amber-900 flex-wrap font-medium">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-amber-100/70 rounded-lg">
                                        {{ is_null($mahasiswa->ipk) ? '❌' : '✅' }} IPK: {{ $mahasiswa->ipk ?? 'Belum diisi' }}
                                    </span>
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-amber-100/70 rounded-lg">
                                        {{ is_null($mahasiswa->persentase_kehadiran) ? '❌' : '✅' }} Kehadiran: {{ $mahasiswa->persentase_kehadiran ? $mahasiswa->persentase_kehadiran.'%' : 'Belum diisi' }}
                                    </span>
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-amber-100/70 rounded-lg">
                                        {{ $mahasiswa->jumlah_dokumen_terunggah === 7 ? '✅' : '❌' }} Berkas: {{ $mahasiswa->jumlah_dokumen_terunggah }}/7 Terunggah
                                    </span>
                                </div>
                            </div>
                        </div>

                        <a href="{{ route('mahasiswa.biodata.index') }}" 
                           class="inline-flex items-center gap-2 px-5 py-2.5 bg-amber-600 hover:bg-amber-700 text-white rounded-xl text-xs font-semibold shadow-sm transition-colors shrink-0">
                            Lengkapi Data Sekarang →
                        </a>
                    </div>
                </div>
            @endif

            {{-- Alert Rekomendasi Sukses --}}
            @if($mahasiswa->rekomendasi_admin === 'Direkomendasikan')
                <div class="bg-gradient-to-r from-emerald-500/10 via-emerald-500/5 to-transparent border-l-4 border-emerald-500 rounded-2xl p-6 shadow-sm">
                    <div class="flex items-center gap-4">
                        <div class="p-3 bg-emerald-100 rounded-xl text-emerald-700 shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-emerald-900 text-base">Selamat! Anda Telah Direkomendasikan Lanjut Beasiswa</h3>
                            <p class="text-xs text-emerald-800 mt-1 max-w-3xl leading-relaxed">
                                Berdasarkan evaluasi kelayakan, Anda dinyatakan memenuhi syarat dan direkomendasikan untuk menerima beasiswa tahap selanjutnya (Semester {{ $mahasiswa->semester }} - Tahun {{ $mahasiswa->tahun }}).
                                @if($totalDana > 0)
                                    Alokasi nominal beasiswa Anda sebesar <span class="font-bold font-mono">Rp {{ number_format($totalDana, 0, ',', '.') }}</span>.
                                @else
                                    <span class="font-bold text-amber-800"> (Alokasi nominal beasiswa tahap baru sedang diproses oleh Admin Dinas).</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            @elseif($mahasiswa->rekomendasi_admin === 'Tidak Direkomendasikan')
                <div class="bg-gradient-to-r from-rose-500/10 via-rose-500/5 to-transparent border-l-4 border-rose-500 rounded-2xl p-6 shadow-sm">
                    <div class="flex items-center gap-4">
                        <div class="p-3 bg-rose-100 rounded-xl text-rose-700 shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-rose-900 text-base">Pemberitahuan: Beasiswa Dihentikan</h3>
                            <p class="text-xs text-rose-800 mt-1 max-w-3xl leading-relaxed">
                                Berdasarkan hasil evaluasi monitoring dan kriteria akademik/berkas, Anda tidak direkomendasikan untuk bantuan beasiswa tahap selanjutnya.
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Ringkasan Statistik (KPI Cards) --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Nominal Beasiswa</p>
                            <h3 class="text-2xl font-bold text-emerald-600 mt-2 font-mono">Rp {{ number_format($totalDana, 0, ',', '.') }}</h3>
                            <p class="text-xs text-slate-500 mt-1">Alokasi dana bantuan</p>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Dana Terpakai</p>
                            <h3 class="text-2xl font-bold text-amber-600 mt-2 font-mono">Rp {{ number_format($totalDigunakan, 0, ',', '.') }}</h3>
                            <p class="text-xs text-slate-500 mt-1">Total pengeluaran dilaporkan</p>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Sisa Dana Tersisa</p>
                            <h3 class="text-2xl font-bold text-blue-600 mt-2 font-mono">Rp {{ number_format($sisaDana, 0, ',', '.') }}</h3>
                            <p class="text-xs text-slate-500 mt-1">Saldo dana tersisa</p>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Laporan Transaksi</p>
                            <h3 class="text-3xl font-bold text-slate-900 mt-2">{{ number_format($totalPenggunaan) }}</h3>
                            <p class="text-xs text-slate-500 mt-1">Pengeluaran terdaftar</p>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Card Rekomendasi WSM (Weighted Sum Method) --}}
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between border-b border-slate-100 pb-4 gap-3">
                    <div>
                        <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-indigo-600"></span>
                            Status Kelayakan Beasiswa (Weighted Sum Method)
                        </h3>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Evaluasi kelayakan berdasarkan Indikator Akademik (40%), Kehadiran (10%), Pemanfaatan Dana (40%), dan Administrasi (10%).
                        </p>
                    </div>

                    <div>
                        @php
                            $statusClass = match($mahasiswa->status_rekomendasi) {
                                'Sangat Direkomendasikan' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'Direkomendasikan' => 'bg-blue-50 text-blue-700 border-blue-200',
                                default => 'bg-rose-50 text-rose-700 border-rose-200',
                            };
                        @endphp

                        <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-xs font-bold border {{ $statusClass }}">
                            {{ $mahasiswa->status_rekomendasi }} ({{ $mahasiswa->persentase_kelayakan }}%)
                        </span>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-5">
                    <div class="p-4 rounded-xl border border-slate-200/80 bg-slate-50/50">
                        <p class="text-xs text-slate-500 font-semibold">1. Indikator Akademik (40%)</p>
                        <div class="flex items-baseline justify-between mt-2">
                            <h4 class="text-xl font-bold text-slate-900">Skor {{ $mahasiswa->skor_akademik }} <span class="text-xs font-normal text-slate-400">/ 5</span></h4>
                            <span class="text-xs font-medium text-slate-600">IPK: {{ $mahasiswa->ipk ?? '-' }}</span>
                        </div>
                    </div>

                    <div class="p-4 rounded-xl border border-slate-200/80 bg-slate-50/50">
                        <p class="text-xs text-slate-500 font-semibold">2. Kehadiran & Aktivitas (10%)</p>
                        <div class="flex items-baseline justify-between mt-2">
                            <h4 class="text-xl font-bold text-slate-900">Skor {{ $mahasiswa->skor_kehadiran }} <span class="text-xs font-normal text-slate-400">/ 5</span></h4>
                            <span class="text-xs font-medium text-slate-600">{{ $mahasiswa->persentase_kehadiran ? $mahasiswa->persentase_kehadiran.'%' : '-' }}</span>
                        </div>
                    </div>

                    <div class="p-4 rounded-xl border border-slate-200/80 bg-slate-50/50">
                        <p class="text-xs text-slate-500 font-semibold">3. Pemanfaatan Dana (40%)</p>
                        <div class="flex items-baseline justify-between mt-2">
                            <h4 class="text-xl font-bold text-slate-900">Skor {{ $mahasiswa->skor_pemanfaatan }} <span class="text-xs font-normal text-slate-400">/ 5</span></h4>
                            <span class="text-xs font-medium text-slate-600">{{ $totalPenggunaan }} laporan</span>
                        </div>
                    </div>

                    <div class="p-4 rounded-xl border border-slate-200/80 bg-slate-50/50">
                        <p class="text-xs text-slate-500 font-semibold">4. Kelengkapan Berkas (10%)</p>
                        <div class="flex items-baseline justify-between mt-2">
                            <h4 class="text-xl font-bold text-slate-900">Skor {{ $mahasiswa->skor_administrasi }} <span class="text-xs font-normal text-slate-400">/ 5</span></h4>
                            <span class="text-xs font-medium text-slate-600">{{ $mahasiswa->jumlah_dokumen_terunggah }}/7 Berkas</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Visualisasi Chart --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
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

                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
                        <h3 class="font-bold text-slate-800 text-sm flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
                            Penggunaan Dana per Bulan
                        </h3>
                        <span class="text-xs text-slate-400">Grafik Bulanan</span>
                    </div>
                    <div class="p-6 h-80">
                        <canvas id="bulananChart"></canvas>
                    </div>
                </div>
            </div>

            {{-- Riwayat Transaksi Terbaru --}}
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-slate-900 text-base">Riwayat Penggunaan Dana Terbaru</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Daftar transaksi pengeluaran beasiswa yang baru Anda laporkan</p>
                    </div>
                    <a href="{{ route('mahasiswa.penggunaan-beasiswa.index') }}" 
                       class="text-xs font-semibold text-indigo-600 hover:text-indigo-800 transition-colors flex items-center gap-1">
                        Lihat Semua Laporan →
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm divide-y divide-slate-100">
                        <thead class="bg-slate-50/80 text-xs font-bold text-slate-600 uppercase tracking-wider">
                            <tr>
                                <th class="px-6 py-3.5">Tanggal</th>
                                <th class="px-6 py-3.5">Judul Laporan</th>
                                <th class="px-6 py-3.5">Kategori</th>
                                <th class="px-6 py-3.5 text-right">Nominal</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @forelse($penggunaanTerbaru as $item)
                                <tr class="hover:bg-slate-50/60 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap text-slate-500 text-xs font-medium">
                                        {{ $item->tanggal->format('d M Y') }}
                                    </td>
                                    <td class="px-6 py-4 font-semibold text-slate-900">
                                        {{ $item->judul }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                            {{ $item->kategori->nama }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right font-bold text-emerald-600 font-mono">
                                        Rp {{ number_format($item->nominal, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-10 text-center text-slate-500 text-sm">
                                        Belum ada data penggunaan dana beasiswa.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Dokumen Persyaratan --}}
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="flex items-center justify-between border-b border-slate-100 bg-slate-50/50 px-6 py-4 flex-wrap gap-2">
                    <div>
                        <h3 class="font-bold text-slate-900 text-base">
                            Status Kelengkapan Dokumen Wajib
                        </h3>
                        <p class="text-xs text-slate-500 mt-0.5">7 Dokumen yang wajib diunggah untuk kelayakan beasiswa</p>
                    </div>
                    <span class="text-xs font-bold px-3 py-1 rounded-full {{ $mahasiswa->jumlah_dokumen_terunggah === 7 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                        Terunggah: {{ $mahasiswa->jumlah_dokumen_terunggah }} / 7
                    </span>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        @php
                            $dokumens = [
                                'KRS' => $mahasiswa->file_krs,
                                'Surat Aktif' => $mahasiswa->file_surat_aktif,
                                'KTP' => $mahasiswa->file_ktp,
                                'KTM' => $mahasiswa->file_ktm,
                                'KHS' => $mahasiswa->file_khs,
                                'Bukti Bayar' => $mahasiswa->file_bukti_pembayaran,
                                'Pernyataan' => $mahasiswa->file_surat_pernyataan,
                            ];
                        @endphp
                        
                        @foreach($dokumens as $nama => $file)
                            <div class="flex items-center justify-between p-3.5 rounded-xl border {{ $file ? 'bg-emerald-50/50 border-emerald-200' : 'bg-slate-50 border-slate-200' }}">
                                <span class="text-xs font-bold {{ $file ? 'text-emerald-900' : 'text-slate-500' }}">{{ $nama }}</span>
                                @if($file)
                                    <span class="inline-flex rounded-full bg-emerald-100 p-1 text-emerald-600">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-slate-200 p-1 text-slate-400">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                    
                    @if($mahasiswa->jumlah_dokumen_terunggah < 7)
                        <div class="mt-5 pt-4 border-t border-slate-100 flex justify-end">
                            <a href="{{ route('mahasiswa.biodata.index') }}" 
                               class="text-xs text-indigo-600 hover:text-indigo-800 font-semibold inline-flex items-center gap-1 transition-colors">
                                Lengkapi Dokumen Sekarang →
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Monitoring Catatan --}}
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="border-b border-slate-100 bg-slate-50/50 px-6 py-4">
                    <h3 class="font-bold text-slate-900 text-base">
                        Catatan Monitoring & Peringatan Petugas
                    </h3>
                </div>

                <div class="grid md:grid-cols-2 gap-6 p-6">
                    <div>
                        <label class="text-xs font-semibold text-slate-600 uppercase tracking-wider">
                            Catatan Monitoring Admin
                        </label>
                        <div class="mt-2 rounded-xl border border-emerald-200 bg-emerald-50/40 p-4 min-h-[100px] text-xs text-slate-700 leading-relaxed">
                            {{ $monitoring->catatan_monitoring ?? 'Belum ada catatan monitoring dari admin.' }}
                        </div>
                    </div>

                    <div>
                        <label class="text-xs font-semibold text-slate-600 uppercase tracking-wider">
                            Peringatan Administrasi
                        </label>
                        <div class="mt-2 rounded-xl border border-rose-200 bg-rose-50/40 p-4 min-h-[100px] text-xs text-slate-700 leading-relaxed">
                            {{ $monitoring->peringatan ?? 'Tidak ada catatan peringatan.' }}
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (typeof renderDashboardCharts === 'function') {
                renderDashboardCharts({
                    kategori: {
                        labels: @json($kategoriChart->pluck('nama')),
                        values: @json($kategoriChart->pluck('total'))
                    },
                    monitoring: [0,0],
                    bulanan: {
                        labels: @json($bulananChart->pluck('total') ? $bulananChart->pluck('bulan') : []),
                        values: @json($bulananChart->pluck('total'))
                    }
                });
            }
        });
    </script>
    @endpush
</x-app-layout>