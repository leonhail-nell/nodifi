<?php

declare(strict_types=1);

namespace App\ExternalApi\Enums;

use App\Nodifi\Enum\Kinds;
use App\Scramble\Attributes\EnumFormat;

#[EnumFormat('labels')]
class Business extends Kinds\Business {}
