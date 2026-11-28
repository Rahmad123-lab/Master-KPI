<?php

namespace App\Exports;

use App\Exports\Sheets\SummarySheet;
use App\Exports\Sheets\CategorySheet;
use App\Exports\Sheets\SectionHeadSheet;
use App\Exports\Sheets\EmployeeRankingSheet;
use App\Exports\Sheets\ApprovalHistorySheet;
use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class MonitoringKpiExport implements Export, WithMultipleSheets
{
    protected ?int $periodId;

    public function __construct(?int $periodId = null)
    {
        $this->periodId = $periodId;
    }

    public function sheets(): array
    {
        return [
            new SummarySheet($this->periodId),
            new CategorySheet($this->periodId),
            new SectionHeadSheet($this->periodId),
            new EmployeeRankingSheet($this->periodId),
            new ApprovalHistorySheet($this->periodId),
        ];
    }
}
