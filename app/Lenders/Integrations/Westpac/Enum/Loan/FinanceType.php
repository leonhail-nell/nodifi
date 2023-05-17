<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\Loan;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum FinanceType: string implements HasLabel
{
    use Labellable;

    case CommercialLoan = 'CommercialLoan';

    case CommercialHirePurchase = 'CommercialHirePurchase';

    case FinanceLease = 'FinanceLease';

    case NovatedLease = 'NovatedLease';

    case Rental = 'Rental';

    public function label(): string
    {
        return match ($this) {
            static::CommercialLoan => 'Commercial Loan / Goods Loan',
            static::CommercialHirePurchase => 'Commercial Hire Purchase',
            static::FinanceLease => 'Finance Lease',
            static::NovatedLease => 'Novated Lease',
            static::Rental => 'Rental',
            default => $this->value
        };
    }
}
