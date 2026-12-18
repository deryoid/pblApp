<?php

namespace App\Exports;

use App\Models\Kelompok;
use App\Models\Mahasiswa;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithHeadings;
use PhpOffice\PhpSpreadsheet\Cell\StringValueBinder;

class MahasiswaPenelitianExport extends StringValueBinder implements FromCollection, ShouldAutoSize, WithCustomValueBinder, WithHeadings
{
    /** @param Collection<int, Kelompok> $groups */
    public function __construct(private Collection $groups) {}

    public function collection(): Collection
    {
        return $this->groups->flatMap(function (Kelompok $group): array {
            $titles = $group->projectCards->pluck('title')->filter()->unique()->implode(' | ');

            return $group->mahasiswas->map(fn (Mahasiswa $student): array => [
                $student->nama,
                $student->nim,
                $group->nama_kelompok,
                $titles ?: '-',
            ])->all();
        });
    }

    public function headings(): array
    {
        return ['Nama Mahasiswa', 'NIM', 'Nama Kelompok', 'Judul Penelitian'];
    }
}
