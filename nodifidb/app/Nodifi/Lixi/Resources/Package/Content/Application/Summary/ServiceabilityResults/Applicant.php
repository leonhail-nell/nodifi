<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults;

use App\Nodifi\Lixi\Concerns\Sequenced;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Applicant extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $x_Party;
}
