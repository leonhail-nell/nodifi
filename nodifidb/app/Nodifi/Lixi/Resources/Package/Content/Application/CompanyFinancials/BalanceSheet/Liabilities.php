<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyFinancials\BalanceSheet;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Liabilities extends FlexibleDataTransferObject
{
    public ?float $debtAtNominalValue;

    public ?float $totalCurrentLiabilities;

    public ?float $totalLiabilities;

    public ?float $tradeCreditors;
}
