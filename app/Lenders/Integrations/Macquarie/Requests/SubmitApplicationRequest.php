<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Requests;

use App\Lenders\Integrations\Macquarie\Connectors\MacquarieConnector;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial\SubmitApplication as CommercialSubmitApplication;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Consumer\SubmitApplication as ConsumerSubmitApplication;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Response\Quote;
use App\Lenders\Requests\SubmitApplicationRequest as BaseSubmitApplicationRequest;
use App\Models\Application\Application;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Traits\Plugins\HasJsonBody;

final class SubmitApplicationRequest extends BaseSubmitApplicationRequest
{
    use HasJsonBody;

    protected ?string $connector = MacquarieConnector::class;

    protected ?string $method = Saloon::POST;

    public function __construct(
        Application $application,
        protected string $accessToken,
        protected Quote $quote
    ) {
        parent::__construct($application);
    }

    public function defaultHeaders(): array
    {
        return [
            'Authorization' => 'Bearer '.$this->accessToken,
            'access_token' => $this->credentials->accessToken,
        ];
    }

    public function defineEndpoint(): string
    {
        return '/leasing/v4/applications';
    }

    public function payload(): array
    {
        return $this->application->isCommercial() ?
        CommercialSubmitApplication::fromApplicationQuote($this->application, $this->quote)
            ->toArray() :
        ConsumerSubmitApplication::fromApplicationQuote($this->application, $this->quote)
            ->toArray();
    }
}
