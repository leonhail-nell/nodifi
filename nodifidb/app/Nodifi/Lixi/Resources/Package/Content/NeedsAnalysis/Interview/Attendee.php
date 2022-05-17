<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Interview;

use App\Nodifi\Lixi\Concerns\Sequenced;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Attendee extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $x_Party;
}
