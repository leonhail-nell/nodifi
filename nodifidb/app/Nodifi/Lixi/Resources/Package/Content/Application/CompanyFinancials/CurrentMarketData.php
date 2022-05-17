<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyFinancials;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class CurrentMarketData extends FlexibleDataTransferObject
{
    public ?float $valueOfCommonEquity;

    public ?float $valueOfMinorityInterests;

    public ?float $valueOfPreferredEquity;
}
