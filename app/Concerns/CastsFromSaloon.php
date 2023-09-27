<?php

namespace App\Concerns;

use Saloon\Contracts\Response;

trait CastsFromSaloon
{
    public static function fromSaloon(Response $response): static
    {
        return new static($response->json());
    }
}
