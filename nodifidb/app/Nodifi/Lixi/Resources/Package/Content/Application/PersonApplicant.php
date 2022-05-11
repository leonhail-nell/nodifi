<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Contact;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\SubmittedPreviousApplicationToThisLender;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\SubmittedSimilarApplicationToOtherLenders;
use App\Nodifi\Lixi\Resources\PersonName;
use App\Nodifi\Lixi\Resources\Privacy;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class PersonApplicant extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public string $uniqueID;

    public ?string $x_Household;

    public string $applicantType;

    public ?string $citizenship;

    public ?string $countryOfBirth;

    public ?string $firstHomeBuyer;

    public ?string $gender;

    public ?string $primaryApplicant;

    public string $dateOfBirth;

    public ?string $directorOfNonBorrowingCompany;

    public ?string $localTaxResident;

    public string $maritalStatus;

    public ?string $residencyStatus;

    public Contact $contact;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment[] */
    public $employment;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\NonBorrowingCompany[]|null */
    public $nonBorrowingCompany;

    public PersonName $personName;

    public ?Privacy $privacy;

    /** @var \App\Nodifi\Lixi\Resources\ProofOfIdentity[]|null */
    public $proofOfIdentity;

    public ?string $aboriginalOrTorresStraitIslander;

    public ?string $hasAdditionalCitizenship;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\AdditionalCitizenship[]|null */
    public ?array $additionalCitizenship;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\AdditionalForeignResidency[]|null */
    public ?array $additionalForeignResidency;

    public ?SubmittedPreviousApplicationToThisLender $submittedPreviousApplicationToThisLender;

    public ?SubmittedSimilarApplicationToOtherLenders $submittedSimilarApplicationToOtherLenders;
}
