<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\Requests;

use App\Lenders\Credentials\Credentials;
use App\Lenders\Integrations\Money3\Connectors\Money3Connector;
use App\Lenders\Integrations\Money3\DataTransferObjects\Response\UploadDocument as UploadDocumentResponse;
use App\Lenders\Integrations\Money3\DataTransferObjects\SubmitDocument;
use App\Lenders\Requests\SubmitApplicationRequest as BaseSubmitApplicationRequest;
use App\Models\Application\Application;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Http\Auth\TokenAuthenticator;
use Sammyjo20\Saloon\Http\SaloonResponse;
use Sammyjo20\Saloon\Interfaces\AuthenticatorInterface;
use Sammyjo20\Saloon\Traits\Plugins\CastsToDto;
use Sammyjo20\Saloon\Traits\Plugins\HasMultipartBody;

final class SubmitDocumentRequest extends BaseSubmitApplicationRequest
{
    use CastsToDto;
    use HasMultipartBody;

    /** @var \App\Lenders\Integrations\Money3\Credentials\Money3 */
    protected Credentials $credentials;

    protected ?string $connector = Money3Connector::class;

    protected ?string $method = Saloon::POST;

    public function __construct(
        Application $application,
        protected string $path,
        protected string $loanId
    ) {
        $this->loanId = $loanId;

        parent::__construct($application);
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
        return data_get(
            SubmitDocument::fromFiles($this->path)
                ->withLoanId($this->loanId)
                ->toArray(),
            'files');
    }

    public function payload(): array
    {
        return [];
    }
}
