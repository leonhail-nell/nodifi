<?php

declare(strict_types=1);

namespace App\MyCRM\Requests\Health;

use App\MyCRM\Request;
use Saloon\Enums\Method;

class AuthenticatedPingRequest extends Request
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/ping-authenticated';
    }
}
