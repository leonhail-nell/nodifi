<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Requests;

use Saloon\Contracts\Authenticator;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Auth\TokenAuthenticator;
use Saloon\Http\Request as BaseRequest;
use Saloon\Traits\Body\HasJsonBody;
use Saloon\Traits\Request\HasConnector;

abstract class Request extends BaseRequest implements HasBody
{
    use HasConnector;
    use HasJsonBody;

    private string $token = '';

    protected Method $method = Method::POST;

    public function setToken(string $token): self
    {
        $this->token = $token;

        return $this;
    }

    public function defaultAuth(): ?Authenticator
    {
        return new TokenAuthenticator($this->token);
    }
}
