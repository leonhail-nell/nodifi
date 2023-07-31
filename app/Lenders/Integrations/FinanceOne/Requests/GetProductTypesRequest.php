<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\Requests;

use App\Lenders\Credentials\Credentials;
use App\Lenders\Integrations\FinanceOne\Connectors\FinanceOneConnector;
use App\Lenders\Requests\TestCredentialsRequest;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Traits\Plugins\HasJsonBody;

final class GetProductTypesRequest extends TestCredentialsRequest
{
    use HasJsonBody;

    /** @var \App\Lenders\Integrations\FinanceOne\Credentials\FinanceOne */
    protected Credentials $credentials;

    protected ?string $connector = FinanceOneConnector::class;

    protected ?string $method = Saloon::GET;

    public function defaultQuery(): array
    {
        return [
            'brokerId' => $this->credentials->brokerId,
        ];
    }

    public function defineEndpoint(): string
    {
        return 'products';
    }

    public function defaultHeaders(): array
    {
        return [
            'x-api-key' => config("services.finance-one.{$this->credentials->aggregator->value}.x-api-key"),
        ];
    }
}
