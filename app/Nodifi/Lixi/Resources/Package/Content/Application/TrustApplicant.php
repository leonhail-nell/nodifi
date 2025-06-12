<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Enum\Kinds\Business as BusinessKind;
use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\ApplicantType;
use App\Nodifi\Lixi\Enum\CountryCode;
use App\Nodifi\Lixi\Enum\OecdCRSStatus;
use App\Nodifi\Lixi\Enum\TrustPurpose;
use App\Nodifi\Lixi\Enum\TrustStructure;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Contracts\Applicant;
use App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant\Business;
use App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant\Contact;
use App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant\DeclaredIncome;
use App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant\ExistingCustomer;
use App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant\FinancialAnalysis;
use App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant\IncomePrevious;
use App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant\IncomePrior;
use App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant\IncomeRecent;
use App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant\IncomeYearToDate;
use App\Nodifi\Lixi\Resources\Types\ForeignTaxAssociation;
use App\Nodifi\Lixi\Resources\Types\TaxDeclarationDetails;
use Carbon\CarbonInterface;
use Illuminate\Support\Str;

class TrustApplicant extends LixiDataTransferObject implements Applicant
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?string $ABN;

    public ?ApplicantType $applicantType;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant\BeneficialOwner[]|null */
    public ?array $beneficialOwner;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant\Beneficiary[]|null */
    public ?array $beneficiary;

    public ?Business $business;

    public ?string $businessName;

    public ?YesNo $businessNameSameAsTrustName;

    public ?Contact $contact;

    public ?CountryCode $countryEstablished;

    public ?string $CRMReferenceNumber;

    public ?string $customerTypeCode;

    public ?string $customerTypeDescription;

    /** @var \App\Nodifi\Lixi\Resources\Types\DealingNumber[]|null */
    public ?array $dealingNumber;

    public ?DeclaredIncome $declaredIncome;

    public ?string $documentationType;

    public ?YesNo $established;

    public ?CarbonInterface $establishmentDate;

    public ?ExistingCustomer $existingCustomer;

    public ?FinancialAnalysis $financialAnalysis;

    public ?ForeignTaxAssociation $foreignTaxAssociation;

    public ?YesNo $governmentOrganisation;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant\Income[]|null */
    public ?array $income;

    public ?IncomePrevious $incomePrevious;

    public ?IncomePrior $incomePrior;

    public ?IncomeRecent $incomeRecent;

    public ?IncomeYearToDate $incomeYearToDate;

    public ?YesNo $isExistingCustomer;

    public ?string $LOSReferenceNumber;

    public ?int $numberOfBeneficiaries;

    public ?int $numberOfTrustees;

    public ?OecdCRSStatus $OECDCRSStatus;

    public ?YesNo $primaryApplicant;

    public ?int $serviceabilityCalculationYears;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant\Settlor[]|null */
    public ?array $settlor;

    public ?string $settlorName;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant\SourceOfWealth[]|null */
    public ?array $sourceOfWealth;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant\SourceOfWealthCountry[]|null */
    public ?array $sourceOfWealthCountry;

    public ?TaxDeclarationDetails $taxDeclarationDetails;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant\TrustDeedVariation[]|null */
    public ?array $trustDeedVariation;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant\Trustee[]|null */
    public ?array $trustee;

    public ?string $trustName;

    public ?TrustPurpose $trustPurpose;

    public ?TrustStructure $trustStructure;

    public ?CarbonInterface $vestingDate;

    public ?string $x_Accountant;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'OECDCRSStatus' => OecdCRSStatus::tryFrom(data_get($parameters, 'OECDCRSStatus')),
            'applicantType' => ApplicantType::tryFrom(data_get($parameters, 'applicantType')),
            'businessNameSameAsTrustName' => YesNo::tryFrom(data_get($parameters, 'businessNameSameAsTrustName')),
            'countryEstablished' => CountryCode::tryFrom(data_get($parameters, 'countryEstablished')),
            'established' => YesNo::tryFrom(data_get($parameters, 'established')),
            'establishmentDate' => $this->parseDate(data_get($parameters, 'establishmentDate')),
            'governmentOrganisation' => YesNo::tryFrom(data_get($parameters, 'governmentOrganisation')),
            'isExistingCustomer' => YesNo::tryFrom(data_get($parameters, 'isExistingCustomer')),
            'primaryApplicant' => YesNo::tryFrom(data_get($parameters, 'primaryApplicant')),
            'trustPurpose' => TrustPurpose::tryFrom(data_get($parameters, 'trustPurpose')),
            'trustStructure' => TrustStructure::tryFrom(data_get($parameters, 'trustStructure')),
            'vestingDate' => $this->parseDate(data_get($parameters, 'vestingDate')),
        ]));
    }

    public function toNodifi(): array
    {
        return [
            'kind_id' => BusinessKind::trust()->value,
            'external_reference' => trim($this->CRMReferenceNumber ?: '') ?: null,
            'abn_number' => $this->ABN,
            'business_legal_name' => $this->trustName ?: $this->businessName,
            'registered_business_name' => $this->businessName,
            'business_phone_number' => $this->contact?->officePhone?->number,
        ];
    }

    public function hasRelatedPerson(): bool
    {
        return filled($this->contact?->contactPerson?->x_ContactPerson);
    }

    public function isPrimaryApplicant(): bool
    {
        return $this->primaryApplicant?->equals(YesNo::yes()) ?: false;
    }

    public function isBusiness(): bool
    {
        return false;
    }

    public function isPerson(): bool
    {
        return false;
    }

    public function isSelfEmployed(): bool
    {
        return false;
    }

    public function isTrust(): bool
    {
        return true;
    }

    public function applicantType(): ApplicantType
    {
        return $this->applicantType;
    }

    public function businessName(): ?string
    {
        return $this->businessName;
    }

    public function contactFirstName(): ?string
    {
        return $this->contact?->contactPerson?->firstName ?: null;
    }

    public function contactLastName(): ?string
    {
        return $this->contact?->contactPerson?->surname ?: null;
    }

    public function contactEmail(): ?string
    {
        return $this->contact?->email ?: null;
    }

    public function contactMobile(): ?string
    {
        return Str::of($this->contact?->officeMobile ?: '')->toMobileNumber()->toString() ?: null;
    }

    public function contactHome(): ?string
    {
        return null;
    }

    public function contactOffice(): ?string
    {
        return $this->contact?->officePhone?->__toString() ?: null;
    }

    public function contactOther(): ?string
    {
        return $this->contactOffice();
    }

    public function relatedPerson(): string
    {
        return (string) $this->contact?->contactPerson?->x_ContactPerson;
    }

    public function references(): array
    {
        return [
            'x_Accountant',
        ];
    }
}
