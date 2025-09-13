<?php

namespace App\Exports;

use App\Models\Member;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class MemberExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function __construct(private array $filters) {}
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Member::joinStatusMax()
            ->where($this->filters)
            ->orderBy('komisariat', 'asc')
            ->orderBy('kelompok', 'asc')
            ->orderBy('status_max', 'asc')
            ->orderBy('id', 'desc')
            ->get();
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('1')->applyFromArray(['font' => ['bold' => true]]);
        $sheet->getStyle('E')->getNumberFormat()->setFormatCode("dd mmmm yyyy"); //tgl_lahir
    }
    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'ID',
            'Nama',
            'NIK',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Jalan',
            'RT',
            'RW',
            'Desa',
            'Kecamatan',
            'Kabupaten',
            'Provinsi',
            'Kode Pos',
            'Alamat Lengkap',
            'No HP',
            'Email',
            'Keanggotaan',
            'Tahun Berhenti',
            'Wilayah',
            'Komisariat',
            'Kelompok',
            'Status'
        ];
    }

    /**
     * @param mixed $row
     * @return array
     */
    public function map($row): array
    {
        return [
            $row->id,
            $row->nama,
            $row->nik ? "'" . $row->nik : '',
            $row->tmp_lahir,
            $row->tgl_lahir ? (Date::dateTimeToExcel(new \DateTime($row->tgl_lahir))) : null,
            $row->jl,
            $row->rt,
            $row->rw,
            $row->desa,
            $row->kecamatan,
            $row->kabupaten,
            $row->provinsi,
            $row->kode_pos,
            $row->alamat_lengkap,
            $row->no_hp ? "'" . $row->no_hp : '',
            $row->email,
            $row->keanggotaan,
            $row->th_berhenti,
            $row->wilayah,
            $row->komisariat,
            $row->kelompok,
            $row->status_max
        ];
    }
}
