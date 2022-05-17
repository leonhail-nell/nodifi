<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\BusinessIncomeYearToDate\Addback;

use App\Nodifi\Lixi\Concerns\Sequenced;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class OtherAddback extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?float $amount;

    public ?string $description;
}
