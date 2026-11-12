<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class GuruResultsExport implements
    FromCollection,
    WithHeadings,
    ShouldAutoSize,
    WithStyles,
    WithTitle
{
    protected Collection $results;

    public function __construct(Collection $results)
    {
        $this->results = $results;
    }

    public function collection(): Enumerable
    {
        return $this->results->values()->map(function ($result, $index) {

            $status = '-';

            if ($result->grade_status === 'passed') {
                $status = 'Lulus';
            } elseif ($result->grade_status === 'failed') {
                $status = 'Tidak Lulus';
            } elseif ($result->grade_status === 'pending') {
                $status = 'Menunggu Penilaian';
            } elseif (!empty($result->grade_status)) {
                $status = ucfirst($result->grade_status);
            }

            return [
                $index + 1,
                $result->student_name ?? '-',
                $result->nipd ?? '-',
                $result->class_name ?? '-',
                $result->exam_title ?? '-',
                $result->subject_name ?? '-',
                $result->total_questions ?? 0,
                $result->correct_answers ?? 0,
                $result->wrong_answers ?? 0,
                $result->unanswered ?? 0,
                $result->final_score ?? 0,
                $status,
                $result->rank ?? ($index + 1),
                $result->graded_at ?? $result->created_at ?? '-',
            ];
        });
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Siswa',
            'NIPD',
            'Kelas',
            'Paket Ujian',
            'Mata Pelajaran',
            'Total Soal',
            'Benar',
            'Salah',
            'Tidak Dijawab',
            'Nilai Akhir',
            'Status',
            'Peringkat',
            'Tanggal Ujian',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => [
                        'rgb' => 'FFFFFF',
                    ],
                    'size' => 11,
                ],
                'fill' => [
                    'fillType' => 'solid',
                    'startColor' => [
                        'rgb' => '1E40AF',
                    ],
                ],
                'alignment' => [
                    'horizontal' => 'center',
                    'vertical' => 'center',
                ],
            ],
        ];
    }

    public function title(): string
    {
        return 'Hasil Ujian';
    }
}
