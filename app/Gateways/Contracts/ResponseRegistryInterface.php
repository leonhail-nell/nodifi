<?php

declare(strict_types=1);

namespace App\Gateways\Contracts;

use Saloon\Http\PendingRequest;

interface ResponseRegistryInterface
{
    public function findResponse(PendingRequest $request): ?MockResponseInterface;
}
