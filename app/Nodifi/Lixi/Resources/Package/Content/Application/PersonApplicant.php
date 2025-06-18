<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Person as PersonKind;
use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\ApplicantType;
use App\Nodifi\Lixi\Enum\CountryCode;
use App\Nodifi\Lixi\Enum\CreditStatus;
use App\Nodifi\Lixi\Enum\EmploymentStatus;
use App\Nodifi\Lixi\Enum\Gender;
use App\Nodifi\Lixi\Enum\KinRelationship;
use App\Nodifi\Lixi\Enum\MaritalStatus;
use App\Nodifi\Lixi\Enum\ResidencyStatus;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Contracts\Applicant;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Contact;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\CreditHistory;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\DocumentationInstructions;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\ForeignEmployed;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\NotEmployed;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\PAYG;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\ExistingCustomer;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\GovernmentGuaranteeScheme;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\MaritalStatusDetails;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\NextOfKin;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\NominatedBorrower;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\PowerOfAttorney;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\PreviousName;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Privacy;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\PropertySoldToRecoverDebt;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\SeekingAdditionalFinanceForSecurityPurchase;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\ShareholderOrOfficerOfACompanyInDifficulties;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\SubmittedPreviousApplicationToThisLender;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\SubmittedSimilarApplicationToOtherLenders;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\UnsatisfiedJudgmentInCourt;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Will;
use App\Nodifi\Lixi\Resources\Types\ForeignTaxAssociation;
use App\Nodifi\Lixi\Resources\Types\PersonName;
use App\Nodifi\Lixi\Resources\Types\ResponsibleLending;
use App\Nodifi\Lixi\Resources\Types\TaxDeclarationDetails;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class PersonApplicant extends LixiDataTransferObject implements Applicant
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?YesNo $aboriginalOrTorresStraitIslander;

    public ?YesNo $accountsPreventedFromOverdraw;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\AdditionalCitizenship[]|null */
    public ?array $additionalCitizenship;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\AdditionalForeignResidency[]|null */
    public ?array $additionalForeignResidency;

    public ?ApplicantType $applicantType;

    public ?CountryCode $citizenship;

    public ?YesNo $companyDirector;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\ConcessionCard[]|null */
    public ?array $concessionCard;

    public ?Contact $contact;

    public ?CountryCode $countryOfBirth;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\CreditHistory[]|null */
    public ?array $creditHistory;

    public ?CreditStatus $creditStatus;

    public ?string $CRMReferenceNumber;

    public ?string $customerTypeCode;

    public ?string $customerTypeDescription;

    public ?CarbonInterface $dateOfBirth;

    public ?CarbonInterface $dateOfCitizenship;

    public ?YesNo $directorOfNonBorrowingCompany;

    public ?YesNo $discussedWithBeneficiaries;

    public ?DocumentationInstructions $documentationInstructions;

    public ?YesNo $eligibleForFHOG;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment[]|null */
    public ?array $employment;

    public ?ExistingCustomer $existingCustomer;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\FinancialSituationCheck[]|null */
    public ?array $financialSituationCheck;

    public ?YesNo $firstHomeBuyer;

    public ?YesNo $firstPropertyBuyer;

    public ?ForeignTaxAssociation $foreignTaxAssociation;

    public ?Gender $gender;

    public ?GovernmentGuaranteeScheme $governmentGuaranteeScheme;

    public ?YesNo $hasAdditionalCitizenship;

    public ?YesNo $hasAppliedForAustralianCitizenship;

    public ?YesNo $hasAppliedForPermanentResidencyVisa;

    public ?YesNo $hasAWill;

    public ?YesNo $hasPreviousName;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\IdentityCheck[]|null */
    public ?array $identityCheck;

    public ?YesNo $immigrant;

    public ?CarbonInterface $immigrationDate;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\IndependentAdvice[]|null */
    public ?array $independentAdvice;

    public ?YesNo $independentFinancialAdvice;

    public ?YesNo $independentLegalAdvice;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Insurance[]|null */
    public ?array $insurance;

    public ?YesNo $isExistingCustomer;

    public ?YesNo $isLenderStaff;

    public ?YesNo $jointNomination;

    public ?YesNo $jointStatementOfPosition;

    public ?YesNo $localAgentOfForeignCompany;

    public ?YesNo $localTaxResident;

    public ?string $LOSReferenceNumber;

    public ?MaritalStatus $maritalStatus;

    public ?MaritalStatusDetails $maritalStatusDetails;

    /** @var float|int|null */
    public $monthsInCurrentProfession;

    public ?string $mothersMaidenName;

    public ?NextOfKin $nextOfKin;

    public ?NominatedBorrower $nominatedBorrower;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\NonBorrowingCompany[]|null */
    public ?array $nonBorrowingCompany;

    public ?YesNo $onBehalfOfUnincorporatedAssociation;

    public ?YesNo $pensioner;

    public ?CarbonInterface $permanentResidencyDate;

    public ?PersonName $personName;

    public ?string $placeOfBirth;

    public ?YesNo $POAGranted;

    public ?PowerOfAttorney $powerOfAttorney;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\PreviousName[]|null */
    public ?array $previousName;

    public ?YesNo $primaryApplicant;

    public ?CountryCode $principalForeignResidence;

    public ?Privacy $privacy;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\ProofOfIdentity[]|null */
    public ?array $proofOfIdentity;

    public ?PropertySoldToRecoverDebt $propertySoldToRecoverDebt;

    public ?KinRelationship $relationshipToPrimaryApplicant;

    public ?ResidencyStatus $residencyStatus;

    public ?ResponsibleLending $responsibleLending;

    public ?SeekingAdditionalFinanceForSecurityPurchase $seekingAdditionalFinanceForSecurityPurchase;

    public ?ShareholderOrOfficerOfACompanyInDifficulties $shareholderOrOfficerOfACompanyInDifficulties;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\SourceOfFunds[]|null */
    public ?array $sourceOfFunds;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\SourceOfFundsCountry[]|null */
    public ?array $sourceOfFundsCountry;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\SourceOfWealth[]|null */
    public ?array $sourceOfWealth;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\SourceOfWealthCountry[]|null */
    public ?array $sourceOfWealthCountry;

    public ?SubmittedPreviousApplicationToThisLender $submittedPreviousApplicationToThisLender;

    public ?SubmittedSimilarApplicationToOtherLenders $submittedSimilarApplicationToOtherLenders;

    public ?TaxDeclarationDetails $taxDeclarationDetails;

    public ?CarbonInterface $temporaryVisaExpiryDate;

    public ?YesNo $underDuress;

    public ?YesNo $understandApplication;

    public ?UnsatisfiedJudgmentInCourt $unsatisfiedJudgmentInCourt;

    public ?string $visaSubclassCode;

    public ?string $visaSubclassDescription;

    public ?Will $will;

    /** @var float|int|null */
    public $yearsInCurrentProfession;

    public ?string $x_Accountant;

    public ?string $x_Household;

    public ?string $x_PersonalReference;

    public ?string $x_Solicitor;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'POAGranted' => YesNo::tryFrom(data_get($parameters, 'POAGranted')),
            'aboriginalOrTorresStraitIslander' => YesNo::tryFrom(data_get($parameters, 'aboriginalOrTorresStraitIslander')),
            'accountsPreventedFromOverdraw' => YesNo::tryFrom(data_get($parameters, 'accountsPreventedFromOverdraw')),
            'applicantType' => ApplicantType::tryFrom(data_get($parameters, 'applicantType')),
            'citizenship' => CountryCode::tryFrom(data_get($parameters, 'citizenship')),
            'companyDirector' => YesNo::tryFrom(data_get($parameters, 'companyDirector')),
            'countryOfBirth' => CountryCode::tryFrom(data_get($parameters, 'countryOfBirth')),
            'creditStatus' => CreditStatus::tryFrom(data_get($parameters, 'creditStatus')),
            'dateOfBirth' => $this->parseDate(data_get($parameters, 'dateOfBirth')),
            'dateOfCitizenship' => $this->parseDate(data_get($parameters, 'dateOfCitizenship')),
            'directorOfNonBorrowingCompany' => YesNo::tryFrom(data_get($parameters, 'directorOfNonBorrowingCompany')),
            'discussedWithBeneficiaries' => YesNo::tryFrom(data_get($parameters, 'discussedWithBeneficiaries')),
            'eligibleForFHOG' => YesNo::tryFrom(data_get($parameters, 'eligibleForFHOG')),
            'firstHomeBuyer' => YesNo::tryFrom(data_get($parameters, 'firstHomeBuyer')),
            'firstPropertyBuyer' => YesNo::tryFrom(data_get($parameters, 'firstPropertyBuyer')),
            'gender' => Gender::tryFrom(data_get($parameters, 'gender')),
            'hasAWill' => YesNo::tryFrom(data_get($parameters, 'hasAWill')),
            'hasAdditionalCitizenship' => YesNo::tryFrom(data_get($parameters, 'hasAdditionalCitizenship')),
            'hasAppliedForAustralianCitizenship' => YesNo::tryFrom(data_get($parameters, 'hasAppliedForAustralianCitizenship')),
            'hasAppliedForPermanentResidencyVisa' => YesNo::tryFrom(data_get($parameters, 'hasAppliedForPermanentResidencyVisa')),
            'hasPreviousName' => YesNo::tryFrom(data_get($parameters, 'hasPreviousName')),
            'immigrant' => YesNo::tryFrom(data_get($parameters, 'immigrant')),
            'immigrationDate' => $this->parseDate(data_get($parameters, 'immigrationDate')),
            'independentFinancialAdvice' => YesNo::tryFrom(data_get($parameters, 'independentFinancialAdvice')),
            'independentLegalAdvice' => YesNo::tryFrom(data_get($parameters, 'independentLegalAdvice')),
            'isExistingCustomer' => YesNo::tryFrom(data_get($parameters, 'isExistingCustomer')),
            'isLenderStaff' => YesNo::tryFrom(data_get($parameters, 'isLenderStaff')),
            'jointNomination' => YesNo::tryFrom(data_get($parameters, 'jointNomination')),
            'jointStatementOfPosition' => YesNo::tryFrom(data_get($parameters, 'jointStatementOfPosition')),
            'localAgentOfForeignCompany' => YesNo::tryFrom(data_get($parameters, 'localAgentOfForeignCompany')),
            'localTaxResident' => YesNo::tryFrom(data_get($parameters, 'localTaxResident')),
            'maritalStatus' => MaritalStatus::tryFrom(data_get($parameters, 'maritalStatus')),
            'onBehalfOfUnincorporatedAssociation' => YesNo::tryFrom(data_get($parameters, 'onBehalfOfUnincorporatedAssociation')),
            'pensioner' => YesNo::tryFrom(data_get($parameters, 'pensioner')),
            'permanentResidencyDate' => $this->parseDate(data_get($parameters, 'permanentResidencyDate')),
            'previousName' => array_of(PreviousName::class, data_get($parameters, 'previousName')) ?: null,
            'primaryApplicant' => YesNo::tryFrom(data_get($parameters, 'primaryApplicant')),
            'principalForeignResidence' => CountryCode::tryFrom(data_get($parameters, 'principalForeignResidence')),
            'relationshipToPrimaryApplicant' => KinRelationship::tryFrom(data_get($parameters, 'relationshipToPrimaryApplicant')),
            'residencyStatus' => ResidencyStatus::tryFrom(data_get($parameters, 'residencyStatus')),
            'temporaryVisaExpiryDate' => $this->parseDate(data_get($parameters, 'temporaryVisaExpiryDate')),
            'underDuress' => YesNo::tryFrom(data_get($parameters, 'underDuress')),
            'understandApplication' => YesNo::tryFrom(data_get($parameters, 'understandApplication')),
        ]));
    }

    public function hasRelatedPerson(): bool
    {
        return false;
    }

    public function isPrimaryApplicant(): bool
    {
        return $this->primaryApplicant?->equals(YesNo::yes()) ?: false;
    }

    public function applicantType(): ApplicantType
    {
        return $this->applicantType;
    }

    public function isBusiness(): bool
    {
        return false;
    }

    public function isPerson(): bool
    {
        return true;
    }

    public function isSelfEmployed(): bool
    {
        return $this->primaryEmployment() instanceof SelfEmployed;
    }

    public function isTrust(): bool
    {
        return false;
    }

    public function primaryEmployment(): ForeignEmployed|NotEmployed|PAYG|SelfEmployed|null
    {
        return collect($this->employment)->map(fn (Employment $employment) => match (true) {
            filled($employment->foreignEmployed) => $employment->foreignEmployed,
            filled($employment->notEmployed) => $employment->notEmployed,
            filled($employment->PAYG) => $employment->PAYG,
            filled($employment->selfEmployed) => $employment->selfEmployed,
            default => null,
        })->filter()->firstWhere('status', EmploymentStatus::primary());
    }

    public function businessName(): ?string
    {
        return null;
    }

    public function contactFirstName(): ?string
    {
        return $this->personName?->firstName;
    }

    public function contactLastName(): ?string
    {
        return $this->personName?->surname;
    }

    public function contactEmail(): ?string
    {
        return collect($this->contact?->emailAddress ?: [])->first()?->email ?: null;
    }

    public function contactMobile(): ?string
    {
        return Str::of($this->contact?->mobile ?: '')->toMobileNumber()->toString();
    }

    public function contactHome(): ?string
    {
        return $this->contact?->homePhone?->__toString() ?: null;
    }

    public function contactOffice(): ?string
    {
        return $this->contact?->workPhone?->__toString() ?: null;
    }

    public function contactOther(): ?string
    {
        return $this->contactHome();
    }

    public function relatedPerson(): string
    {
        return '';
    }

    public function wasPreviouslyBankrupt(): bool
    {
        return collect($this->creditHistory)->filter(fn (CreditHistory $history) => $history->isCurrent === YesNo::no()
            && $history->issue?->isBankruptcy()
        )->isNotEmpty();
    }

    public function toNodifi(): array
    {
        return [
            'kind_id' => PersonKind::individual()->value,
            'external_reference' => trim($this->CRMReferenceNumber ?: '') ?: null,
            'first_name' => data_get($this, 'personName.firstName') ?: null,
            'middle_name' => data_get($this, 'personName.middleNames') ?: null,
            'last_name' => data_get($this, 'personName.surname') ?: null,
            'date_of_birth' => $this->dateOfBirth?->toDateString(),
            'primary_country_of_citizenship' => $this->citizenship?->toNodifi(),
            'gender' => $this->gender?->toNodifi(),
            'marital_status' => $this->maritalStatus?->toNodifi(),
            'email' => data_get($this, 'contact.emailAddress.0.email'),
            'previous_bankrupt' => $this->wasPreviouslyBankrupt() ? YesNo::yes()->value : null,
            'mobile_phone' => Str::of($this->contact?->mobile?->number ?: '')
                ->toMobileNumber(replaceCountryPrefix: true)
                ->toString(),
        ];
    }

    /**
     * @return \Illuminate\Support\Collection<array-key, array-value>
     */
    public function income(): Collection
    {
        return collect($this->employment)
            ->map->toNodifi()
            ->flatten(1)
            ->sortByDesc('start_date')
            ->transform(fn ($income) => array_merge($income, [
                'incomeable_type' => Person::make()->getMorphClass(),
                'incomeable_id' => $this->uniqueID,
            ]))
            ->values();
    }

    public function references(): array
    {
        return [
            'x_Accountant',
            'x_Household',
            'x_PersonalReference',
            'x_Solicitor',
        ];
    }
}
