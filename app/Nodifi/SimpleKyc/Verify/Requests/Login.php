<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Requests;

use App\Nodifi\SimpleKyc\Verify\Resources\LoginApiResponse;
use Sammyjo20\Saloon\Http\SaloonResponse;

class Login extends Request
{
    public function __construct(
        private string $username,
        private string $password,
    ) {
    }

    public function defineEndpoint(): string
    {
        return '/login';
    }

    protected function castToDto(SaloonResponse $response): LoginApiResponse
    {
        return LoginApiResponse::make($response->json());
    }

    public function defaultData(): array
    {
        return [
            'username' => $this->username,
            'password' => $this->password,
        ];
    }
}
