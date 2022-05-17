<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;

use App\Nodifi\Lixi\Concerns\Sequenced;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Shareholder extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $x_Shareholder;

    public ?float $percentOwned;
}
