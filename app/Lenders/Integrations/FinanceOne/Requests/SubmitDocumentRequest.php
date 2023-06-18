<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\Requests;

use App\Lenders\Credentials\Credentials;
use App\Lenders\Integrations\FinanceOne\Connectors\FinanceOneConnector;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Response\Document;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\SubmitDocument;
use App\Lenders\Requests\SubmitApplicationRequest as BaseSubmitApplicationRequest;
use App\Models\Application\Application;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Http\SaloonResponse;
use Sammyjo20\Saloon\Traits\Plugins\CastsToDto;
use Sammyjo20\Saloon\Traits\Plugins\HasMultipartBody;

final class SubmitDocumentRequest extends BaseSubmitApplicationRequest
{
    use HasMultipartBody;
    use CastsToDto;

    protected Credentials $credentials;

    protected ?string $connector = FinanceOneConnector::class;

    protected ?string $method = Saloon::POST;

    public function __construct(
        Application $application
    ) {
        parent::__construct($application);
    }

    public function defaultHeaders(): array
    {
        return [
            'x-api-key' => $this->credentials->xApiKey,
        ];
    }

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
