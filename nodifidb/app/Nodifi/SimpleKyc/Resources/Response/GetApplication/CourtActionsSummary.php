<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class CourtActionsSummary extends FlexibleDataTransferObject
{
    public string $TotalCourtActions;

    public string $TotalCourtActions3Months;

    public string $TotalCourtActions3To6Months;

    public string $TotalCourtActions6To12Months;

    public string $TotalCourtActions12MonthsPlus;

    public string $TotalCourtActions0To12Months;

    public string $TotalCourtActions0To24Months;

    public string $TotalCourtActions0To60Months;

    public string $TotalCourtActionLessThan2000;

    public string $TotalCourtAction2000To20000;

    public string $TotalCourtActionGreaterThan20000;

    public string $TotalCourtActionAmount0To3Months;

    public string $TotalCourtActionAmount0To12Months;

    public string $TotalCourtActionAmount0To24Months;

    public string $TotalCourtActionAmount0To60Months;
}
