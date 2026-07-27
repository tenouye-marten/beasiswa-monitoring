<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMahasiswaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->hasRole('admin');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'nim' => ['required', 'string', 'max:50', 'unique:penerima_beasiswas,nim'],
            'email' => ['required', 'email', 'max:255', 'unique:penerima_beasiswas,email'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'perguruan_tinggi' => ['required', 'string', 'max:255'],
            'program_studi' => ['required', 'string', 'max:255'],
            'jenis_beasiswa' => ['required', 'string', 'max:255'],
            'tahun' => ['required', 'integer', 'min:2000', 'max:2100'],
            'semester' => ['required', 'integer', 'min:1', 'max:14'],
            'nominal_beasiswa' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:Aktif,Nonaktif'],
        ];
    }

    /**
     * Custom attribute names for validation errors.
     */
    public function attributes(): array
    {
        return [
            'nama' => 'Nama Mahasiswa',
            'nim' => 'NIM',
            'email' => 'Email',
            'no_hp' => 'Nomor HP',
            'perguruan_tinggi' => 'Perguruan Tinggi',
            'program_studi' => 'Program Studi',
            'jenis_beasiswa' => 'Jenis Beasiswa',
            'tahun' => 'Tahun',
            'semester' => 'Semester',
            'nominal_beasiswa' => 'Nominal Beasiswa',
            'status' => 'Status',
        ];
    }
}
