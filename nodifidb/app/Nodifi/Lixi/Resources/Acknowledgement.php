<?php

namespace App\Nodifi\Lixi\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Acknowledgement extends FlexibleDataTransferObject
{
    public string $acknowledgement;

    public ?string $details;
}
