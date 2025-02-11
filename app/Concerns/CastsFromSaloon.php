<?php

namespace App\Concerns;

use Saloon\Http\Response;

trait CastsFromSaloon
{
    public static function fromSaloon(Response $response): static
    {
        return new static($response->json());
    }
}
