<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\BusinessIncomeYearToDate\Addback;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\LixiDataTransferObject;

class OtherAddback extends LixiDataTransferObject
{
    use Sequenced;

    /** @var float|int|null */
    public $amount;

    public ?string $description;
}
