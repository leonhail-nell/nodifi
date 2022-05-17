<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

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
use App\Nodifi\Lixi\Enum\YesNo;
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
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class CompanyApplicant extends FlexibleDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?string $x_Accountant;

    public ?string $x_SoleTrader;

    public ?string $x_Solicitor;

    public ?string $x_TradeReference;

    public ?AbnStatus $ABNStatus;

    public ?AcnStatus $ACNStatus;

    public ?ApplicantType $applicantType;

    public ?AuState $registeredInState;

    public ?Business $business;

    public ?BusinessStructureExcludingTrust $businessStructure;

    public ?Contact $contact;

    public ?CountryCode $registeredInCountry;

    public ?CreditStatus $creditStatus;

    public ?DateTimeImmutable $ABNActiveFrom;

    public ?DateTimeImmutable $ABNLookupDate;

    public ?DateTimeImmutable $ACNActiveFrom;

    public ?DateTimeImmutable $ACNLookupDate;

    public ?DateTimeImmutable $GSTRegisteredDate;

    public ?DateTimeImmutable $dateRegistered;

    public ?DeclaredIncome $declaredIncome;

    public ?ExemptStatus $exemptStatus;

    public ?ExistingCustomer $existingCustomer;

    public ?FinancialAnalysis $financialAnalysis;

    public ?ForeignTaxAssociation $foreignTaxAssociation;

    public ?IncomePrevious $incomePrevious;

    public ?IncomePrior $incomePrior;

    public ?IncomeRecent $incomeRecent;

    public ?IncomeYearToDate $incomeYearToDate;

    public ?OecdCRSStatus $OECDCRSStatus;

    public ?Privacy $privacy;

    public ?RelatedLegalEntities $relatedLegalEntities;

    public ?ResponsibleLending $responsibleLending;

    public ?TaxDeclarationDetails $taxDeclarationDetails;

    public ?TypeOfIncorporation $typeOfIncorporation;

    public ?YesNo $ABNVerified;

    public ?YesNo $allowDirectMarketing;

    public ?YesNo $allowThirdPartyDisclosure;

    public ?YesNo $businessNameSameAsCompanyName;

    public ?YesNo $governmentOrganisation;

    public ?YesNo $isExistingCustomer;

    public ?YesNo $isHoldingCompany;

    public ?YesNo $localAgentOfForeignCompany;

    public ?YesNo $primaryApplicant;

    public ?YesNo $publicAuthority;

    public ?YesNo $registeredForGST;

    public ?YesNo $tradingMoreThanTwoYears;

    public ?int $numberOfDirectors;

    public ?int $numberOfPartners;

    public ?int $numberOfShareholders;

    public ?string $ABN;

    public ?string $ACN;

    public ?string $ARBN;

    public ?string $ARSN;

    public ?string $CRMReferenceNumber;

    public ?string $LOSReferenceNumber;

    public ?string $businessName;

    public ?string $companyName;

    public ?string $customerTypeCode;

    public ?string $customerTypeDescription;

    public ?string $exchangeListedOn;

    public ?string $licenceNumber;

    public ?string $reasonForObtainingLoan;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\AuthorisedSignatory[]|null */
    public ?array $authorisedSignatory;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\BeneficialOwner[]|null */
    public ?array $beneficialOwner;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\CreditHistory[]|null */
    public ?array $creditHistory;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Director[]|null */
    public ?array $director;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Income[]|null */
    public ?array $income;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Partner[]|null */
    public ?array $partner;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Shareholder[]|null */
    public ?array $shareholder;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\SourceOfWealth[]|null */
    public ?array $sourceOfWealth;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'ABNActiveFrom' => $this->parseDate(data_get($parameters, 'ABNActiveFrom')),
            'ABNLookupDate' => $this->parseDate(data_get($parameters, 'ABNLookupDate')),
            'ABNStatus' => AbnStatus::tryFrom(data_get($parameters, 'ABNStatus')),
            'ABNVerified' => YesNo::tryFrom(data_get($parameters, 'ABNVerified')),
            'ACNActiveFrom' => $this->parseDate(data_get($parameters, 'ACNActiveFrom')),
            'ACNLookupDate' => $this->parseDate(data_get($parameters, 'ACNLookupDate')),
            'ACNStatus' => AcnStatus::tryFrom(data_get($parameters, 'ACNStatus')),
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
}
