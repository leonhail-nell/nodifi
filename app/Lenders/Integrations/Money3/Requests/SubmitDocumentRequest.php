<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\Requests;

use App\Lenders\Contracts\ShouldTraceRequest;
use App\Lenders\Integrations\Money3\Connectors\Money3Connector;
use App\Lenders\Integrations\Money3\DataTransferObjects\Response\UploadDocument as UploadDocumentResponse;
use App\Lenders\Requests\LenderRequest;
use App\Models\Application\LenderSubmission;
use Illuminate\Support\Facades\Storage;
use Saloon\Contracts\Body\HasBody;
use Saloon\Contracts\Response;
use Saloon\Data\MultipartValue;
use Saloon\Enums\Method;
use Saloon\Traits\Body\HasMultipartBody;

final class SubmitDocumentRequest extends LenderRequest implements HasBody, ShouldTraceRequest
{
    use HasMultipartBody;

    protected ?string $connector = Money3Connector::class;

    protected Method $method = Method::POST;

    public function __construct(
        LenderSubmission $submission,
        protected string $path,
        protected int $loanId,
    ) {
        parent::__construct($submission);

        $this->withTokenAuth(config('services.money-3.secret'));
    }

    public function createDtoFromResponse(Response $response): mixed
    {
        return UploadDocumentResponse::fromSaloon($response);
    }

    public function resolveEndpoint(): string
    {
        return 'documents';
    }

    protected function defaultBody(): array
    {
        return [
            new MultipartValue(name: 'file', value: Storage::get($this->path), filename: basename($this->path)),
            new MultipartValue(name: 'loanId', value: $this->loanId),
        ];
    }
}
