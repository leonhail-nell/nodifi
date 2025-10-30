<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum;

use App\Models\Application\Asset;
use App\Models\Application\Liability;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use InvalidArgumentException;

enum Owner: string
{
    case CoBorrower = 'Co-borrower';

    case Joint = 'Joint';

    case Primary = 'Primary';

    /**
     * @throws \InvalidArgumentException
     */
    public static function fromModel(Asset|Liability $entity): self
    {
        $fo = FinancialObject::from($entity);

        return match (true) {
            $fo->people()->count() > 1 => self::Joint,
            $fo->people()->first()?->isNonPrimaryApplicant() => self::CoBorrower,
            $fo->people()->first()?->isPrimaryApplicant() => self::Primary,
            default => throw new InvalidArgumentException('Financial object must have an owner.'),
        };
    }
}
