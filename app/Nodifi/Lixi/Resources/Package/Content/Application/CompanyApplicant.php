<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Enum\Kinds\Business as BusinessKind;
use App\Nodifi\Enum\Kinds\Income;
use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\AbnStatus;
use App\Nodifi\Lixi\Enum\AcnStatus;
use App\Nodifi\Lixi\Enum\ApplicantType;
use App\Nodifi\Lixi\Enum\AuState;
use App\Nodifi\Lixi\Enum\BusinessStructureExcludingTrust;
use App\Nodifi\Lixi\Enum\CountryCode;
use App\Nodifi\Lixi\Enum\CreditStatus;
use App\Nodifi\Lixi\Enum\ExemptStatus;
use App\Nodifi\Lixi\Enum\FatcaStatusType;
use App\Nodifi\Lixi\Enum\OecdCRSStatus;
use App\Nodifi\Lixi\Enum\TypeOfIncorporation;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Contracts\Applicant;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Business;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Contact;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\DeclaredIncome;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\ExistingCustomer;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\FinancialAnalysis;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\IncomePrevious;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\IncomePrior;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\IncomeRecent;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\IncomeYearToDate;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Privacy;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\RelatedLegalEntities;
use App\Nodifi\Lixi\Resources\Types\ForeignTaxAssociation;
use App\Nodifi\Lixi\Resources\Types\ResponsibleLending;
use App\Nodifi\Lixi\Resources\Types\TaxDeclarationDetails;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class CompanyApplicant extends LixiDataTransferObject implements Applicant
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?string $ABN;

    public ?CarbonInterface $ABNActiveFrom;

    public ?CarbonInterface $ABNLookupDate;

    public ?AbnStatus $ABNStatus;

    public ?YesNo $ABNVerified;

    public ?string $ACN;

    public ?CarbonInterface $ACNActiveFrom;

    public ?CarbonInterface $ACNLookupDate;

    public ?AcnStatus $ACNStatus;

    public ?YesNo $allowDirectMarketing;

    public ?YesNo $allowThirdPartyDisclosure;

    public ?ApplicantType $applicantType;

    public ?string $ARBN;

    public ?string $ARSN;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\AuthorisedSignatory[]|null */
    public ?array $authorisedSignatory;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\BeneficialOwner[]|null */
    public ?array $beneficialOwner;

    public ?Business $business;

    public ?string $businessName;

    public ?YesNo $businessNameSameAsCompanyName;

    public ?BusinessStructureExcludingTrust $businessStructure;

    public ?string $companyName;

    public ?Contact $contact;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\CreditHistory[]|null */
    public ?array $creditHistory;

    public ?CreditStatus $creditStatus;

    public ?string $CRMReferenceNumber;

    public ?string $customerTypeCode;

    public ?string $customerTypeDescription;

    public ?CarbonInterface $dateRegistered;

    public ?DeclaredIncome $declaredIncome;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Director[]|null */
    public ?array $director;

    public ?string $exchangeListedOn;

    public ?ExemptStatus $exemptStatus;

    public ?ExistingCustomer $existingCustomer;

    public ?FatcaStatusType $FATCAStatus;

    public ?FinancialAnalysis $financialAnalysis;

    public ?ForeignTaxAssociation $foreignTaxAssociation;

    public ?string $GIIN;

    public ?YesNo $governmentOrganisation;

    public ?CarbonInterface $GSTRegisteredDate;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Income[]|null */
    public ?array $income;

    public ?IncomePrevious $incomePrevious;

    public ?IncomePrior $incomePrior;

    public ?IncomeRecent $incomeRecent;

    public ?IncomeYearToDate $incomeYearToDate;

    public ?YesNo $isExistingCustomer;

    public ?YesNo $isFinancialInstitution;

    public ?YesNo $isHoldingCompany;

    public ?string $licenceNumber;

    public ?YesNo $localAgentOfForeignCompany;

    public ?string $LOSReferenceNumber;

    public ?int $numberOfDirectors;

    public ?int $numberOfPartners;

    public ?int $numberOfShareholders;

    public ?OecdCRSStatus $OECDCRSStatus;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Partner[]|null */
    public ?array $partner;

    public ?YesNo $primaryApplicant;

    public ?Privacy $privacy;

    public ?YesNo $publicAuthority;

    public ?string $reasonForObtainingLoan;

    public ?YesNo $registeredForGST;

    public ?CountryCode $registeredInCountry;

    public ?AuState $registeredInState;

    public ?RelatedLegalEntities $relatedLegalEntities;

    public ?ResponsibleLending $responsibleLending;

    public ?int $serviceabilityCalculationYears;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Shareholder[]|null */
    public ?array $shareholder;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\SourceOfWealth[]|null */
    public ?array $sourceOfWealth;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\SourceOfWealthCountry[]|null */
    public ?array $sourceOfWealthCountry;

    public ?TaxDeclarationDetails $taxDeclarationDetails;

    public ?YesNo $tradingMoreThanTwoYears;

    public ?TypeOfIncorporation $typeOfIncorporation;

    public ?string $x_Accountant;

    public ?string $x_SoleTrader;

    public ?string $x_Solicitor;

    public ?string $x_TradeReference;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'ABNActiveFrom' => $this->parseDate(data_get($parameters, 'ABNActiveFrom')),
            'ABNLookupDate' => $this->parseDate(data_get($parameters, 'ABNLookupDate')),
            'ABNStatus' => AbnStatus::tryFrom(data_get($parameters, 'ABNStatus')),
            'ABNVerified' => YesNo::tryFrom(data_get($parameters, 'ABNVerified')),
            'ACNActiveFrom' => $this->parseDate(data_get($parameters, 'ACNActiveFrom')),
            'ACNLookupDate' => $this->parseDate(data_get($parameters, 'ACNLookupDate')),
            'ACNStatus' => AcnStatus::tryFrom(data_get($parameters, 'ACNStatus')),
            'FATCAStatus' => FatcaStatusType::tryFrom(data_get($parameters, 'FATCAStatus')),
            'GSTRegisteredDate' => $this->parseDate(data_get($parameters, 'GSTRegisteredDate')),
            'OECDCRSStatus' => OecdCRSStatus::tryFrom(data_get($parameters, 'OECDCRSStatus')),
            'allowDirectMarketing' => YesNo::tryFrom(data_get($parameters, 'allowDirectMarketing')),
            'allowThirdPartyDisclosure' => YesNo::tryFrom(data_get($parameters, 'allowThirdPartyDisclosure')),
            'applicantType' => ApplicantType::tryFrom(data_get($parameters, 'applicantType')),
            'businessNameSameAsCompanyName' => YesNo::tryFrom(data_get($parameters, 'businessNameSameAsCompanyName')),
            'businessStructure' => BusinessStructureExcludingTrust::tryFrom(data_get($parameters, 'businessStructure')),
            'creditStatus' => CreditStatus::tryFrom(data_get($parameters, 'creditStatus')),
            'dateRegistered' => $this->parseDate(data_get($parameters, 'dateRegistered')),
            'exemptStatus' => ExemptStatus::tryFrom(data_get($parameters, 'exemptStatus')),
            'governmentOrganisation' => YesNo::tryFrom(data_get($parameters, 'governmentOrganisation')),
            'isExistingCustomer' => YesNo::tryFrom(data_get($parameters, 'isExistingCustomer')),
            'isFinancialInstitution' => YesNo::tryFrom(data_get($parameters, 'isFinancialInstitution')),
            'isHoldingCompany' => YesNo::tryFrom(data_get($parameters, 'isHoldingCompany')),
            'localAgentOfForeignCompany' => YesNo::tryFrom(data_get($parameters, 'localAgentOfForeignCompany')),
            'primaryApplicant' => YesNo::tryFrom(data_get($parameters, 'primaryApplicant')),
            'publicAuthority' => YesNo::tryFrom(data_get($parameters, 'publicAuthority')),
            'registeredForGST' => YesNo::tryFrom(data_get($parameters, 'registeredForGST')),
            'registeredInCountry' => CountryCode::tryFrom(data_get($parameters, 'registeredInCountry')),
            'registeredInState' => AuState::tryFrom(data_get($parameters, 'registeredInState')),
            'tradingMoreThanTwoYears' => YesNo::tryFrom(data_get($parameters, 'tradingMoreThanTwoYears')),
            'typeOfIncorporation' => TypeOfIncorporation::tryFrom(data_get($parameters, 'typeOfIncorporation')),
        ]));
    }

    public function isPrimaryApplicant(): bool
    {
        return $this->primaryApplicant?->equals(YesNo::yes()) ?: false;
    }

    public function applicantType(): ApplicantType
    {
        return $this->applicantType;
    }

    public function hasRelatedPerson(): bool
    {
        return filled($this->contact?->contactPerson?->x_ContactPerson);
    }

    public function isBusiness(): bool
    {
        return true;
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
        return false;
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
        return $this->contact?->email;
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

    public function toNodifi(): array
    {
        return [
            'kind_id' => BusinessKind::company()->value,
            'external_reference' => trim($this->CRMReferenceNumber ?: '') ?: null,
            'abn_number' => $this->ABN,
            'acn_number' => $this->ACN,
            'date_registered_abn' => $this->ABNActiveFrom?->toDateString(),
            'date_registered_gst' => $this->GSTRegisteredDate?->toDateString(),
            'business_legal_name' => $this->companyName ?: $this->businessName,
            'business_phone_number' => $this->contact?->officePhone?->number,
            'registered_business_name' => $this->businessName,
            'nature_of_business' => $this->business?->industry,
        ];
    }

    /**
     * @return \Illuminate\Support\Collection<array-key, mixed>
     */
    public function income(): Collection
    {
        return collect([
            [
                'kind_id' => Income::businessIncome()->value,
                'abn' => $this->ABN,
                'business_name' => $this->businessName,
                'contact_person_direct_mobile' => $this->contact?->officeMobile->number ?? null,
                'income_period' => null,
                'reporting_period' => null,
                'start_date' => null,
                'end_date' => null,
                'profit_before_tax_annual' => $this->declaredIncome?->incomeAmount,
                'incomeable_type' => 'businesses',
                'incomeable_id' => $this->uniqueID,
            ],
        ]);
    }

    public function references(): array
    {
        return [
            'x_Accountant',
            'x_SoleTrader',
            'x_Solicitor',
            'x_TradeReference',
        ];
    }
}
