<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\DataTransferObjects\Response;

use App\Concerns\CastsFromSaloon;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

final class Authenticate extends FlexibleDataTransferObject
{
    use CastsFromSaloon;

    public ?string $access_token;
}
