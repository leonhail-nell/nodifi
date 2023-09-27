<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Requests;

use App\Nodifi\SimpleKyc\Verify\Resources\LoginApiResponse;
use Saloon\Contracts\Response;
use Saloon\Traits\Request\HasConnector;

class Login extends Request
{
    use HasConnector;

    public function __construct(
        private string $username,
        private string $password,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/login';
    }

    public function createDtoFromResponse(Response $response): mixed
    {
        return LoginApiResponse::make($response->json());
    }

    protected function defaultBody(): array
    {
        return [
            'username' => $this->username,
            'password' => $this->password,
        ];
    }
}
