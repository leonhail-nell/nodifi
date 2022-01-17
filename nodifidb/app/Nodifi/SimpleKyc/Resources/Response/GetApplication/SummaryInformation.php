<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication;

use Spatie\DataTransferObject\DataTransferObject;

class SummaryInformation extends DataTransferObject
{
    public string $CourtActionsCount;

    public string $EnquiriesCount;

    public string $CollectionsCount;

    public string $DirectorsCount;

    public string $DefaultsCount;

    public string $DirectorCourtActionCount;

    public string $DirectorFailedBusinessesCount;

    public string $TradeReferencesCount;
}
