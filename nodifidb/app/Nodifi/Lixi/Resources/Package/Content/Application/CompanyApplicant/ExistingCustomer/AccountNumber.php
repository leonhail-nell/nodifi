<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\ExistingCustomer;

use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\ExistingCustomer\AccountNumber\BranchDomicile;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class AccountNumber extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public string $accountName;

    public string $accountNumber;

    public string $BSB;

    public string $financialInstitution;

    public BranchDomicile $branchDomicile;
}
