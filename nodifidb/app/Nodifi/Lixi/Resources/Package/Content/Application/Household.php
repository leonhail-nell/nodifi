<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Household extends FlexibleDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?int $numberOfDependants;
}
