<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\Requests;

use App\Lenders\Credentials\Credentials;
use App\Lenders\Integrations\FinanceOne\Connectors\FinanceOneConnector;
use App\Lenders\Integrations\FinanceOne\Credentials\FinanceOne;
use App\Lenders\Requests\TestCredentialsRequest;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Traits\Body\HasJsonBody;

final class GetProductTypesRequest extends TestCredentialsRequest implements HasBody
{
    use HasJsonBody;

    /** @var FinanceOne */
    protected Credentials $credentials;

    protected ?string $connector = FinanceOneConnector::class;

    protected Method $method = Method::GET;

    public function defaultQuery(): array
    {
        return [
            'brokerId' => $this->credentials->brokerId,
        ];
    }

    public function resolveEndpoint(): string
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
