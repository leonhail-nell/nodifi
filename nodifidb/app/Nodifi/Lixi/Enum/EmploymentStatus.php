<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self previous()
 * @method static self primary()
 * @method static self secondary()
 *
 * @method static bool isPrevious(int|string $value = null)
 * @method static bool isPrimary(int|string $value = null)
 * @method static bool isSecondary(int|string $value = null)
 */
class EmploymentStatus extends Enum
{
    public function toNodifi(): ?string
    {
        return Arr::get([
            'primary' => 'Current',
        ], $this->label) ?: $this->value;
    }

    protected static function values(): array
    {
        return [
            'previous' => 'Previous',
            'primary' => 'Primary',
            'secondary' => 'Secondary',
        ];
    }
}
