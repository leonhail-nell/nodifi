<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\IncomeYearToDate\Addback;

use App\Nodifi\Lixi\Concerns\Sequenced;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class OtherAddback extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?float $amount;

    public ?string $description;
}
