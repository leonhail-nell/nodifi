<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\DataTransferObjects\Response\CheckLoanApplication;

use Spatie\DataTransferObject\DataTransferObject;

final class SettlementDetail extends DataTransferObject
{
    public bool $contractsIssued;
}
