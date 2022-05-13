<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Enum\Polar;
use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\ApplicantType;
use App\Nodifi\Lixi\Enum\CountryCode;
use App\Nodifi\Lixi\Enum\CreditStatus;
use App\Nodifi\Lixi\Enum\MaritalStatus;
use App\Nodifi\Lixi\Enum\ResidencyStatus;
use App\Nodifi\Lixi\Resources\Contact;
use App\Nodifi\Lixi\Resources\ExistingCustomer;
use App\Nodifi\Lixi\Resources\PersonName;
use App\Nodifi\Lixi\Resources\PowerOfAttorney;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class PersonApplicant extends FlexibleDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?string $x_Household;

    public ?ApplicantType $applicantType;

    public ?CountryCode $citizenship;

    public ?CountryCode $countryOfBirth;

    public ?CreditStatus $creditStatus;

    public ?DateTimeImmutable $dateOfBirth;

    public ?DateTimeImmutable $dateOfCitizenship;

    public ?Polar $firstHomeBuyer;

    public ?string $gender;

    public ?Polar $localAgentOfForeignCompany;

    public ?MaritalStatus $maritalStatus;

    public ?int $numberOfCreditHistoryIssues;

    public ?Polar $onBehalfOfUnincorporatedAssociation;

    public ?Polar $primaryApplicant;

    public ?CountryCode $principalForeignResidence;

    public ?ResidencyStatus $residencyStatus;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\AdditionalCitizenship[]|null */
    public ?array $additionalCitizenship;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\AdditionalForeignResidency[]|null */
    public ?array $additionalForeignResidency;

    /** @var \App\Nodifi\Lixi\Resources\AntiMoneyLaundering[]|null */
    public ?array $antiMoneyLaundering;

    public Contact $contact;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\CreditHistory[]|null */
    public ?array $creditHistory;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment[]|null */
    public ?array $employment;

    public ?ExistingCustomer $existingCustomer;

    public ?PersonName $personName;

    public ?PowerOfAttorney $powerOfAttorney;

    /** @var \App\Nodifi\Lixi\Resources\ProofOfIdentity[]|null */
    public ?array $proofOfIdentity;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\ProductPackage[]|null */
    public ?array $productPackage;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'applicantType' => ApplicantType::tryFrom(data_get($parameters, 'applicantType')),
            'citizenship' => CountryCode::tryFrom(data_get($parameters, 'citizenship')),
            'countryOfBirth' => CountryCode::tryFrom(data_get($parameters, 'countryOfBirth')),
            'creditStatus' => CreditStatus::tryFrom(data_get($parameters, 'creditStatus')),
            'dateOfBirth' => $this->parseDate(data_get($parameters, 'dateOfBirth')),
            'dateOfCitizenship' => $this->parseDate(data_get($parameters, 'dateOfCitizenship')),
            'firstHomeBuyer' => Polar::tryFrom(data_get($parameters, 'firstHomeBuyer')),
            'localAgentOfForeignCompany' => Polar::tryFrom(data_get($parameters, 'localAgentOfForeignCompany')),
            'maritalStatus' => MaritalStatus::tryFrom(data_get($parameters, 'maritalStatus')),
            'onBehalfOfUnincorporatedAssociation' => Polar::tryFrom(data_get($parameters, 'onBehalfOfUnincorporatedAssociation')),
            'primaryApplicant' => Polar::tryFrom(data_get($parameters, 'primaryApplicant')),
            'principalForeignResidence' => CountryCode::tryFrom(data_get($parameters, 'principalForeignResidence')),
            'residencyStatus' => ResidencyStatus::tryFrom(data_get($parameters, 'residencyStatus')),
        ]));
    }
}
