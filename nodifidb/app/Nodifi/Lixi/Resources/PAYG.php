<?php

namespace App\Nodifi\Lixi\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class PAYG extends FlexibleDataTransferObject
{
    public ?string $x_Employer;

    public ?string $basis;

    public ?string $occupation;

    public ?Duration $duration;

    public ?Income $income;
}
