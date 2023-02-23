<?php

namespace App\Concerns;

use Sammyjo20\Saloon\Http\SaloonResponse;

trait CastsFromSaloon
{
    public static function fromSaloon(SaloonResponse $response): static
    {
        return new static($response->json());
    }
}
