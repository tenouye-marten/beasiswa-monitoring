<?php

namespace App\Http\Controllers\Kepala;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Models\PenggunaanBeasiswa;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $tahuns = Mahasiswa::select('tahun')
            ->distinct()
            ->orderByDesc('tahun')
            ->pluck('tahun');

        $tahun = $request->tahun ?? Mahasiswa::max('tahun');

        $mahasiswa = Mahasiswa::where('tahun', $tahun);

        $totalMahasiswa = (clone $mahasiswa)->count();

        $totalDana = (clone $mahasiswa)->sum('nominal_beasiswa');

        $penggunaan = PenggunaanBeasiswa::with([
                'mahasiswa',
                'kategori',
                'petugas'
            ])
            ->whereHas('mahasiswa', function ($q) use ($tahun) {
                $q->where('tahun', $tahun);
            });

        $totalPenggunaan = (clone $penggunaan)->count();

        $totalDigunakan = (clone $penggunaan)->sum('nominal');

        $sisaDana = $totalDana - $totalDigunakan;

        $sudahMonitoring = (clone $penggunaan)
            ->whereNotNull('tanggal_monitoring')
            ->count();

        $belumMonitoring = (clone $penggunaan)
            ->whereNull('tanggal_monitoring')
            ->count();

        $sudahDimonitor = $sudahMonitoring;
        $belumDimonitor = $belumMonitoring;

        // Status Rekomendasi
        $direkomendasikanCount = (clone $mahasiswa)
            ->where('rekomendasi_admin', 'Direkomendasikan')
            ->count();

        $tidakDirekomendasikanCount = (clone $mahasiswa)
            ->where('rekomendasi_admin', 'Tidak Direkomendasikan')
            ->count();

        $belumDiputuskanCount = (clone $mahasiswa)
            ->whereNull('rekomendasi_admin')
            ->count();

        $penggunaanTerbaru = (clone $penggunaan)
            ->latest('tanggal')
            ->take(5)
            ->get();

        return view('kepala.dashboard', compact(
            'tahun',
            'tahuns',
            'totalMahasiswa',
            'totalDana',
            'totalPenggunaan',
            'totalDigunakan',
            'sisaDana',
            'sudahMonitoring',
            'belumMonitoring',
            'sudahDimonitor',
            'belumDimonitor',
            'direkomendasikanCount',
            'tidakDirekomendasikanCount',
            'belumDiputuskanCount',
            'penggunaanTerbaru'
        ));
    }
}