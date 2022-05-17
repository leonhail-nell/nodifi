<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyFinancials\BalanceSheet;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Assets extends FlexibleDataTransferObject
{
    public ?float $cash;

    public ?float $cashAndCashEquivalents;

    public ?float $intangibles;

    public ?float $inventory;

    public ?float $tangibleAssets;

    public ?float $totalAssets;

    public ?float $totalCurrentAssets;

    public ?float $tradeDebtors;
}
