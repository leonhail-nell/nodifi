<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\Requests\Consumer;

use App\Lenders\Credentials\Credentials;
use App\Lenders\Integrations\FinanceOne\Connectors\FinanceOneConnector;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\SubmitApplication;
use App\Lenders\Requests\SubmitApplicationRequest as BaseSubmitApplicationRequest;
use App\Models\Application\Application;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Traits\Plugins\HasJsonBody;

final class SubmitApplicationRequest extends BaseSubmitApplicationRequest
{
    use HasJsonBody;

    /** @var \App\Lenders\Integrations\FinanceOne\Credentials\FinanceOne */
    protected Credentials $credentials;

    protected ?string $connector = FinanceOneConnector::class;

    protected ?string $method = Saloon::POST;

    protected string $documentId;

    public function __construct(
        Application $application,
        string $documentId
    ) {
        $this->documentId = $documentId;
        parent::__construct($application);
    }

    public function defaultHeaders(): array
    {
        return [
            'x-api-key' => $this->credentials->xApiKey,
        ];
    }

    public function defaultQuery(): array
    {
        if ($this->application->loan->isUnsecured()) {
            return [];
        }

        return ['brokerId' => $this->credentials->brokerId];
    }

    public function defineEndpoint(): string
    {
        return 'applications/individual';
    }

    public function payload(): array
    {
        return SubmitApplication::fromApplication($this->application)
            ->withDocumentId($this->documentId)
            ->toArray();
    }
}
