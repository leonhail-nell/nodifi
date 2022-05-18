<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyFinancials;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class CurrentMarketData extends FlexibleDataTransferObject
{
    /** @var float|int|null */
    public $valueOfCommonEquity;

    /** @var float|int|null */
    public $valueOfMinorityInterests;

    /** @var float|int|null */
    public $valueOfPreferredEquity;
}
