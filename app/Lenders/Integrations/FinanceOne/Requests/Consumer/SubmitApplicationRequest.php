<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\Requests\Consumer;

use App\Lenders\Contracts\ShouldTraceRequest;
use App\Lenders\Integrations\FinanceOne\Connectors\FinanceOneConnector;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\SubmitApplication;
use App\Lenders\Integrations\FinanceOne\Requests\FinanceOneRequest;
use App\Models\Application\LenderSubmission;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Traits\Body\HasJsonBody;

final class SubmitApplicationRequest extends FinanceOneRequest implements HasBody, ShouldTraceRequest
{
    use HasJsonBody;

    protected ?string $connector = FinanceOneConnector::class;

    protected Method $method = Method::POST;

    public function __construct(
        LenderSubmission $submission,
        protected string $documentId,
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

    public function resolveEndpoint(): string
    {
        return 'applications/individual';
    }

    protected function defaultBody(): array
    {
        return SubmitApplication::fromApplication($this->application)
            ->withDocumentId($this->documentId)
            ->toArray();
    }
}
