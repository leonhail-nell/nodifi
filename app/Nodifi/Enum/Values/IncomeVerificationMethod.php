<?php

declare(strict_types=1);

namespace App\Nodifi\Enum\Values;

/**
 * @method static self fullDocumentation()
 * @method static self noDocumentation()
 * @method static self selfDeclaration()
 * @method static bool isFullDocumentation(int|string $value = null)
 * @method static bool isNoDocumentation(int|string $value = null)
 * @method static bool isSelfDeclaration(int|string $value = null)
 */
class IncomeVerificationMethod extends Value
{
    protected static function values(): array
    {
        return [
            'fullDocumentation' => 'Full Documentation',
            'noDocumentation' => 'No Documentation',
            'selfDeclaration' => 'Self Declaration',
        ];
    }
}
