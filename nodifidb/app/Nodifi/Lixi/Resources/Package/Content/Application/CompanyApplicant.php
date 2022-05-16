<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Enum\Polar;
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
use App\Nodifi\Lixi\Enum\OecdCRSStatus;
use App\Nodifi\Lixi\Enum\TypeOfIncorporation;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Business;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Contact;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\ExistingCustomer;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\ForeignTaxAssociation;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class CompanyApplicant extends FlexibleDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    // References
    public ?string $x_Accountant;

    public ?string $x_Solicitor;

    public ?string $x_SoleTrader;

    public ?string $x_TradeReference;

    // Direct child attributes
    public string $ABN;

    public ?DateTimeImmutable $ABNActiveFrom;

    public ?DateTimeImmutable $ABNLookupDate;

    public ?AbnStatus $ABNStatus;

    public ?Polar $ABNVerified;

    public ?string $ACN;

    public ?DateTimeImmutable $ACNActiveFrom;

    public ?DateTimeImmutable $ACNLookupDate;

    public ?AcnStatus $ACNStatus;

    public ?string $ARBN;

    public ?string $ARSN;

    public ?Polar $allowDirectMarketing;

    public ?Polar $allowThirdPartyDisclosure;

    public ?ApplicantType $applicantType;

    public ?string $businessName;

    public ?Polar $businessNameSameAsCompanyName;

    public ?BusinessStructureExcludingTrust $businessStructure;

    public ?string $CRMReferenceNumber;

    public ?string $companyName;

    public ?CreditStatus $creditStatus;

    public ?string $customerTypeCode;

    public ?string $customerTypeDescription;

    public ?DateTimeImmutable $dateRegistered;

    public ?string $exchangeListedOn;

    public ?ExemptStatus $exemptStatus;

    public ?DateTimeImmutable $GSTRegisteredDate;

    public ?Polar $governmentOrganisation;

    public ?Polar $isExistingCustomer;

    public ?Polar $isHoldingCompany;

    public ?string $LOSReferenceNumber;

    public ?string $licenceNumber;

    public ?Polar $localAgentOfForeignCompany;

    public ?int $numberOfDirectors;

    public ?int $numberOfPartners;

    public ?int $numberOfShareholders;

    public ?OecdCRSStatus $OECDCRSStatus;

    public ?Polar $primaryApplicant;

    public ?Polar $publicAuthority;

    public ?string $reasonForObtainingLoan;

    public ?Polar $registeredForGST;

    public ?CountryCode $registeredInCountry;

    public ?AuState $registeredInState;

    public ?Polar $tradingMoreThanTwoYears;

    public ?TypeOfIncorporation $typeOfIncorporation;

    // Direct child elements
    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\AuthorisedSignatory[]|null */
    public ?array $authorisedSignatory;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\BeneficialOwner[]|null */
    public ?array $beneficialOwner;

    public ?Business $business;

    public ?Contact $contact;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\CreditHistory[]|null */
    public ?array $creditHistory;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\DeclaredIncome[]|null */
    public ?array $declaredIncome;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Director[]|null */
    public ?array $director;

    public ?ExistingCustomer $existingCustomer;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\FinancialAnalysis[]|null */
    public ?array $financialAnalysis;

    public ?ForeignTaxAssociation $foreignTaxAssociation;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Income[]|null */
    public ?array $income;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Partner[]|null */
    public ?array $partner;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'ABNActiveFrom' => $this->parseDate(data_get($parameters, 'ABNActiveFrom')),
            'ABNLookupDate' => $this->parseDate(data_get($parameters, 'ABNLookupDate')),
            'ABNStatus' => AbnStatus::tryFrom(data_get($parameters, 'ABNStatus')),
            'ABNVerified' => Polar::tryFrom(data_get($parameters, 'ABNVerified')),
            'ACNLookupDate' => $this->parseDate(data_get($parameters, 'ACNLookupDate')),
            'ACNStatus' => AcnStatus::tryFrom(data_get($parameters, 'ACNStatus')),
            'allowDirectMarketing' => Polar::tryFrom(data_get($parameters, 'allowDirectMarketing')),
            'allowThirdPartyDisclosure' => Polar::tryFrom(data_get($parameters, 'allowThirdPartyDisclosure')),
            'applicantType' => ApplicantType::tryFrom(data_get($parameters, 'applicantType')),
            'businessNameSameAsCompanyName' => Polar::tryFrom(data_get($parameters, 'businessNameSameAsCompanyName')),
            'businessStructure' => BusinessStructureExcludingTrust::tryFrom(data_get($parameters, 'businessStructure')),
            'creditStatus' => CreditStatus::tryFrom(data_get($parameters, 'creditStatus')),
            'dateRegistered' => $this->parseDate(data_get($parameters, 'dateRegistered')),
            'exemptStatus' => ExemptStatus::tryFrom(data_get($parameters, 'exemptStatus')),
            'GSTRegisteredDate' => $this->parseDate(data_get($parameters, 'GSTRegisteredDate')),
            'governmentOrganisation' => Polar::tryFrom(data_get($parameters, 'governmentOrganisation')),
            'isExistingCustomer' => Polar::tryFrom(data_get($parameters, 'isExistingCustomer')),
            'isHoldingCompany' => Polar::tryFrom(data_get($parameters, 'isHoldingCompany')),
            'localAgentOfForeignCompany' => Polar::tryFrom(data_get($parameters, 'localAgentOfForeignCompany')),
            'NZBNVerified' => Polar::tryFrom(data_get($parameters, 'NZBNVerified')),
            'OECDCRSStatus' => OecdCRSStatus::tryFrom(data_get($parameters, 'OECDCRSStatus')),
            'primaryApplicant' => Polar::tryFrom(data_get($parameters, 'primaryApplicant')),
            'publicAuthority' => Polar::tryFrom(data_get($parameters, 'publicAuthority')),
            'registeredForGST' => Polar::tryFrom(data_get($parameters, 'registeredForGST')),
            'registeredInCountry' => CountryCode::tryFrom(data_get($parameters, 'registeredInCountry')),
            'registeredInState' => AuState::tryFrom(data_get($parameters, 'registeredInState')),
            'tradingMoreThanTwoYears' => Polar::tryFrom(data_get($parameters, 'tradingMoreThanTwoYears')),
            'typeOfIncorporation' => TypeOfIncorporation::tryFrom(data_get($parameters, 'typeOfIncorporation')),
        ]));
    }
}
