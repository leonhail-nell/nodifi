<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\ProductPackage;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class LoanDetails extends FlexibleDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?string $x_LoanDetails;
}
