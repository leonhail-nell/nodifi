<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\ProductPackage;

use App\Nodifi\Lixi\Concerns\Sequenced;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class LoanDetails extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $x_LoanDetails;
}
