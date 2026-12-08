<?php

namespace App\Exports;

use App\Services\QuizResultQueryService;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class QuizResultsExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping, WithStyles
{
    private int $rowNumber = 0;

    /**
     * @param  array<string, mixed>  $filters
     */
    public function __construct(
        private readonly array $filters = []
    ) {}

    public function collection(): Collection
    {
        return app(QuizResultQueryService::class)
            ->buildQuery($this->filters, applySorting: true)
            ->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Siswa',
            'Email',
            'Kelas',
            'Bab',
            'Judul Kuis',
            'Nilai',
            'Waktu Mulai',
            'Waktu Selesai',
        ];
    }

    /**
     * @param  \App\Models\Attempt  $attempt
     */
    public function map($attempt): array
    {
        $this->rowNumber++;

        return [
            $this->rowNumber,
            $attempt->user?->name ?? '-',
            $attempt->user?->email ?? '-',
            $attempt->user?->schoolClass?->name ?? '-',
            $attempt->quiz?->chapter ? "Bab {$attempt->quiz->chapter->order}: {$attempt->quiz->chapter->title}" : '-',
            $attempt->quiz?->title ?? '-',
            $attempt->score,
            $attempt->started_at?->format('d/m/Y H:i') ?? '-',
            $attempt->finished_at?->format('d/m/Y H:i') ?? '-',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => 'solid',
                    'startColor' => ['rgb' => '6F4E37'],
                ],
            ],
        ];
    }
}
