<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use Maatwebsite\Excel\Concerns\WithColumnWidths;

class LaporanReviuExport implements FromView, WithEvents, WithColumnWidths
{
    protected array $groups;
    protected array $meta;

    public function __construct(array $groups, array $meta)
    {
        $this->groups = $groups;
        $this->meta = $meta;
    }

    public function view(): View
    {
        return view('reports.cetak-excel', [
            'groups' => $this->groups,
            'meta' => $this->meta,
        ]);
    }

    public function columnWidths(): array
    {
        return ['A'=>6, 'B'=>26, 'C'=>16, 'D'=>21, 'E'=>38, 'F'=>21, 'G'=>23, 'H'=>34];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $sheet->getPageSetup()->setPaperSize(PageSetup::PAPERSIZE_A4)
                    ->setOrientation(PageSetup::ORIENTATION_LANDSCAPE)
                    ->setFitToWidth(1)->setFitToHeight(0);
                $header = $sheet->getColumnIterator('A', 'A')->current();
                foreach ($header->getCellIterator() as $cell) {
                    if ($cell->getValue() === 'No') {
                        $row = $cell->getRow();
                        $sheet->freezePane('A'.($row + 1));
                        $sheet->getPageSetup()->setRowsToRepeatAtTop([$row, $row]);
                        break;
                    }
                }
                $sheet->getStyle('A1:H'.$sheet->getHighestRow())->getFont()->setName('Arial');
                $sheet->getStyle('A1:H'.$sheet->getHighestRow())->getAlignment()
                    ->setWrapText(true)->setVertical('center');
            },
        ];
    }
}
