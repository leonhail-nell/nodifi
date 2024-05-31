<?php

namespace App\Nodifi\Enum\Values;

use App\Enums\Concerns\TriesFromNull;

/**
 * @method static self previousFY()
 * @method static self currentFYYTD()
 * @method static self projected()
 * @method static bool isPreviousFY(int|string $value = null)
 * @method static bool isCurrentFYYTD(int|string $value = null)
 * @method static bool isProjected(int|string $value = null)
 */
class ReportingPeriod extends Value
{
    use TriesFromNull;
}
