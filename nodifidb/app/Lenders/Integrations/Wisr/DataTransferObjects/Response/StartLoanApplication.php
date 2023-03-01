<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\DataTransferObjects\Response;

use App\Concerns\CastsFromSaloon;
use Spatie\DataTransferObject\DataTransferObject;

final class StartLoanApplication extends DataTransferObject
{
    use CastsFromSaloon;

    public string $wisrApplicationId;
}
