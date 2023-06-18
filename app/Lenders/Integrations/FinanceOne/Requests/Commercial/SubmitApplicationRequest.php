<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\Requests\Commercial;

use App\Lenders\Credentials\Credentials;
use App\Lenders\Integrations\FinanceOne\Connectors\FinanceOneConnector;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial\Company;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial\Partnership;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial\SoleTrader;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial\TrustCompany;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial\TrustIndividual;
use App\Lenders\Requests\SubmitApplicationRequest as BaseSubmitApplicationRequest;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationType;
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

    protected $class;

    public function __construct(
        Application $application,
        string $documentId,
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
        return match (ApplicationType::tryFrom($this->application->calculation->application_type)) {
            ApplicationType::commercialSoleTrader()->value => 'applications/soleTrader',
            ApplicationType::commercialTrustIndividualTrustee()->value => 'applications/individualTrust',
            ApplicationType::commercialTrustCompanyTrustee()->value => 'applications/companyTrust',
            ApplicationType::commercialPartnership()->value => 'applications/partnership',
            default => 'applications/company',
        };
    }

    public function payload(): array
    {
        return match (ApplicationType::tryFrom($this->application->calculation->application_type)) {
            ApplicationType::commercialSoleTrader() => SoleTrader::fromApplication($this->application)
                ->withDocumentId($this->documentId)
                ->toArray(),
            ApplicationType::commercialTrustIndividualTrustee() => TrustIndividual::fromApplication($this->application)
                ->withDocumentId($this->documentId)
                ->toArray(),
            ApplicationType::commercialTrustCompanyTrustee() => TrustCompany::fromApplication($this->application)
                ->withDocumentId($this->documentId)
                ->toArray(),
            ApplicationType::commercialPartnership() => Partnership::fromApplication($this->application)
                ->withDocumentId($this->documentId)
                ->toArray(),
            default => Company::fromApplication($this->application)
                ->withDocumentId($this->documentId)
                ->toArray(),
        };
    }
}
