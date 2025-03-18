<?php

declare(strict_types=1);

namespace App\MyCRM\Requests\Health;

use App\MyCRM\Request;
use Saloon\Enums\Method;
use Saloon\Http\Auth\NullAuthenticator;

class PingRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct()
    {
        $this->authenticate(new NullAuthenticator());
    }

    public function resolveEndpoint(): string
    {
        return '/ping';
    }
}
