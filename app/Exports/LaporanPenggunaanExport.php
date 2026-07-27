<?php

namespace App\Exports;

use App\Models\Mahasiswa;
use App\Models\PenggunaanBeasiswa;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class LaporanPenggunaanExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    WithStyles,
    WithAutoSize,
    WithColumnFormatting,
    WithTitle
{
    protected $request;
    private int $rowNumber = 0;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function title(): string
    {
        return 'Laporan Penggunaan Dana';
    }

    public function collection()
    {
        $tahun = $this->request->tahun ?? Mahasiswa::max('tahun');

        $laporans = PenggunaanBeasiswa::with([
                'mahasiswa',
                'kategori',
                'petugas'
            ])
            ->whereHas('mahasiswa', function ($q) use ($tahun) {
                $q->where('tahun', $tahun);

                if ($this->request->perguruan_tinggi) {
                    $q->where('perguruan_tinggi', $this->request->perguruan_tinggi);
                }

                if ($this->request->jenis_beasiswa) {
                    $q->where('jenis_beasiswa', $this->request->jenis_beasiswa);
                }

                if ($this->request->search) {
                    $q->where(function ($query) {
                        $query->where('nama', 'like', "%{$this->request->search}%")
                              ->orWhere('nim', 'like', "%{$this->request->search}%");
                    });
                }
            });

        if ($this->request->kategori) {
            $laporans->where('kategori_penggunaan_id', $this->request->kategori);
        }

        return $laporans->latest('tanggal')->get();
    }

    public function map($item): array
    {
        $this->rowNumber++;

        return [
            $this->rowNumber,
            $item->mahasiswa->nama ?? '-',
            $item->mahasiswa->nim ?? '-',
            $item->mahasiswa->perguruan_tinggi ?? '-',
            $item->mahasiswa->program_studi ?? '-',
            $item->mahasiswa->jenis_beasiswa ?? '-',
            $item->mahasiswa->tahun ?? '-',
            $item->kategori->nama ?? '-',
            $item->judul ?? '-',
            $item->tanggal ? $item->tanggal->format('d/m/Y') : '-',
            (float) $item->nominal,
            $item->tanggal_monitoring ? 'Sudah Dimonitor' : 'Belum Dimonitor',
            $item->catatan_monitoring ?? '-',
            optional($item->petugas)->name ?? '-',
        ];
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Mahasiswa',
            'NIM',
            'Perguruan Tinggi',
            'Program Studi',
            'Jenis Beasiswa',
            'Tahun Angkatan',
            'Kategori Penggunaan',
            'Judul Pengeluaran',
            'Tanggal',
            'Nominal (Rp)',
            'Status Monitoring',
            'Catatan Monitoring',
            'Dimonitor Oleh',
        ];
    }

    public function columnFormats(): array
    {
        return [
            'K' => '#,##0',
            'J' => NumberFormat::FORMAT_DATE_DDMMYYYY,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $highestRow = $sheet->getHighestRow();

        // Style Header Row
        $sheet->getStyle('A1:N1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 11,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '1F4E78'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        $sheet->getRowDimension(1)->setRowHeight(28);

        if ($highestRow > 1) {
            // Apply borders to all data cells
            $sheet->getStyle('A1:N' . $highestRow)->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => 'CBD5E1'],
                    ],
                ],
            ]);

            // Text alignments
            $sheet->getStyle('A2:A' . $highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('C2:C' . $highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('G2:G' . $highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('J2:J' . $highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('K2:K' . $highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle('L2:L' . $highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }

        return [];
    }
}