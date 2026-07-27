@props(['mahasiswa'])

@php
    $nextSemester = is_numeric($mahasiswa->semester) ? ((int)$mahasiswa->semester + 1) : $mahasiswa->semester;
    $nextTahun = is_numeric($mahasiswa->tahun) ? ((int)$mahasiswa->tahun + 1) : $mahasiswa->tahun;

    $totalDigunakan = $mahasiswa->penggunaanBeasiswas()->sum('nominal');
    $totalLaporan = $mahasiswa->penggunaanBeasiswas()->count();
    $jumlahDimonitoring = $mahasiswa->penggunaanBeasiswas()->whereNotNull('tanggal_monitoring')->count();

    $danaHabis = ($mahasiswa->nominal_beasiswa > 0) && ($totalDigunakan >= $mahasiswa->nominal_beasiswa);
    $semuaDimonitoring = ($totalLaporan > 0) && ($jumlahDimonitoring === $totalLaporan);

    // Form terbuka jika:
    // 1. Dana sudah habis DAN seluruh laporan sudah dimonitoring, OR
    // 2. Rekomendasi admin sudah pernah diisi sebelumnya (misal direvisi/diatur ulang)
    $formTerbuka = ($danaHabis && $semuaDimonitoring) || !is_null($mahasiswa->rekomendasi_admin);
@endphp

@if($formTerbuka)
    <div {{ $attributes->merge(['class' => 'bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden mt-6']) }}>
        <div class="border-b border-slate-100 bg-slate-50/50 px-6 py-4 flex items-center justify-between flex-wrap gap-2">
            <div>
                <h3 class="font-bold text-slate-900 text-base flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                    Keputusan Rekomendasi Lanjut Beasiswa (Tahap/Semester Selanjutnya)
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Tentukan apakah mahasiswa ini direkomendasikan untuk menerima beasiswa tahap/semester berikutnya.</p>
            </div>
            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                Syarat Monitoring Terpenuhi
            </span>
        </div>
        
        <form action="{{ route('admin.mahasiswa.rekomendasi', $mahasiswa) }}" method="POST" class="p-6 space-y-5" x-data="{ status: '{{ $mahasiswa->rekomendasi_admin ?? '' }}' }">
            @csrf
            @method('PUT')
            
            <div class="grid md:grid-cols-2 gap-4">
                <label class="cursor-pointer">
                    <input type="radio" name="rekomendasi_admin" value="Direkomendasikan" x-model="status" class="peer sr-only" {{ $mahasiswa->rekomendasi_admin === 'Direkomendasikan' ? 'checked' : '' }} required>
                    <div class="rounded-xl border border-slate-200 bg-white p-4 hover:bg-slate-50 peer-checked:border-emerald-500 peer-checked:bg-emerald-50/40 peer-checked:ring-1 peer-checked:ring-emerald-500 transition-all shadow-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="font-bold text-slate-900 text-sm block">Direkomendasikan</span>
                                <span class="text-[11px] text-slate-500">Promosikan ke Semester {{ $nextSemester }} (Tahun {{ $nextTahun }})</span>
                            </div>
                            <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center shrink-0" :class="status === 'Direkomendasikan' ? 'border-emerald-600 bg-emerald-600' : 'border-slate-300'">
                                <template x-if="status === 'Direkomendasikan'">
                                    <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                </template>
                            </div>
                        </div>
                    </div>
                </label>

                <label class="cursor-pointer">
                    <input type="radio" name="rekomendasi_admin" value="Tidak Direkomendasikan" x-model="status" class="peer sr-only" {{ $mahasiswa->rekomendasi_admin === 'Tidak Direkomendasikan' ? 'checked' : '' }} required>
                    <div class="rounded-xl border border-slate-200 bg-white p-4 hover:bg-slate-50 peer-checked:border-rose-500 peer-checked:bg-rose-50/40 peer-checked:ring-1 peer-checked:ring-rose-500 transition-all shadow-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="font-bold text-slate-900 text-sm block">Tidak Direkomendasikan</span>
                                <span class="text-[11px] text-slate-500">Hentikan Beasiswa (Status Nonaktif)</span>
                            </div>
                            <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center shrink-0" :class="status === 'Tidak Direkomendasikan' ? 'border-rose-600 bg-rose-600' : 'border-slate-300'">
                                <template x-if="status === 'Tidak Direkomendasikan'">
                                    <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                </template>
                            </div>
                        </div>
                    </div>
                </label>
            </div>

            {{-- Input Nominal Beasiswa Tahap Baru --}}
            <div x-show="status === 'Direkomendasikan'" x-transition class="bg-emerald-50/50 p-4 rounded-xl border border-emerald-200/80 space-y-2">
                <label for="nominal_beasiswa" class="block text-xs font-bold text-emerald-900">
                    Alokasi Nominal Beasiswa Tahap Baru (Rp) <span class="text-slate-400 font-normal">(Opsional, dapat diisi nanti)</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-emerald-700 font-bold text-sm">
                        Rp
                    </div>
                    <input id="nominal_beasiswa" type="number" name="nominal_beasiswa"
                           class="pl-11 w-full text-sm font-semibold rounded-xl border-emerald-300 focus:border-emerald-500 focus:ring-emerald-500 bg-white font-mono"
                           value="{{ old('nominal_beasiswa', $mahasiswa->nominal_beasiswa > 0 ? $mahasiswa->nominal_beasiswa : '') }}"
                           placeholder="Contoh: 5000000 (Kosongkan jika nominal belum ditentukan)" />
                </div>
                <p class="text-[11px] text-slate-500">
                    Jika diisi, nominal ini akan menjadi alokasi beasiswa mahasiswa untuk tahap/semester selanjutnya.
                </p>
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-semibold text-xs shadow-sm transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Simpan Keputusan Rekomendasi
                </button>
            </div>
        </form>
    </div>
@else
    <div {{ $attributes->merge(['class' => 'bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden mt-6']) }}>
        <div class="border-b border-slate-100 bg-amber-50/50 px-6 py-4 flex items-center justify-between flex-wrap gap-2">
            <div>
                <h3 class="font-bold text-slate-900 text-base flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                    Form Keputusan Rekomendasi Beasiswa (Terkunci)
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Form ini akan otomatis terbuka setelah seluruh dana beasiswa digunakan dan seluruh laporan telah dimonitoring.</p>
            </div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 border border-amber-200">
                <svg class="w-3.5 h-3.5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                Belum Memenuhi Syarat Rekomendasi
            </span>
        </div>

        <div class="p-6 space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                {{-- Syarat 1: Penggunaan Dana --}}
                <div class="p-4 rounded-xl border {{ $danaHabis ? 'bg-emerald-50/50 border-emerald-200' : 'bg-slate-50 border-slate-200' }}">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-600">1. Realisasi Penggunaan Dana</span>
                        @if($danaHabis)
                            <span class="text-xs font-bold text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded-full">✅ Lunas / Habis</span>
                        @else
                            <span class="text-xs font-bold text-amber-700 bg-amber-100 px-2 py-0.5 rounded-full">⏳ Belum Habis</span>
                        @endif
                    </div>
                    <p class="text-sm font-bold text-slate-900 font-mono">
                        Rp {{ number_format($totalDigunakan, 0, ',', '.') }} / Rp {{ number_format($mahasiswa->nominal_beasiswa, 0, ',', '.') }}
                    </p>
                    <p class="text-[11px] text-slate-500 mt-1">
                        @if($danaHabis)
                            Seluruh alokasi dana beasiswa telah digunakan.
                        @else
                            Sisa dana tersisa: <span class="font-bold text-slate-700">Rp {{ number_format(max(0, $mahasiswa->nominal_beasiswa - $totalDigunakan), 0, ',', '.') }}</span>. Mahasiswa belum menghabiskan alokasi dana.
                        @endif
                    </p>
                </div>

                {{-- Syarat 2: Status Monitoring Admin --}}
                <div class="p-4 rounded-xl border {{ $semuaDimonitoring ? 'bg-emerald-50/50 border-emerald-200' : 'bg-slate-50 border-slate-200' }}">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-600">2. Status Monitoring Admin</span>
                        @if($semuaDimonitoring)
                            <span class="text-xs font-bold text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded-full">✅ Monitoring Selesai</span>
                        @else
                            <span class="text-xs font-bold text-amber-700 bg-amber-100 px-2 py-0.5 rounded-full">⏳ Belum Selesai</span>
                        @endif
                    </div>
                    <p class="text-sm font-bold text-slate-900">
                        {{ $jumlahDimonitoring }} dari {{ $totalLaporan }} Laporan Selesai Dimonitoring
                    </p>
                    <p class="text-[11px] text-slate-500 mt-1">
                        @if($semuaDimonitoring)
                            Seluruh laporan penggunaan dana telah selesai dimonitoring oleh Admin.
                        @elseif($totalLaporan == 0)
                            Mahasiswa belum menginput laporan penggunaan dana beasiswa.
                        @else
                            Masih ada <span class="font-bold text-slate-700">{{ $totalLaporan - $jumlahDimonitoring }} laporan</span> yang belum dimonitoring pada menu Monitoring.
                        @endif
                    </p>
                </div>
            </div>

            <div class="p-3.5 bg-slate-100/70 rounded-xl text-xs text-slate-600 flex items-start gap-2.5">
                <svg class="w-4 h-4 text-slate-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <div>
                    <strong>Petunjuk:</strong> Form keputusan rekomendasi akan terbuka secara otomatis setelah mahasiswa menginput seluruh penggunaan dananya hingga lunas (Rp {{ number_format($mahasiswa->nominal_beasiswa, 0, ',', '.') }}) dan seluruh laporan penggunaannya telah Anda lakukan monitoring pada menu <strong>Monitoring Penggunaan Beasiswa</strong>.
                </div>
            </div>
        </div>
    </div>
@endif
