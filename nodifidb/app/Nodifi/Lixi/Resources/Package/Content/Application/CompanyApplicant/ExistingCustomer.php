<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ExistingCustomer extends FlexibleDataTransferObject
{
    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\ExistingCustomer\AccountNumber[] */
    public $accountNumber;
}
