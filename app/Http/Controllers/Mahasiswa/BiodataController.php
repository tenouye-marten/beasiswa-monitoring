<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BiodataController extends Controller
{
    /**
     * Tampilkan form biodata & unggah dokumen.
     */
    public function index()
    {
        $mahasiswa = Auth::user()->mahasiswa;

        return view('mahasiswa.biodata.index', compact('mahasiswa'));
    }

    /**
     * Perbarui data akademik & unggah dokumen.
     */
    public function update(Request $request)
    {
        $mahasiswa = Auth::user()->mahasiswa;

        $request->validate([
            'ipk' => ['required', 'numeric', 'between:0,4.00'],
            'persentase_prestasi' => ['required', 'numeric', 'between:0,100'],
            'file_krs' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'file_surat_aktif' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'file_ktp' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'file_ktm' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'file_khs' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'file_bukti_pembayaran' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'file_surat_pernyataan' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ], [
            'ipk.required' => 'Nilai IPK wajib diisi.',
            'ipk.between' => 'IPK harus di rentang 0.00 - 4.00.',
            'persentase_prestasi.required' => 'Nilai Prestasi Siswa wajib diisi.',
            'persentase_prestasi.between' => 'Nilai Prestasi Siswa harus di rentang 0 - 100.',
            '*.mimes' => 'Format file harus berupa PDF, JPG, JPEG, atau PNG.',
            '*.max' => 'Ukuran file maksimal 5 MB.',
        ]);

        $data = [
            'ipk' => $request->ipk,
            'persentase_prestasi' => $request->persentase_prestasi,
        ];

        // Daftar 7 dokumen
        $dokumenFields = [
            'file_krs',
            'file_surat_aktif',
            'file_ktp',
            'file_ktm',
            'file_khs',
            'file_bukti_pembayaran',
            'file_surat_pernyataan',
        ];

        foreach ($dokumenFields as $field) {
            if ($request->hasFile($field)) {
                // Hapus berkas lama jika ada
                if ($mahasiswa->$field && Storage::disk('public')->exists($mahasiswa->$field)) {
                    Storage::disk('public')->delete($mahasiswa->$field);
                }

                // Simpan berkas baru
                $path = $request->file($field)->store('dokumen_mahasiswa', 'public');
                $data[$field] = $path;
            }
        }

        $mahasiswa->update($data);

        return redirect()
            ->route('mahasiswa.biodata.index')
            ->with('success', 'Data akademik & dokumen persyaratan berhasil diperbarui.');
    }
}
