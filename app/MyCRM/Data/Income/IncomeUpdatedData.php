<?php

declare(strict_types=1);

namespace App\MyCRM\Data\Income;

use App\MyCRM\Data;
use Saloon\Http\Response;

final class IncomeUpdatedData extends Data
{
    public static function fromResponse(Response $response): static
    {
        return (new self())->setResponse($response);
    }
}
