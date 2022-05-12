<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Enum\Polar;
use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\ApplicantType;
use App\Nodifi\Lixi\Enum\TypeOfIncorporation;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Business;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Contact;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\ExistingCustomer;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class CompanyApplicant extends FlexibleDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?string $x_Solicitor;

    public string $ABN;

    public ?string $ACN;

    public ?ApplicantType $applicantType;

    public ?string $businessName;

    public ?string $companyName;

    public ?DateTimeImmutable $dateRegistered;

    public ?Polar $governmentOrganisation;

    public ?Polar $localAgentOfForeignCompany;

    public ?int $numberOfCreditHistoryIssues;

    public Polar $primaryApplicant;

    public ?TypeOfIncorporation $typeOfIncorporation;

    public ?Business $business;

    public ?Contact $contact;

    public ?ExistingCustomer $existingCustomer;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\AntiMoneyLaundering[]|null */
    public ?array $antiMoneyLaundering;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\AuthorisedSignatory[]|null */
    public ?array $authorisedSignatory;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\CreditHistory[]|null */
    public ?array $creditHistory;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Director[]|null */
    public ?array $director;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Partner[]|null */
    public ?array $partner;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'applicantType' => ApplicantType::tryFrom(data_get($parameters, 'applicantType')),
            'dateRegistered' => $this->parseDate(data_get($parameters, 'dateRegistered')),
            'governmentOrganisation' => Polar::tryFrom(data_get($parameters, 'governmentOrganisation')),
            'localAgentOfForeignCompany' => Polar::tryFrom(data_get($parameters, 'localAgentOfForeignCompany')),
            'primaryApplicant' => Polar::tryFrom(data_get($parameters, 'primaryApplicant')),
            'typeOfIncorporation' => TypeOfIncorporation::tryFrom(data_get($parameters, 'typeOfIncorporation')),
        ]));
    }
}
