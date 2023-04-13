<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Requests;

use App\Nodifi\SimpleKyc\Verify\Resources\CreateApplicationApiResponse;
use Sammyjo20\Saloon\Http\SaloonResponse;

class CreateApplication extends Request
{
    // Can be "s" or "v". "v" returns more data.
    private const RESPONSE_TYPE = 'v';

    // Must be set to "a" to return data.
    private const RULE_SET = 'a';

    public function __construct(
        private string $abn,
        private string $acn
    ) {
    }

    public function defineEndpoint(): string
    {
        return '/create-app';
    }

    protected function castToDto(SaloonResponse $response): CreateApplicationApiResponse
    {
        return CreateApplicationApiResponse::make($response->json());
    }

    public function defaultData(): array
    {
        return [
            'bn' => $this->abn,
            'cn' => $this->acn,
            'ruleSet' => static::RULE_SET,
            'responseType' => static::RESPONSE_TYPE,
        ];
    }
}
