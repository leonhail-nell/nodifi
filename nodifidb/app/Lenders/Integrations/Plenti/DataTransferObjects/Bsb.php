<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Plenti\DataTransferObjects;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Bsb extends FlexibleDataTransferObject
{
    public string $inputString;
}
