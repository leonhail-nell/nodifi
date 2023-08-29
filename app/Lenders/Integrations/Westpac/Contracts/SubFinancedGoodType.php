<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Contracts;

interface SubFinancedGoodType
{
    public static function from(int|string $value): SubFinancedGoodType;

    public static function tryFrom(int|string $value): ?SubFinancedGoodType;
}
