<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class FinancialOverview extends FlexibleDataTransferObject
{
    public IncomeSummary $incomeSummary;

    public string $latestFinancialReportAvailable;
}
