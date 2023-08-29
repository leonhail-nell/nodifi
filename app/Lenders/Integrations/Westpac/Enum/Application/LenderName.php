<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\Application;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;
use App\Enums\LenderSlug;
use App\Models\Application\Loan;

enum LenderName: string implements HasLabel
{
    use Labellable;

    case Westpac = 'Westpac';

    case BankOfMelbourne = 'BankOfMelbourne';

    case BankSA = 'BankSA';

    case StGeorge = 'StGeorge';

    case CapitalFinance = 'CapitalFinance';

    public static function fromLoan(Loan $loan): ?self
    {
        return match ($loan->actualLender?->slug) {
            LenderSlug::Capital->value => self::CapitalFinance,
            LenderSlug::Westpac->value => self::Westpac,
            default => null,
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::BankOfMelbourne => 'Bank Of Melbourne',
            self::BankSA => 'Bank SA',
            self::StGeorge => 'St George',
            self::CapitalFinance => 'Capital Finance',
            default => $this->value
        };
    }
}
