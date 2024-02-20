<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Requests;

use App\Nodifi\Enum\Kyc\SimpleKyc\ApplicationResponseType;
use App\Nodifi\SimpleKyc\Verify\Resources\CreateApplicationApiResponse;
use Saloon\Contracts\Response;

class CreateApplication extends Request
{
    // Must be set to "a" to return data.
    private const RULE_SET = 'a';

    public function __construct(
        private string $abn,
        private string $acn,
        private ApplicationResponseType $responseType = ApplicationResponseType::Verbose,
        private ?string $pcn = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/create-app';
    }

    public function createDtoFromResponse(Response $response): mixed
    {
        return CreateApplicationApiResponse::make($response->json());
    }

    public function simple(): self
    {
        $this->responseType = ApplicationResponseType::Simple;

        return $this;
    }

    public function verbose(): self
    {
        $this->responseType = ApplicationResponseType::Verbose;

        return $this;
    }

    protected function defaultBody(): array
    {
        return [
            'force' => 'yes',
            'bn' => $this->abn,
            'cn' => $this->acn,
            'pcn' => (string) $this->pcn,
            'ruleSet' => static::RULE_SET,
            'responseType' => $this->responseType->value,
        ];
    }
}
