<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class PenerimaBeasiswaBaruController extends Controller
{
    /**
     * Menampilkan daftar mahasiswa penerima beasiswa baru (yang telah direkomendasikan).
     */
    public function index(Request $request)
    {
        $query = Mahasiswa::with('user')
            ->where('rekomendasi_admin', 'Direkomendasikan');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nim', 'like', "%{$search}%")
                  ->orWhere('perguruan_tinggi', 'like', "%{$search}%");
            });
        }

        $mahasiswas = $query->latest()->paginate(10)->withQueryString();

        return view('admin.penerima-beasiswa-baru.index', compact('mahasiswas'));
    }
}
