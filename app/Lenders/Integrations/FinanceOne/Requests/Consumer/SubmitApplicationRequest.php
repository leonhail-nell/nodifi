<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\Requests\Consumer;

use App\Lenders\Contracts\ShouldTraceRequest;
use App\Lenders\Integrations\FinanceOne\Connectors\FinanceOneConnector;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\SubmitApplication;
use App\Lenders\Integrations\FinanceOne\Requests\FinanceOneRequest;
use App\Models\Application\LenderSubmission;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Traits\Plugins\HasJsonBody;

final class SubmitApplicationRequest extends FinanceOneRequest implements ShouldTraceRequest
{
    use HasJsonBody;

    protected ?string $connector = FinanceOneConnector::class;

    protected ?string $method = Saloon::POST;

    public function __construct(
        LenderSubmission $submission,
        protected string $documentId
    ) {
        parent::__construct($submission);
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
