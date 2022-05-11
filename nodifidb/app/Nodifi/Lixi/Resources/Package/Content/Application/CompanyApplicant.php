<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Resources\Contact;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Business;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\DeclaredIncome;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\ExistingCustomer;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\IncomeRecent;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\IncomeYearToDate;
use App\Nodifi\Lixi\Resources\Privacy;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class CompanyApplicant extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public string $uniqueID;

    public string $ABN;

    public ?string $ABNVerified;

    public ?string $applicantType;

    public ?string $allowDirectMarketing;

    public ?string $businessName;

    public string $businessNameSameAsCompanyName;

    public string $businessStructure;

    public string $companyName;

    public ?string $creditStatus;

    public ?string $dateRegistered;

    public ?string $GSTRegisteredDate;

    public ?string $governmentOrganisation;

    public ?string $isExistingCustomer;

    public ?int $numberOfDirectors;

    public ?int $numberOfShareholders;

    public ?string $OECDCRSStatus;

    public string $primaryApplicant;

    public string $publicAuthority;

    public ?string $reasonForObtainingLoan;

    public ?string $registeredForGst;

    public ?string $registeredInCountry;

    public ?string $tradingMoreThanTwoYears;

    public ?string $typeOfIncorporation;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\AuthorisedSignatory[]|null */
    public ?array $authorisedSignatory;

    public Business $business;

    public Contact $contact;

    public ?DeclaredIncome $declaredIncome;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Director[]|null */
    public $director;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Income[]|null */
    public ?array $income;

    public ?IncomeRecent $incomeRecent;

    public ?IncomeYearToDate $incomeYearToDate;

    public ?Privacy $privacy;

    public ?ExistingCustomer $existingCustomer;
}
