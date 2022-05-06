<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Business;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Contact;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\ExistingCustomer;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class CompanyApplicant extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public string $uniqueID;

    public string $ABN;

    public string $allowDirectMarketing;

    public ?string $businessName;

    public string $businessNameSameAsCompanyName;

    public string $businessStructure;

    public string $companyName;

    public ?string $isExistingCustomer;

    public string $primaryApplicant;

    public string $publicAuthority;

    public Business $business;

    public Contact $contact;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Director[]|null */
    public $director;

    public ?ExistingCustomer $existingCustomer;
}
