<?php

namespace App\Exports;

use App\Models\Dinas;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DinasRecordExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function collection()
    {
        $query = Dinas::onlyTrashed();

        // Filter by project
        if ($this->request->filled('project')) {
            $query->where('project', 'like', '%' . $this->request->project . '%');
        }

        // Filter by date range
        if ($this->request->filled('start_date')) {
            $query->whereDate('tanggal_berangkat', '>=', $this->request->start_date);
        }
        if ($this->request->filled('end_date')) {
            $query->whereDate('tanggal_pulang', '<=', $this->request->end_date);
        }

        return $query->with('employee')->get();
    }

    public function headings(): array
    {
        return [
            'Nama Pegawai',
            'NIP',
            'Departemen',
            'Project',
            'Tujuan Dinas',
            'Tanggal Berangkat',
            'Tanggal Pulang',
            'Realisasi Biaya',
            'Deskripsi Dinas',
        ];
    }

    public function map($dinas): array
    {
        return [
            $dinas->employee->full_name ?? '-',
            $dinas->employee->employee_id ?? '-',
            $dinas->employee->department ?? '-',
            $dinas->project ?? '-',
            $dinas->tujuan_dinas,
            \Carbon\Carbon::parse($dinas->tanggal_berangkat)->format('d M Y'),
            \Carbon\Carbon::parse($dinas->tanggal_pulang)->format('d M Y'),
            'Rp ' . number_format($dinas->realisasi_biaya ?? 0, 0, ',', '.'),
            $dinas->deskripsi_dinas ?? '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]], // Header bold
        ];
    }
}
