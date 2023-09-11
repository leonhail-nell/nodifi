<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\Requests;

use App\Lenders\Contracts\ShouldTraceRequest;
use App\Lenders\Integrations\MoneyPlace\Connectors\MoneyPlaceConnector;
use App\Lenders\Integrations\MoneyPlace\DataTransferObjects\SubmitApplication;
use App\Lenders\Requests\LenderRequest;
use App\Models\Application\LenderSubmission;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Traits\Plugins\HasJsonBody;

final class SubmitApplicationRequest extends LenderRequest implements ShouldTraceRequest
{
    use HasJsonBody;

    protected ?string $connector = MoneyPlaceConnector::class;

    protected ?string $method = Saloon::POST;

    public function __construct(
        LenderSubmission $submission,
        protected string $estimateOfferId
    ) {
        parent::__construct($submission);
    }

    public function defaultHeaders(): array
    {
        return [
            'api-key' => config('services.money-place.api-key'),
        ];
    }

    public function defineEndpoint(): string
    {
        return 'application';
    }

    public function payload(): array
    {
        return SubmitApplication::fromApplication($this->application)
            ->withPartnerCode(config('services.money-place.partner-code'))
            ->withId($this->estimateOfferId)
            ->toArray();
    }
}
