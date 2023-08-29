<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class SalesManagerType extends DataTransferObject
{
    public ?string $salesManagerName;

    public ?string $salaryID;
}
