<?php

declare(strict_types=1);

namespace App\Nodifi\Support\PartTree;

use App\Nodifi\Enum\Kinds;

abstract class PartGroup
{
    public static function entityStructure(): array
    {
        return [
            Kinds\Part::applicant(),
            Kinds\Part::beneficialOwner(),
            Kinds\Part::director(),
            Kinds\Part::guarantor(),
            Kinds\Part::nonBorrowingSpouse(),
            Kinds\Part::partner(),
            Kinds\Part::trustee(),
            Kinds\Part::solicitor(),
            Kinds\Part::accountant(),
        ];
    }
}
