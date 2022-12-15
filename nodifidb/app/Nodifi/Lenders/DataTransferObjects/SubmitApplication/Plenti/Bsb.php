<?php

declare(strict_types=1);

namespace App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\Plenti;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Bsb extends FlexibleDataTransferObject
{
    public string $inputString;
}
