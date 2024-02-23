<?php

declare(strict_types=1);

namespace App\Enums\Applications;

enum BankruptcyStatus: string
{
    case DischargedBankrupt = 'Discharged Bankrupt';

    case DischargedPart9 = 'Discharged Part 9';

    case CurrentlyBankrupt = 'Currently Bankrupt';

    case CurrentlyPart9 = 'Currently in Part 9';

    public function isPart9(): bool
    {
        return in_array($this, [
            self::DischargedPart9,
            self::CurrentlyPart9,
        ]);
    }

    public function isDischarged(): bool
    {
        return in_array($this, [
            self::DischargedPart9,
            self::DischargedBankrupt,
        ]);
    }

    public function isCurrent(): bool
    {
        return in_array($this, [
            self::CurrentlyPart9,
            self::CurrentlyBankrupt,
        ]);
    }
}
