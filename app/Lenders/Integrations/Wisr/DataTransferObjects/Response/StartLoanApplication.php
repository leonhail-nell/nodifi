<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\DataTransferObjects\Response;

use App\Concerns\CastsFromSaloon;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

final class StartLoanApplication extends FlexibleDataTransferObject
{
    use CastsFromSaloon;

    public ?string $wisrApplicationId;
}
