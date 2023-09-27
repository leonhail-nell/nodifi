<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\Requests\Commercial;

use App\Lenders\Contracts\ShouldTraceRequest;
use App\Lenders\Integrations\FinanceOne\Connectors\FinanceOneConnector;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial\Company;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial\Partnership;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial\SoleTrader;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial\TrustCompany;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial\TrustIndividual;
use App\Lenders\Integrations\FinanceOne\Requests\FinanceOneRequest;
use App\Models\Application\LenderSubmission;
use App\Nodifi\Enum\Values\ApplicationType;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Traits\Body\HasJsonBody;

final class SubmitApplicationRequest extends FinanceOneRequest implements ShouldTraceRequest, HasBody
{
    use HasJsonBody;

    protected ?string $connector = FinanceOneConnector::class;

    protected Method $method = Method::POST;

    protected $class;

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
        return match (ApplicationType::tryFrom($this->application->calculation->application_type)) {
            ApplicationType::commercialSoleTrader() => 'applications/soleTrader',
            ApplicationType::commercialTrustIndividualTrustee() => 'applications/individualTrust',
            ApplicationType::commercialTrustCompanyTrustee() => 'applications/companyTrust',
            ApplicationType::commercialPartnership() => 'applications/partnership',
            default => 'applications/company',
        };
    }

    protected function defaultBody(): array
    {
        return (match (ApplicationType::tryFrom($this->application->calculation->application_type)) {
            ApplicationType::commercialSoleTrader() => SoleTrader::fromApplication($this->application),
            ApplicationType::commercialTrustIndividualTrustee() => TrustIndividual::fromApplication($this->application),
            ApplicationType::commercialTrustCompanyTrustee() => TrustCompany::fromApplication($this->application),
            ApplicationType::commercialPartnership() => Partnership::fromApplication($this->application),
            default => Company::fromApplication($this->application)
        })->withDocumentId($this->documentId)->toArray();
    }
}
