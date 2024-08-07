<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyFinancials;

use App\Nodifi\Lixi\LixiDataTransferObject;

class CurrentMarketData extends LixiDataTransferObject
{
    /** @var float|int|null */
    public $valueOfCommonEquity;

    /** @var float|int|null */
    public $valueOfMinorityInterests;

    /** @var float|int|null */
    public $valueOfPreferredEquity;
}
