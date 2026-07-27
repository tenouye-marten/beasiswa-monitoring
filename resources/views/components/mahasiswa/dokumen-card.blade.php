@props(['mahasiswa', 'title' => '📄 Status Dokumen Persyaratan'])

<div {{ $attributes->merge(['class' => 'bg-white rounded-xl border shadow-sm']) }}>
    <div class="border-b px-6 py-4">
        <h3 class="font-semibold text-lg">
            {{ $title }}
        </h3>
    </div>
    @php
        $dokumenList = [
            'file_krs' => 'KRS (Kartu Rencana Studi)',
            'file_surat_aktif' => 'Surat Keterangan Aktif Kuliah',
            'file_ktp' => 'KTP (Kartu Tanda Penduduk)',
            'file_ktm' => 'KTM (Kartu Tanda Mahasiswa)',
            'file_khs' => 'KHS (Kartu Hasil Studi)',
            'file_bukti_pembayaran' => 'Bukti Pembayaran',
            'file_surat_pernyataan' => 'Surat Pernyataan',
        ];
    @endphp
    <div class="p-6 grid md:grid-cols-2 lg:grid-cols-4 gap-4" x-data>
        @foreach($dokumenList as $field => $label)
            <div class="flex flex-col items-start p-3 rounded-lg border bg-gray-50/50">
                <span class="text-xs font-medium text-gray-700 mb-2">{{ $label }}</span>
                @if($mahasiswa->$field)
                    <button type="button"
                        @click.prevent="$dispatch('open-document-viewer', { url: '{{ asset('storage/' . $mahasiswa->$field) }}', title: '{{ $label }} - {{ $mahasiswa->nama }}' })" 
                        class="px-2.5 py-1 text-xs font-semibold bg-indigo-50 text-indigo-700 rounded-lg hover:bg-indigo-100 transition">
                        Lihat Dokumen
                    </button>
                @else
                    <span class="px-2.5 py-1 text-xs font-medium bg-red-50 text-red-600 rounded-lg">
                        Belum Ada
                    </span>
                @endif
            </div>
        @endforeach
    </div>
</div>
