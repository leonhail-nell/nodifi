<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\DataTransferObjects\Response\CheckLoanApplication;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

final class SettlementDetail extends FlexibleDataTransferObject
{
    public bool $contractsIssued;
}
