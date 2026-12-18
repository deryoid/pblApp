<?php

namespace App\Exports;

use App\Models\Mahasiswa;
use App\Models\Periode;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Cell\StringValueBinder;

class MahasiswaPenelitianExport extends StringValueBinder implements FromQuery, ShouldAutoSize, WithCustomValueBinder, WithHeadings, WithMapping
{
    public function query(): Builder
    {
        $periodeId = Periode::getLatestActive()?->id;

        return Mahasiswa::query()
            ->select(['id', 'nama_mahasiswa', 'nim'])
            ->with([
                'kelompoks' => fn ($groups) => $groups->wherePivot('periode_id', $periodeId),
                'kelompoks.projectCards' => fn ($cards) => $cards->where('periode_id', $periodeId)
                    ->select(['kelompok_id', 'title'])->orderBy('id'),
            ])
            ->orderBy('nim');
    }

    public function headings(): array
    {
        return ['Nama Mahasiswa', 'NIM', 'Nama Kelompok', 'Judul Penelitian'];
    }

    /** @param Mahasiswa $mahasiswa */
    public function map($mahasiswa): array
    {
        $kelompok = $mahasiswa->kelompoks->first();

        return [
            $mahasiswa->nama_mahasiswa,
            $mahasiswa->nim,
            $kelompok?->nama_kelompok ?? '-',
            $kelompok?->projectCards->pluck('title')->filter()->unique()->implode(' | ') ?: '-',
        ];
    }
}
