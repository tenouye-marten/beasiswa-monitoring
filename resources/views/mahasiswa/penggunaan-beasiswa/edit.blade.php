<x-app-layout>

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">
                    Edit Penggunaan Dana
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Perbarui laporan alokasi penggunaan dana beasiswa Anda.
                </p>
            </div>
            <a href="{{ route('mahasiswa.penggunaan-beasiswa.index') }}" class="px-4 py-2 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded-xl hover:bg-gray-50 transition-colors shadow-sm inline-flex items-center gap-2">
                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <form
                action="{{ route('mahasiswa.penggunaan-beasiswa.update', $penggunaanBeasiswa) }}"
                method="POST"
                enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('mahasiswa.penggunaan-beasiswa._form')
            </form>
        </div>
    </div>

</x-app-layout>