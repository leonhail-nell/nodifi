<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi;

use Spatie\Enum\Enum as BaseEnum;

class Enum extends BaseEnum
{
    /**
     * Return the string represenation for the selected value for the corresponding Nodifi enum value.
     *
     * For expenses, this returns the corresponding expense attribute to be set.
     */
    public function toNodifi(): ?string
    {
        return $this->value;
    }

    /**
     * Returns the element to find corresponding values from.
     *
     * If null, look at the current element.
     * If string, look for a child element.
     * If string with dot-notation, look at the package.
     */
    public function element(): ?string
    {
        return null;
    }

    /**
     * Returns the asset kind identifier for the selected value.
     */
    public function assetKind(): ?string
    {
        return null;
    }

    /**
     * Returns the expense kind identifier for the selected value.
     */
    public function expenseKind(): ?string
    {
        return null;
    }

    /**
     * Returns the income kind identifier for the selected value.
     */
    public function incomeKind(): ?string
    {
        return null;
    }

    /**
     * Returns the liability kind identifier for the selected value.
     */
    public function liabilityKind(): ?string
    {
        return null;
    }
}
