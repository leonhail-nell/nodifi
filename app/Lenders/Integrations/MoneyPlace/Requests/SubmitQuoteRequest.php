<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\Requests;

use App\Lenders\Contracts\ShouldTraceRequest;
use App\Lenders\Integrations\MoneyPlace\Connectors\MoneyPlaceConnector;
use App\Lenders\Integrations\MoneyPlace\DataTransferObjects\SubmitQuote;
use App\Lenders\Requests\LenderRequest;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Traits\Body\HasJsonBody;

final class SubmitQuoteRequest extends LenderRequest implements ShouldTraceRequest, HasBody
{
    use HasJsonBody;

    protected ?string $connector = MoneyPlaceConnector::class;

    protected Method $method = Method::POST;

    public function defaultHeaders(): array
    {
        return [
            'api-key' => config('services.money-place.api-key'),
        ];
    }

    public function resolveEndpoint(): string
    {
        return 'quote';
    }

    protected function defaultBody(): array
    {
        return SubmitQuote::fromApplication($this->application)
            ->withPartnerCode(config('services.money-place.partner-code'))
            ->toArray();
    }
}
