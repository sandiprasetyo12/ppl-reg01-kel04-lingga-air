<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class LaporanPenyaluranExport implements FromView, ShouldAutoSize
{
    public function __construct(
        protected array $viewData
    ) {
    }

    public function view(): View
    {
        return view('laporan.export-excel', $this->viewData);
    }
}
