<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-slate-900">
                    Monitoring Penggunaan Dana Beasiswa
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Monitoring laporan penggunaan dana mahasiswa
                </p>
            </div>
            <a href="{{ route('monitoring.penggunaan-beasiswa.index') }}"
               class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium rounded-xl transition-colors">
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
                    <div class="lg:col-span-2 space-y-6">
                        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
                            <h3 class="text-base font-bold text-slate-900 mb-4">Profil Mahasiswa</h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="bg-slate-50/50 p-4 rounded-xl border border-slate-200/80">
                                    <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Nama Lengkap</p>
                                    <p class="mt-1 font-bold text-slate-900 text-sm">{{ $penggunaanBeasiswa->mahasiswa->nama }}</p>
                                </div>
                                <div class="bg-slate-50/50 p-4 rounded-xl border border-slate-200/80">
                                    <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">NIM</p>
                                    <p class="mt-1 font-bold text-slate-900 text-sm font-mono">{{ $penggunaanBeasiswa->mahasiswa->nim }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div>
                        @include('monitoring.penggunaan-beasiswa._form')
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>