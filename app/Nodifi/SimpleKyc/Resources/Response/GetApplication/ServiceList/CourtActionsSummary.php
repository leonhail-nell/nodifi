<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class CourtActionsSummary extends FlexibleDataTransferObject
{
    public ?int $TotalCourtActions;

    public ?int $TotalCourtActions3Months;

    public ?int $TotalCourtActions3To6Months;

    public ?int $TotalCourtActions6To12Months;

    public ?int $TotalCourtActions12MonthsPlus;

    public ?int $TotalCourtActions0To12Months;

    public ?int $TotalCourtActions0To24Months;

    public ?int $TotalCourtActions0To60Months;

    public ?int $TotalCourtActionLessThan2000;

    public ?int $TotalCourtAction2000To20000;

    public ?int $TotalCourtActionGreaterThan20000;

    public ?int $TotalCourtActionAmount0To3Months;

    public ?int $TotalCourtActionAmount0To12Months;

    public ?int $TotalCourtActionAmount0To24Months;

    public ?int $TotalCourtActionAmount0To60Months;

    public function __construct(array $parameters)
    {
        foreach ($parameters as $key => $value) {
            $parameters[$key] = (int) $value;
        }

        parent::__construct($parameters);
    }
}
