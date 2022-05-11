<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Resources\Acknowledgement;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Contact;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\MaritalStatusDetails;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\TaxDeclarationDetails;
use App\Nodifi\Lixi\Resources\PersonName;
use App\Nodifi\Lixi\Resources\Privacy;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class PersonApplicant extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public string $uniqueID;

    public ?string $x_Household;

    public ?string $CRMReferenceNumber;

    public ?string $LOSReferenceNumber;

    public string $applicantType;

    public ?string $citizenship;

    public ?string $countryOfBirth;

    public string $dateOfBirth;

    public ?string $dateOfCitizenship;

    public ?string $firstHomeBuyer;

    public ?string $gender;

    public ?string $primaryApplicant;

    public ?string $directorOfNonBorrowingCompany;

    public ?string $localTaxResident;

    public string $maritalStatus;

    public ?string $residencyStatus;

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

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment[] */
    public array $employment;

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
}
