<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails;

use App\Nodifi\Lixi\Resources\Repayment;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class SalaryPackager extends FlexibleDataTransferObject
{
    public ?string $x_SalaryPackager;

    public ?Repayment $repayment;
}
