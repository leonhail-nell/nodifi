<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\Requests;

use App\Lenders\Contracts\ShouldTraceRequest;
use App\Lenders\Integrations\FinanceOne\Connectors\FinanceOneConnector;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Response\Document;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\SubmitDocument;
use Saloon\Contracts\Body\HasBody;
use Saloon\Contracts\Response;
use Saloon\Enums\Method;
use Saloon\Traits\Body\HasMultipartBody;

final class SubmitDocumentRequest extends FinanceOneRequest implements HasBody, ShouldTraceRequest
{
    use HasMultipartBody;

    protected ?string $connector = FinanceOneConnector::class;

    protected Method $method = Method::POST;

    public function resolveEndpoint(): string
    {
        return '/documents';
    }

    protected function defaultBody(): array
    {
        return SubmitDocument::fromApplication($this->application);
    }

    public function createDtoFromResponse(Response $response): mixed
    {
        return Document::fromSaloon($response);
    }
}
