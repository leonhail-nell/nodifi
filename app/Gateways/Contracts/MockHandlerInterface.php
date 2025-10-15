<?php

declare(strict_types=1);

namespace App\Gateways\Contracts;

use Saloon\Contracts\RequestMiddleware;
use Saloon\Http\Faking\FakeResponse;
use Saloon\Http\PendingRequest;

interface MockHandlerInterface extends RequestMiddleware
{
    public function __invoke(PendingRequest $request): ?FakeResponse;

    public function shouldHandle(PendingRequest $request): bool;
}
