<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\Requests;

use App\Lenders\Contracts\ShouldTraceRequest;
use App\Lenders\Integrations\Money3\Connectors\Money3Connector;
use App\Lenders\Integrations\Money3\DataTransferObjects\Response\UploadDocument as UploadDocumentResponse;
use App\Lenders\Integrations\Money3\DataTransferObjects\SubmitDocument;
use App\Lenders\Requests\LenderRequest;
use App\Models\Application\LenderSubmission;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Http\Auth\TokenAuthenticator;
use Sammyjo20\Saloon\Http\SaloonResponse;
use Sammyjo20\Saloon\Interfaces\AuthenticatorInterface;
use Sammyjo20\Saloon\Traits\Plugins\CastsToDto;
use Sammyjo20\Saloon\Traits\Plugins\HasMultipartBody;

final class SubmitDocumentRequest extends LenderRequest implements ShouldTraceRequest
{
    use CastsToDto;
    use HasMultipartBody;

    protected ?string $connector = Money3Connector::class;

    protected ?string $method = Saloon::POST;

    public function __construct(
        LenderSubmission $submission,
        protected string $path,
        protected string $loanId
    ) {
        parent::__construct($submission);
    }

    protected function castToDto(SaloonResponse $response): UploadDocumentResponse
    {
        return UploadDocumentResponse::fromSaloon($response);
    }

    public function getAuthenticator(): ?AuthenticatorInterface
    {
        return new TokenAuthenticator(
            config('services.money-3.secret')
        );
    }

    public function defineEndpoint(): string
    {
        return 'documents';
    }

    public function defaultData(): array
    {
        return SubmitDocument::fromFiles($this->path)
            ->withLoanId($this->loanId)
            ->toArray()['files'] ?? [];
    }

    public function payload(): array
    {
        return [];
    }
}
