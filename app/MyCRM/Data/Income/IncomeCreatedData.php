<?php

declare(strict_types=1);

namespace App\MyCRM\Data\Income;

use App\MyCRM\Data;
use Saloon\Http\Response;

final class IncomeCreatedData extends Data
{
    public function __construct(public readonly int $id) {}

    public static function fromResponse(Response $response): static
    {
        return (new self(id: (int) trim($response->body())))->setResponse($response);
    }
}
