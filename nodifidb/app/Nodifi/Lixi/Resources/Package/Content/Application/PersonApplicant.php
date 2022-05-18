<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\ApplicantType;
use App\Nodifi\Lixi\Enum\CountryCode;
use App\Nodifi\Lixi\Enum\CreditStatus;
use App\Nodifi\Lixi\Enum\Gender;
use App\Nodifi\Lixi\Enum\KinRelationship;
use App\Nodifi\Lixi\Enum\MaritalStatus;
use App\Nodifi\Lixi\Enum\ResidencyStatus;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Contact;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\DocumentationInstructions;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\ExistingCustomer;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\MaritalStatusDetails;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\NextOfKin;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\NominatedBorrower;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\PowerOfAttorney;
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
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class PersonApplicant extends FlexibleDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?string $x_Accountant;

    public ?string $x_Household;

    public ?string $x_PersonalReference;

    public ?string $x_Solicitor;

    /** @var float|int|null */
    public $monthsInCurrentProfession;

    /** @var float|int|null */
    public $yearsInCurrentProfession;

    public ?ApplicantType $applicantType;

    public ?Contact $contact;

    public ?CountryCode $citizenship;

    public ?CountryCode $countryOfBirth;

    public ?CountryCode $principalForeignResidence;

    public ?CreditStatus $creditStatus;

    public ?DateTimeImmutable $dateOfBirth;

    public ?DateTimeImmutable $dateOfCitizenship;

    public ?DateTimeImmutable $immigrationDate;

    public ?DateTimeImmutable $permanentResidencyDate;

    public ?DateTimeImmutable $temporaryVisaExpiryDate;

    public ?DocumentationInstructions $documentationInstructions;

    public ?ExistingCustomer $existingCustomer;

    public ?ForeignTaxAssociation $foreignTaxAssociation;

    public ?Gender $gender;

    public ?KinRelationship $relationshipToPrimaryApplicant;

    public ?MaritalStatus $maritalStatus;

    public ?MaritalStatusDetails $maritalStatusDetails;

    public ?NextOfKin $nextOfKin;

    public ?NominatedBorrower $nominatedBorrower;

    public ?PersonName $personName;

    public ?PowerOfAttorney $powerOfAttorney;

    public ?Privacy $privacy;

    public ?PropertySoldToRecoverDebt $propertySoldToRecoverDebt;

    public ?ResidencyStatus $residencyStatus;

    public ?ResponsibleLending $responsibleLending;

    public ?SeekingAdditionalFinanceForSecurityPurchase $seekingAdditionalFinanceForSecurityPurchase;

    public ?ShareholderOrOfficerOfACompanyInDifficulties $shareholderOrOfficerOfACompanyInDifficulties;

    public ?SubmittedPreviousApplicationToThisLender $submittedPreviousApplicationToThisLender;

    public ?SubmittedSimilarApplicationToOtherLenders $submittedSimilarApplicationToOtherLenders;

    public ?TaxDeclarationDetails $taxDeclarationDetails;

    public ?UnsatisfiedJudgmentInCourt $unsatisfiedJudgmentInCourt;

    public ?Will $will;

    public ?YesNo $POAGranted;

    public ?YesNo $aboriginalOrTorresStraitIslander;

    public ?YesNo $accountsPreventedFromOverdraw;

    public ?YesNo $companyDirector;

    public ?YesNo $directorOfNonBorrowingCompany;

    public ?YesNo $discussedWithBeneficiaries;

    public ?YesNo $eligibleForFHOG;

    public ?YesNo $firstHomeBuyer;

    public ?YesNo $firstPropertyBuyer;

    public ?YesNo $hasAWill;

    public ?YesNo $hasAdditionalCitizenship;

    public ?YesNo $hasAppliedForAustralianCitizenship;

    public ?YesNo $hasAppliedForPermanentResidencyVisa;

    public ?YesNo $hasPreviousName;

    public ?YesNo $immigrant;

    public ?YesNo $independentFinancialAdvice;

    public ?YesNo $independentLegalAdvice;

    public ?YesNo $isExistingCustomer;

    public ?YesNo $isLenderStaff;

    public ?YesNo $jointNomination;

    public ?YesNo $jointStatementOfPosition;

    public ?YesNo $localAgentOfForeignCompany;

    public ?YesNo $localTaxResident;

    public ?YesNo $onBehalfOfUnincorporatedAssociation;

    public ?YesNo $primaryApplicant;

    public ?YesNo $underDuress;

    public ?YesNo $understandApplication;

    public ?string $CRMReferenceNumber;

    public ?string $LOSReferenceNumber;

    public ?string $customerTypeCode;

    public ?string $customerTypeDescription;

    public ?string $mothersMaidenName;

    public ?string $placeOfBirth;

    public ?string $visaSubclassCode;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\AdditionalCitizenship[]|null */
    public ?array $additionalCitizenship;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\AdditionalForeignResidency[]|null */
    public ?array $additionalForeignResidency;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\ConcessionCard[]|null */
    public ?array $concessionCard;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\CreditHistory[]|null */
    public ?array $creditHistory;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment[]|null */
    public ?array $employment;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\FinancialSituationCheck[]|null */
    public ?array $financialSituationCheck;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\IdentityCheck[]|null */
    public ?array $identityCheck;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\IndependentAdvice[]|null */
    public ?array $independentAdvice;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Insurance[]|null */
    public ?array $insurance;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\NonBorrowingCompany[]|null */
    public ?array $nonBorrowingCompany;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\PreviousName[]|null */
    public ?array $previousName;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\ProofOfIdentity[]|null */
    public ?array $proofOfIdentity;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\SourceOfFunds[]|null */
    public ?array $sourceOfFunds;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\SourceOfWealth[]|null */
    public ?array $sourceOfWealth;

    public function __construct(array $parameters = [])
    {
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
            'permanentResidencyDate' => $this->parseDate(data_get($parameters, 'permanentResidencyDate')),
            'primaryApplicant' => YesNo::tryFrom(data_get($parameters, 'primaryApplicant')),
            'principalForeignResidence' => CountryCode::tryFrom(data_get($parameters, 'principalForeignResidence')),
            'relationshipToPrimaryApplicant' => KinRelationship::tryFrom(data_get($parameters, 'relationshipToPrimaryApplicant')),
            'residencyStatus' => ResidencyStatus::tryFrom(data_get($parameters, 'residencyStatus')),
            'temporaryVisaExpiryDate' => $this->parseDate(data_get($parameters, 'temporaryVisaExpiryDate')),
            'underDuress' => YesNo::tryFrom(data_get($parameters, 'underDuress')),
            'understandApplication' => YesNo::tryFrom(data_get($parameters, 'understandApplication')),
        ]));
    }
}
