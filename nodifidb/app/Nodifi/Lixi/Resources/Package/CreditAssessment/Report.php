<?php

namespace App\Nodifi\Lixi\Resources\Package\CreditAssessment;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Report extends FlexibleDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public $x_Party;

    public ?string $source;
}
