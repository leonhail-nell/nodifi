<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;

use App\Nodifi\Lixi\Concerns\Sequenced;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Shareholder extends FlexibleDataTransferObject
{
    use Sequenced;

    /** @var float|int|null */
    public $percentOwned;

    public ?string $x_Shareholder;
}
