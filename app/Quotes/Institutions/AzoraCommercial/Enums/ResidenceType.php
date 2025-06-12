<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\AzoraCommercial\Enums;

enum ResidenceType: string
{
    case Homeowner = 'Homeowner';

    case NonHomeowner = 'Non-Homeowner';

    public static function fromPropertyOwnership(bool $isPropertyOwner): self
    {
        return $isPropertyOwner ? self::Homeowner : self::NonHomeowner;
    }
}
