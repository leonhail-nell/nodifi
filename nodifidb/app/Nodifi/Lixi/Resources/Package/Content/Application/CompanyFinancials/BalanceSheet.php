<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyFinancials;

use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyFinancials\BalanceSheet\Assets;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyFinancials\BalanceSheet\Liabilities;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class BalanceSheet extends FlexibleDataTransferObject
{
    public ?Assets $assets;

    public ?Liabilities $liabilities;

    public ?float $equity;

    public ?float $netAssets;

    public ?float $paidUpCapital;

    public ?float $retainedEarnings;

    public ?float $shareholderFunds;
}
