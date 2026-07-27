<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mahasiswa extends Model
{
    protected $table = 'penerima_beasiswas';

    protected $fillable = [
        'user_id',
        'nama',
        'nim',
        'email',
        'no_hp',
        'perguruan_tinggi',
        'program_studi',
        'jenis_beasiswa',
        'tahun',
        'semester',
        'nominal_beasiswa',
        'status',
        'ipk',
        'persentase_kehadiran',
        'file_krs',
        'file_surat_aktif',
        'file_ktp',
        'file_ktm',
        'file_khs',
        'file_bukti_pembayaran',
        'file_surat_pernyataan',
        'rekomendasi_admin',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi penggunaan dana.
     */
    public function penggunaanBeasiswas()
    {
        return $this->hasMany(
            PenggunaanBeasiswa::class,
            'mahasiswa_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Perhitungan Weighted Sum Method (WSM) & Kriteria
    |--------------------------------------------------------------------------
    */

    /**
     * Kriteria 1: Indikator Akademik (Bobot 40%)
     */
    public function getSkorAkademikAttribute(): int
    {
        $ipk = (float) $this->ipk;

        if ($ipk >= 3.00) return 5;
        if ($ipk >= 2.50) return 4;
        if ($ipk >= 2.25) return 3;
        if ($ipk >= 2.00) return 2;
        return 1;
    }

    /**
     * Kriteria 2: Kehadiran & Aktivitas Kuliah (Bobot 10%)
     */
    public function getSkorKehadiranAttribute(): int
    {
        $kehadiran = (float) $this->persentase_kehadiran;

        if ($kehadiran >= 95) return 5;
        if ($kehadiran >= 85) return 4;
        if ($kehadiran >= 75) return 3;
        if ($kehadiran >= 65) return 2;
        return 1;
    }

    /**
     * Kriteria 3: Pemanfaatan Dana Beasiswa (Bobot 40%)
     */
    public function getSkorPemanfaatanAttribute(): int
    {
        // Menghitung rata-rata skor kesesuaian dari admin
        $rataRata = $this->penggunaanBeasiswas()->avg('skor_kesesuaian');

        if (is_null($rataRata)) {
            return 1; // Default skor terendah jika belum ada penilaian
        }

        return (int) round($rataRata);
    }

    /**
     * Hitung jumlah dokumen yang terunggah (dari 7 dokumen wajib)
     */
    public function getJumlahDokumenTerunggahAttribute(): int
    {
        $dokumen = [
            $this->file_krs,
            $this->file_surat_aktif,
            $this->file_ktp,
            $this->file_ktm,
            $this->file_khs,
            $this->file_bukti_pembayaran,
            $this->file_surat_pernyataan,
        ];

        return count(array_filter($dokumen, fn($file) => !empty($file)));
    }

    /**
     * Kriteria 4: Kelengkapan Administrasi (Bobot 10%)
     */
    public function getSkorAdministrasiAttribute(): int
    {
        $jumlah = $this->jumlah_dokumen_terunggah;

        if ($jumlah === 7) return 5;
        if ($jumlah >= 4) return 3;
        return 1;
    }

    /**
     * Total Skor Weighted Sum Method (WSM)
     * Skor Max = 5.0
     */
    public function getWsmScoreAttribute(): float
    {
        $skorAkademik = $this->skor_akademik;
        $skorKehadiran = $this->skor_kehadiran;
        $skorPemanfaatan = $this->skor_pemanfaatan;
        $skorAdministrasi = $this->skor_administrasi;

        return (0.40 * $skorAkademik) + (0.10 * $skorKehadiran) + (0.40 * $skorPemanfaatan) + (0.10 * $skorAdministrasi);
    }

    /**
     * Persentase Kelayakan (%)
     */
    public function getPersentaseKelayakanAttribute(): float
    {
        return round(($this->wsm_score / 5.0) * 100, 1);
    }

    /**
     * Status Rekomendasi
     */
    public function getStatusRekomendasiAttribute(): string
    {
        $persentase = $this->persentase_kelayakan;

        if ($persentase >= 80) return 'Sangat Direkomendasikan';
        if ($persentase >= 60) return 'Direkomendasikan';
        return 'Perlu Evaluasi';
    }

    /**
     * Pengecekan apakah profil dan dokumen mahasiswa sudah lengkap
     */
    public function isProfileComplete(): bool
    {
        return !is_null($this->ipk)
            && !is_null($this->persentase_kehadiran)
            && $this->jumlah_dokumen_terunggah === 7;
    }


}