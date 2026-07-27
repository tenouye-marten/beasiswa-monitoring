<div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm sticky top-6 overflow-hidden">
    <div class="border-b border-slate-100 bg-slate-50/50 px-6 py-4">
        <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full bg-indigo-600"></span>
            Form Monitoring & Skor WSM
        </h3>
        <p class="mt-0.5 text-xs text-slate-500">Berikan penilaian skor kesesuaian dan catatan monitoring.</p>
    </div>

    <div class="p-6 space-y-5">
        {{-- Skor Kesesuaian Pemanfaatan Dana --}}
        <div class="space-y-1.5">
            <label for="skor_kesesuaian" class="block text-xs font-semibold text-slate-700">
                Skor Kesesuaian Pemanfaatan Dana (WSM 40%) <span class="text-rose-500">*</span>
            </label>
            <select id="skor_kesesuaian" name="skor_kesesuaian" required
                    class="w-full text-sm rounded-xl border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 bg-slate-50/50">
                <option value="">-- Pilih Skor Kesesuaian (1-5) --</option>
                <option value="5" {{ old('skor_kesesuaian', $penggunaanBeasiswa->skor_kesesuaian) == 5 ? 'selected' : '' }}>5 - Sangat Sesuai Tujuan Beasiswa</option>
                <option value="4" {{ old('skor_kesesuaian', $penggunaanBeasiswa->skor_kesesuaian) == 4 ? 'selected' : '' }}>4 - Sesuai Sebagian Besar</option>
                <option value="3" {{ old('skor_kesesuaian', $penggunaanBeasiswa->skor_kesesuaian) == 3 ? 'selected' : '' }}>3 - Cukup Sesuai</option>
                <option value="2" {{ old('skor_kesesuaian', $penggunaanBeasiswa->skor_kesesuaian) == 2 ? 'selected' : '' }}>2 - Kurang Sesuai</option>
                <option value="1" {{ old('skor_kesesuaian', $penggunaanBeasiswa->skor_kesesuaian) == 1 ? 'selected' : '' }}>1 - Tidak Sesuai (Penyalahgunaan)</option>
            </select>
            <x-input-error :messages="$errors->get('skor_kesesuaian')" class="mt-1" />
        </div>

        {{-- Catatan Monitoring --}}
        <div class="space-y-1.5">
            <label for="catatan_monitoring" class="block text-xs font-semibold text-slate-700">Catatan Monitoring Evaluator</label>
            <textarea id="catatan_monitoring" name="catatan_monitoring" rows="4"
                      class="w-full text-sm rounded-xl border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 bg-slate-50/50 focus:bg-white"
                      placeholder="Tuliskan apresiasi, feedback, atau masukan untuk mahasiswa...">{{ old('catatan_monitoring', $penggunaanBeasiswa->catatan_monitoring) }}</textarea>
            <x-input-error :messages="$errors->get('catatan_monitoring')" class="mt-1" />
        </div>

        {{-- Peringatan --}}
        <div class="space-y-1.5">
            <label for="peringatan" class="block text-xs font-semibold text-rose-700">Peringatan Administrasi (Jika Ada)</label>
            <textarea id="peringatan" name="peringatan" rows="3"
                      class="w-full text-sm rounded-xl border-rose-200 focus:border-rose-500 focus:ring-rose-500 bg-rose-50/30"
                      placeholder="Tuliskan teguran atau peringatan jika penggunaan tidak sesuai...">{{ old('peringatan', $penggunaanBeasiswa->peringatan) }}</textarea>
            <x-input-error :messages="$errors->get('peringatan')" class="mt-1" />
        </div>

        {{-- Informasi Monitoring Terakhir --}}
        @if($penggunaanBeasiswa->tanggal_monitoring)
            <div class="rounded-xl border border-emerald-200 bg-emerald-50/40 p-4 text-xs text-slate-700 space-y-1">
                <p class="font-bold text-emerald-800">Riwayat Monitoring Terakhir:</p>
                <p><strong>Evaluator:</strong> {{ optional($penggunaanBeasiswa->petugas)->name }}</p>
                <p><strong>Waktu:</strong> {{ $penggunaanBeasiswa->tanggal_monitoring->format('d M Y, H:i') }} WIT</p>
            </div>
        @endif

        {{-- Tombol --}}
        <div class="flex items-center justify-end gap-3 pt-2 border-t border-slate-100">
            <a href="{{ route('monitoring.penggunaan-beasiswa.show', $penggunaanBeasiswa) }}" 
               class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium rounded-xl transition-colors">
                Batal
            </a>
            <button type="submit" 
                    class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl shadow-sm transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Simpan Hasil Monitoring
            </button>
        </div>
    </div>
</div>