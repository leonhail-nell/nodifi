<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Enum\Polar;
use App\Nodifi\Lixi\Resources\Acknowledgement;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Contact;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\MaritalStatusDetails;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\TaxDeclarationDetails;
use App\Nodifi\Lixi\Resources\PersonName;
use App\Nodifi\Lixi\Resources\Privacy;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class PersonApplicant extends FlexibleDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?string $x_Household;

    public ?string $CRMReferenceNumber;

    public ?string $LOSReferenceNumber;

    public string $applicantType;

    public ?string $citizenship;

    public ?string $countryOfBirth;

    public ?string $dateOfBirth;

    public ?string $dateOfCitizenship;

    public ?Polar $firstHomeBuyer;

    public ?string $gender;

    public ?Polar $hasPreviousName;

    public ?Polar $isExistingCustomer;

    public ?Polar $primaryApplicant;

    public ?string $directorOfNonBorrowingCompany;

    public ?string $localTaxResident;

    public string $maritalStatus;

    public ?string $residencyStatus;

    public ?Polar $understandApplication;

    public ?string $aboriginalOrTorresStraitIslander;

    public ?string $hasAdditionalCitizenship;

    public ?float $yearsInCurrentProfession;

    public Contact $contact;

    public PersonName $personName;

    public ?Privacy $privacy;

    public ?Acknowledgement $propertySoldToRecoverDebt;

    public ?Acknowledgement $seekingAdditionalFinanceForSecurityPurchase;

    public ?Acknowledgement $shareholderOrOfficerOfACompanyInDifficulties;

    public ?Acknowledgement $submittedPreviousApplicationToThisLender;

    public ?Acknowledgement $submittedSimilarApplicationToOtherLenders;

    public ?Acknowledgement $unsatisfiedJudgmentInCourt;

    public ?MaritalStatusDetails $maritalStatusDetails;

    public ?TaxDeclarationDetails $taxDeclarationDetails;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment[]|null */
    public ?array $employment;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\NonBorrowingCompany[]|null */
    public ?array $nonBorrowingCompany;

    /** @var \App\Nodifi\Lixi\Resources\ProofOfIdentity[]|null */
    public ?array $proofOfIdentity;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\AdditionalCitizenship[]|null */
    public ?array $additionalCitizenship;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\AdditionalForeignResidency[]|null */
    public ?array $additionalForeignResidency;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\IdentityCheck[]|null */
    public ?array $identityCheck;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\IndependentAdvice[]|null */
    public ?array $independentAdvice;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'firstHomeBuyer' => Polar::tryFrom(data_get($parameters, 'firstHomeBuyer')),
            'hasPreviousName' => Polar::tryFrom(data_get($parameters, 'hasPreviousName')),
            'isExistingCustomer' => Polar::tryFrom(data_get($parameters, 'isExistingCustomer')),
            'primaryApplicant' => Polar::tryFrom(data_get($parameters, 'primaryApplicant')),
            'understandApplication' => Polar::tryFrom(data_get($parameters, 'understandApplication')),
        ]));
    }
}
