<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class SummaryInformation extends FlexibleDataTransferObject
{
    public int $CourtActionsCount;

    public int $EnquiriesCount;

    public int $CollectionsCount;

    public int $DirectorsCount;

    public int $DefaultsCount;

    public int $DirectorCourtActionCount;

    public int $DirectorFailedBusinessesCount;

    public int $TradeReferencesCount;

    public function __construct(array $parameters)
    {
        foreach ($parameters as $key => $value) {
            $parameters[$key] = (int) $value;
        }

        parent::__construct($parameters);
    }
}
