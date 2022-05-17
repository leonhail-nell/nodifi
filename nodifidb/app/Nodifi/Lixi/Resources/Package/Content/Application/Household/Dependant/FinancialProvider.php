<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Household\Dependant;

use App\Nodifi\Lixi\Concerns\Sequenced;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class FinancialProvider extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $x_Party;
}
