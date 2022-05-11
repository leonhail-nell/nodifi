<?php

namespace App\Nodifi\Lixi\Resources;

use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\BusinessIncomePrevious;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\BusinessIncomeRecent;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class SelfEmployed extends FlexibleDataTransferObject
{
    public string $x_Employer;

    public string $ANZSCOOccupationCode;

    public string $occupation;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\BusinessIncome[]|null */
    public ?array $businessIncome;

    public ?BusinessIncomePrevious $businessIncomePrevious;

    public ?BusinessIncomeRecent $businessIncomeRecent;
}
