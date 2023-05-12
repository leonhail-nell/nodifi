<?php

declare(strict_types=1);

namespace App\DataTransferObjects;

use App\Nodifi\Concerns\Makeable;
use Spatie\DataTransferObject\DataTransferObject;

abstract class Lender extends DataTransferObject
{
    use Makeable;
}
