<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\Requests;

use App\Lenders\Contracts\ShouldTraceRequest;
use App\Lenders\Integrations\FinanceOne\Connectors\FinanceOneConnector;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Response\Document;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\SubmitDocument;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Http\SaloonResponse;
use Sammyjo20\Saloon\Traits\Plugins\CastsToDto;
use Sammyjo20\Saloon\Traits\Plugins\HasMultipartBody;

final class SubmitDocumentRequest extends FinanceOneRequest implements ShouldTraceRequest
{
    use HasMultipartBody;
    use CastsToDto;

    protected ?string $connector = FinanceOneConnector::class;

    protected ?string $method = Saloon::POST;

    public function defineEndpoint(): string
    {
        return '/documents';
    }

    public function defaultData(): array
    {
        return SubmitDocument::fromApplication($this->application);
    }

    public function payload(): array
    {
        return [];
    }

    protected function castToDto(SaloonResponse $response): Document
    {
        return Document::fromSaloon($response);
    }
}
