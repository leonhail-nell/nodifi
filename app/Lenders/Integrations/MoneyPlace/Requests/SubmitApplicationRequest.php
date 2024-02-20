<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\Requests;

use App\Lenders\Contracts\ShouldTraceRequest;
use App\Lenders\Integrations\MoneyPlace\Connectors\MoneyPlaceConnector;
use App\Lenders\Integrations\MoneyPlace\DataTransferObjects\SubmitApplication;
use App\Lenders\Requests\LenderRequest;
use App\Models\Application\LenderSubmission;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Traits\Body\HasJsonBody;

final class SubmitApplicationRequest extends LenderRequest implements ShouldTraceRequest, HasBody
{
    use HasJsonBody;

    protected ?string $connector = MoneyPlaceConnector::class;

    protected Method $method = Method::POST;

    public function __construct(
        LenderSubmission $submission,
        protected string $estimateOfferId,
    ) {
        parent::__construct($submission);
    }

    public function defaultHeaders(): array
    {
        return [
            'api-key' => config('services.money-place.api-key'),
        ];
    }

    public function resolveEndpoint(): string
    {
        return 'application';
    }

    protected function defaultBody(): array
    {
        return SubmitApplication::fromApplication($this->application)
            ->withPartnerCode(config('services.money-place.partner-code'))
            ->withId($this->estimateOfferId)
            ->toArray();
    }
}
