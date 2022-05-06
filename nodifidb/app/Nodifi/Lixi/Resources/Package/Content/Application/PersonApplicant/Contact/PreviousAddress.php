<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Contact;

use App\Nodifi\Lixi\Resources\Duration;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class PreviousAddress extends FlexibleDataTransferObject
{
    public ?string $x_ResidentialAddress;

    public Duration $duration;
}
