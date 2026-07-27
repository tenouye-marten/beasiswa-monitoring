@props(['mahasiswa', 'title' => '📊 Penilaian & Rekomendasi Kelayakan (Weighted Sum Method)'])

<div {{ $attributes->merge(['class' => 'bg-white rounded-xl border shadow-sm']) }}>
    <div class="border-b px-6 py-4 flex flex-col md:flex-row md:items-center justify-between gap-3">
        <h3 class="font-semibold text-lg">
            {{ $title }}
        </h3>
        @php
            $statusClass = match($mahasiswa->status_rekomendasi) {
                'Sangat Direkomendasikan' => 'bg-green-100 text-green-800 border-green-300',
                'Direkomendasikan' => 'bg-blue-100 text-blue-800 border-blue-300',
                default => 'bg-red-100 text-red-800 border-red-300',
            };
        @endphp
        <span class="px-3 py-1 rounded-full text-xs font-bold border {{ $statusClass }}">
            {{ $mahasiswa->status_rekomendasi }} ({{ $mahasiswa->persentase_kelayakan }}%)
        </span>
    </div>

    <div class="p-6 grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="p-4 rounded-xl border bg-gray-50">
            <p class="text-xs text-gray-500 font-semibold">1. Indikator Akademik (40%)</p>
            <p class="text-lg font-bold text-gray-900 mt-1">Skor {{ $mahasiswa->skor_akademik }} <span class="text-xs font-normal text-gray-500">/ 5</span></p>
            <p class="text-xs text-gray-600 mt-1">IPK: {{ $mahasiswa->ipk ?? 'Belum diisi' }}</p>
        </div>
        <div class="p-4 rounded-xl border bg-gray-50">
            <p class="text-xs text-gray-500 font-semibold">2. Kehadiran & Aktivitas (10%)</p>
            <p class="text-lg font-bold text-gray-900 mt-1">Skor {{ $mahasiswa->skor_kehadiran }} <span class="text-xs font-normal text-gray-500">/ 5</span></p>
            <p class="text-xs text-gray-600 mt-1">{{ $mahasiswa->persentase_kehadiran ? $mahasiswa->persentase_kehadiran.'%' : 'Belum diisi' }}</p>
        </div>
        <div class="p-4 rounded-xl border bg-gray-50">
            <p class="text-xs text-gray-500 font-semibold">3. Pemanfaatan Dana (40%)</p>
            <p class="text-lg font-bold text-gray-900 mt-1">Skor {{ $mahasiswa->skor_pemanfaatan }} <span class="text-xs font-normal text-gray-500">/ 5</span></p>
            <p class="text-xs text-gray-600 mt-1">{{ $mahasiswa->penggunaanBeasiswas()->count() }} Laporan</p>
        </div>
        <div class="p-4 rounded-xl border bg-gray-50">
            <p class="text-xs text-gray-500 font-semibold">4. Administrasi (10%)</p>
            <p class="text-lg font-bold text-gray-900 mt-1">Skor {{ $mahasiswa->skor_administrasi }} <span class="text-xs font-normal text-gray-500">/ 5</span></p>
            <p class="text-xs text-gray-600 mt-1">{{ $mahasiswa->jumlah_dokumen_terunggah }}/7 Berkas</p>
        </div>
    </div>
</div>
