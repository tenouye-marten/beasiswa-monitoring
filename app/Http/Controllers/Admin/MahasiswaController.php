<?php

namespace App\Http\Controllers\Admin;

use App\Exports\MahasiswaTemplateExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMahasiswaRequest;
use App\Http\Requests\UpdateMahasiswaRequest;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\ImportLog;

use Maatwebsite\Excel\Facades\Excel;
use App\Imports\MahasiswaImport;

class MahasiswaController extends Controller
{
    /**
     * Menampilkan daftar mahasiswa.
     */
   public function index(Request $request)
{
    $query = Mahasiswa::with('user');

    /*
    |--------------------------------------------------------------------------
    | Pencarian
    |--------------------------------------------------------------------------
    */
    if ($request->filled('search')) {

        $search = $request->search;

        $query->where(function ($q) use ($search) {

            $q->where('nama', 'like', "%{$search}%")
                ->orWhere('nim', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('perguruan_tinggi', 'like', "%{$search}%")
                ->orWhere('program_studi', 'like', "%{$search}%")
                ->orWhere('jenis_beasiswa', 'like', "%{$search}%");

        });
    }

    /*
    |--------------------------------------------------------------------------
    | Filter Tahun
    |--------------------------------------------------------------------------
    */
    if ($request->filled('tahun')) {
        $query->where('tahun', $request->tahun);
    }

    /*
    |--------------------------------------------------------------------------
    | Filter Kategori (Penerima Baru)
    |--------------------------------------------------------------------------
    */
    if ($request->filled('kategori')) {
        if ($request->kategori === 'Penerima Baru') {
            $query->where('rekomendasi_admin', 'Direkomendasikan');
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Filter Jenis Beasiswa
    |--------------------------------------------------------------------------
    */
    if ($request->filled('jenis_beasiswa')) {

        $query->where('jenis_beasiswa', $request->jenis_beasiswa);

    }

    /*
    |--------------------------------------------------------------------------
    | Filter Status
    |--------------------------------------------------------------------------
    */
    if ($request->filled('status')) {

        $query->where('status', $request->status);

    }

    /*
    |--------------------------------------------------------------------------
    | Data Mahasiswa
    |--------------------------------------------------------------------------
    */
    $mahasiswas = $query
        ->latest()
        ->paginate(10)
        ->withQueryString();

    /*
    |--------------------------------------------------------------------------
    | Dropdown Tahun
    |--------------------------------------------------------------------------
    */
    $tahuns = Mahasiswa::select('tahun')
        ->distinct()
        ->orderByDesc('tahun')
        ->pluck('tahun');

    /*
    |--------------------------------------------------------------------------
    | Statistik Dashboard
    |--------------------------------------------------------------------------
    */
    $totalMahasiswa = Mahasiswa::count();

    $totalAktif = Mahasiswa::where('status', 'Aktif')->count();

    $totalNonaktif = Mahasiswa::where('status', 'Nonaktif')->count();

    $totalDana = Mahasiswa::sum('nominal_beasiswa');

    return view('admin.mahasiswa.index', compact(
        'mahasiswas',
        'tahuns',
        'totalMahasiswa',
        'totalAktif',
        'totalNonaktif',
        'totalDana'
    ));
}

    /**
     * Form tambah mahasiswa.
     */
    public function create()
    {
        return view('admin.mahasiswa.create');
    }

    /**
     * Simpan data mahasiswa baru.
     */
    public function store(StoreMahasiswaRequest $request)
    {
        DB::beginTransaction();

        try {
            // Buat akun user mahasiswa
            $user = User::firstOrCreate(
                ['email' => $request->email],
                [
                    'name' => $request->nama,
                    'password' => Hash::make('password'),
                ]
            );

            if (!$user->hasRole('mahasiswa')) {
                $user->assignRole('mahasiswa');
            }

            // Simpan data mahasiswa
            Mahasiswa::create([
                'user_id' => $user->id,
                'nama' => $request->nama,
                'nim' => $request->nim,
                'email' => $request->email,
                'no_hp' => $request->no_hp,
                'perguruan_tinggi' => $request->perguruan_tinggi,
                'program_studi' => $request->program_studi,
                'jenis_beasiswa' => $request->jenis_beasiswa,
                'tahun' => $request->tahun,
                'semester' => $request->semester,
                'nominal_beasiswa' => $request->nominal_beasiswa,
                'status' => $request->status,
            ]);

            DB::commit();

            return redirect()
                ->route('admin.mahasiswa.index')
                ->with('success', 'Data mahasiswa berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()
                ->withInput()
                ->withErrors(['error' => 'Gagal menambahkan mahasiswa: ' . $e->getMessage()]);
        }
    }

    /**
     * Halaman import Excel.
     */
    public function import()
    {
        return view('admin.mahasiswa.import');
    }

    /**
     * Proses import Excel.
     */
  public function storeImport(Request $request)
{
    $request->validate([

        'file'=>'required|mimes:xlsx,xls'

    ]);

    $import = new MahasiswaImport();

    DB::beginTransaction();

    try{

        Excel::import(
            $import,
            $request->file('file')
        );

        ImportLog::create([

            'user_id'=>auth()->id(),

            'nama_file'=>$request->file('file')->getClientOriginalName(),

            'total_data'=>$import->berhasil+$import->duplikat,

            'berhasil'=>$import->berhasil,

            'duplikat'=>$import->duplikat,

            'gagal'=>count($import->failures()),

            'tanggal_import'=>now()

        ]);

        DB::commit();

        return redirect()
            ->route('admin.mahasiswa.index')
            ->with(
                'success',
                "Import selesai.
                Berhasil : {$import->berhasil},
                Duplikat : {$import->duplikat},
                Gagal : ".count($import->failures())
            );

    }catch(\Exception $e){

        DB::rollBack();

        return back()->withErrors([

            'file'=>$e->getMessage()

        ]);

    }

}

    /**
     * Detail mahasiswa.
     */
    public function show(Mahasiswa $mahasiswa)
    {
        return view('admin.mahasiswa.show', compact('mahasiswa'));
    }

    /**
     * Form edit.
     */
    public function edit(Mahasiswa $mahasiswa)
    {
        return view('admin.mahasiswa.edit', compact('mahasiswa'));
    }

    /**
     * Update data.
     */
  public function update(
    UpdateMahasiswaRequest $request,
    Mahasiswa $mahasiswa
)
{
    $mahasiswa->update([

        'email' => $request->email,

        'no_hp' => $request->no_hp,

        'status' => $request->status,

    ]);

    if ($mahasiswa->user) {

        $mahasiswa->user->update([

            'email' => $request->email,

        ]);

    }

    return redirect()
        ->route('admin.mahasiswa.index')
        ->with(
            'success',
            'Data mahasiswa berhasil diperbarui.'
        );
}

    /**
     * Hapus data.
     */
   public function destroy(Mahasiswa $mahasiswa)
{
    // Hapus akun user jika ada
    if ($mahasiswa->user) {
        $mahasiswa->user->delete();
    }

    // Hapus data mahasiswa
    $mahasiswa->delete();

    return redirect()
        ->route('admin.mahasiswa.index')
        ->with('success', 'Data mahasiswa berhasil dihapus.');
}


public function downloadTemplate()
{
    return Excel::download(
        new MahasiswaTemplateExport(),
        'Template-Import-Mahasiswa.xlsx'
    );
}


public function riwayatImport()
{
    $logs = ImportLog::latest()->paginate(10);

    return view(
        'admin.mahasiswa.riwayat-import',
        compact('logs')
    );
}

    /**
     * Update rekomendasi Admin Dinas.
     */
    public function updateRekomendasi(Request $request, Mahasiswa $mahasiswa)
    {
        $request->validate([
            'rekomendasi_admin' => 'required|in:Direkomendasikan,Tidak Direkomendasikan',
            'nominal_beasiswa' => 'nullable|numeric|min:0',
        ]);

        $totalDigunakan = $mahasiswa->penggunaanBeasiswas()->sum('nominal');
        $totalLaporan = $mahasiswa->penggunaanBeasiswas()->count();
        $jumlahDimonitoring = $mahasiswa->penggunaanBeasiswas()->whereNotNull('tanggal_monitoring')->count();

        $danaHabis = ($mahasiswa->nominal_beasiswa > 0) && ($totalDigunakan >= $mahasiswa->nominal_beasiswa);
        $semuaDimonitoring = ($totalLaporan > 0) && ($jumlahDimonitoring === $totalLaporan);

        if ((!$danaHabis || !$semuaDimonitoring) && is_null($mahasiswa->rekomendasi_admin)) {
            return back()->withErrors(['error' => 'Rekomendasi belum dapat disimpan. Seluruh alokasi dana harus habis terpakai dan seluruh laporan harus selesai dimonitoring terlebih dahulu pada menu Monitoring.']);
        }

        $rekomendasiLama = $mahasiswa->rekomendasi_admin;
        $rekomendasiBaru = $request->rekomendasi_admin;

        $updateData = ['rekomendasi_admin' => $rekomendasiBaru];

        if ($request->filled('nominal_beasiswa')) {
            $updateData['nominal_beasiswa'] = $request->nominal_beasiswa;
        }

        // Jika baru saja diubah menjadi Direkomendasikan, maka lanjut tahap/semester
        if ($rekomendasiBaru === 'Direkomendasikan' && $rekomendasiLama !== 'Direkomendasikan') {
            $updateData['semester'] = is_numeric($mahasiswa->semester) ? ((int)$mahasiswa->semester + 1) : $mahasiswa->semester;
            $updateData['tahun'] = is_numeric($mahasiswa->tahun) ? ((int)$mahasiswa->tahun + 1) : $mahasiswa->tahun;
            $updateData['status'] = 'Aktif';
            
            if (!$request->filled('nominal_beasiswa')) {
                $updateData['nominal_beasiswa'] = 0;
            }
            
            // Reset data akademik & berkas semester berjalan agar mahasiswa wajib mengunggah ulang untuk tahap baru
            $updateData['ipk'] = null;
            $updateData['persentase_kehadiran'] = null;
            $updateData['file_krs'] = null;
            $updateData['file_khs'] = null;
            $updateData['file_surat_aktif'] = null;
            $updateData['file_bukti_pembayaran'] = null;
        } 
        // Jika Tidak Direkomendasikan, beasiswa dihentikan (Nonaktif)
        elseif ($rekomendasiBaru === 'Tidak Direkomendasikan') {
            $updateData['status'] = 'Nonaktif';
        }

        $mahasiswa->update($updateData);

        $pesan = 'Keputusan rekomendasi berhasil disimpan.';
        if (isset($updateData['semester'])) {
            $pesan .= ' Mahasiswa otomatis dipromosikan ke tahap berikutnya (Tahun ' . $updateData['tahun'] . ' / Semester ' . $updateData['semester'] . ').';
            if (($updateData['nominal_beasiswa'] ?? $mahasiswa->nominal_beasiswa) == 0) {
                $pesan .= ' Silakan masukkan nominal alokasi beasiswa tahap baru.';
            }
        } elseif ($rekomendasiBaru === 'Tidak Direkomendasikan') {
            $pesan .= ' Status mahasiswa dinonaktifkan (beasiswa dihentikan).';
        }

        return back()->with('success', $pesan);
    }
}