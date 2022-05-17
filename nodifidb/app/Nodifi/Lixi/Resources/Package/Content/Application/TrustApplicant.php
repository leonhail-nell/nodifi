<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\ApplicantType;
use App\Nodifi\Lixi\Enum\CountryCode;
use App\Nodifi\Lixi\Enum\OecdCRSStatus;
use App\Nodifi\Lixi\Enum\TrustPurpose;
use App\Nodifi\Lixi\Enum\TrustStructure;
use App\Nodifi\Lixi\Enum\YesNo;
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
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class TrustApplicant extends FlexibleDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?string $x_Accountant;

    public ?ApplicantType $applicantType;

    public ?Business $business;

    public ?Contact $contact;

    public ?CountryCode $countryEstablished;

    public ?DateTimeImmutable $establishmentDate;

    public ?DateTimeImmutable $vestingDate;

    public ?DeclaredIncome $declaredIncome;

    public ?ExistingCustomer $existingCustomer;

    public ?FinancialAnalysis $financialAnalysis;

    public ?ForeignTaxAssociation $foreignTaxAssociation;

    public ?IncomePrevious $incomePrevious;

    public ?IncomePrior $incomePrior;

    public ?IncomeRecent $incomeRecent;

    public ?IncomeYearToDate $incomeYearToDate;

    public ?OecdCRSStatus $OECDCRSStatus;

    public ?TaxDeclarationDetails $taxDeclarationDetails;

    public ?TrustPurpose $trustPurpose;

    public ?TrustStructure $trustStructure;

    public ?YesNo $businessNameSameAsTrustName;

    public ?YesNo $established;

    public ?YesNo $governmentOrganisation;

    public ?YesNo $isExistingCustomer;

    public ?YesNo $primaryApplicant;

    public ?int $numberOfBeneficiaries;

    public ?int $numberOfTrustees;

    public ?string $ABN;

    public ?string $CRMReferenceNumber;

    public ?string $LOSReferenceNumber;

    public ?string $businessName;

    public ?string $customerTypeCode;

    public ?string $customerTypeDescription;

    public ?string $documentationType;

    public ?string $settlorName;

    public ?string $trustName;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant\BeneficialOwner[]|null */
    public ?array $beneficialOwner;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant\Beneficiary[]|null */
    public ?array $beneficiary;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant\Income[]|null */
    public ?array $income;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant\Settlor[]|null */
    public ?array $settlor;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant\SourceOfWealth[]|null */
    public ?array $sourceOfWealth;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant\TrustDeedVariation[]|null */
    public ?array $trustDeedVariation;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant\Trustee[]|null */
    public ?array $trustee;

    /** @var \App\Nodifi\Lixi\Resources\Types\DealingNumber[]|null */
    public ?array $dealingNumber;

    public function __construct(array $parameters = [])
    {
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
}
