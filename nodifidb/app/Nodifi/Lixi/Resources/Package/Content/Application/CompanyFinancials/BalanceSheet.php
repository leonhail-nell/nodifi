<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyFinancials;

use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyFinancials\BalanceSheet\Assets;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyFinancials\BalanceSheet\Liabilities;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class BalanceSheet extends FlexibleDataTransferObject
{
    public ?Assets $assets;

    /** @var float|int|null */
    public $equity;

    public ?Liabilities $liabilities;

    /** @var float|int|null */
    public $netAssets;

    /** @var float|int|null */
    public $paidUpCapital;

    /** @var float|int|null */
    public $retainedEarnings;

    /** @var float|int|null */
    public $shareholderFunds;
}
