<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\Liability;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum LiabilityType: string implements HasLabel
{
    use Labellable;

    case HomeLoan = 'HomeLoan';

    case InvestmentLoan = 'InvestmentLoan';

    case EFLoans = 'EFLoans';

    case PersonalLoan = 'PersonalLoan';

    case NovatedLease = 'NovatedLease';

    case CreditCards = 'CreditCards';

    case Overdraft = 'Overdraft';

    case BusinessLoan = 'BusinessLoan';

    case TaxDebt = 'TaxDebt';

    case Other = 'Other';

    public function label(): string
    {
        return match ($this) {
            static::HomeLoan => 'Home Loan',
            static::InvestmentLoan => 'Investment Loan',
            static::EFLoans => 'EF Loan',
            static::PersonalLoan => 'Personal Loan',
            static::NovatedLease => 'Novated Lease',
            static::CreditCards => 'Credit Card',
            static::Overdraft => 'Overdraft',
            static::BusinessLoan => 'Business Loan',
            static::TaxDebt => 'Tax Debt',
            static::Other => 'Other',
            default => $this->value
        };
    }
}
