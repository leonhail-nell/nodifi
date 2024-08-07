<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyFinancials;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyFinancials\BalanceSheet\Assets;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyFinancials\BalanceSheet\Liabilities;

class BalanceSheet extends LixiDataTransferObject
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
