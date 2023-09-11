<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\Requests;

use App\Lenders\Contracts\ShouldTraceRequest;
use App\Lenders\Integrations\MoneyPlace\Connectors\MoneyPlaceConnector;
use App\Lenders\Integrations\MoneyPlace\DataTransferObjects\SubmitQuote;
use App\Lenders\Requests\LenderRequest;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Traits\Plugins\HasJsonBody;

final class SubmitQuoteRequest extends LenderRequest implements ShouldTraceRequest
{
    use HasJsonBody;

    protected ?string $connector = MoneyPlaceConnector::class;

    protected ?string $method = Saloon::POST;

    public function defaultHeaders(): array
    {
        return [
            'api-key' => config('services.money-place.api-key'),
        ];
    }

    public function defineEndpoint(): string
    {
        return 'quote';
    }

    public function payload(): array
    {
        return SubmitQuote::fromApplication($this->application)
            ->withPartnerCode(config('services.money-place.partner-code'))
            ->toArray();
    }
}
