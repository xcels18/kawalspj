<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class RekapCapaianExport implements FromView, ShouldAutoSize
{
    protected $opdSummaries;
    protected $totals;
    protected array $meta;

    public function __construct($opdSummaries, $totals, array $meta)
    {
        $this->opdSummaries = $opdSummaries;
        $this->totals = $totals;
        $this->meta = $meta;
    }

    public function view(): View
    {
        $view = ($this->meta['by_budget'] ?? false) ? 'reports.rekap-capaian-anggaran' : 'reports.rekap-capaian-excel';

        return view($view, [
            'excel' => true,
            'opdSummaries' => $this->opdSummaries,
            'totals' => $this->totals,
            'meta' => $this->meta,
        ]);
    }
}
