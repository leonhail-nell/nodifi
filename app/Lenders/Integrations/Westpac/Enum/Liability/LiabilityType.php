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
            self::HomeLoan => 'Home Loan',
            self::InvestmentLoan => 'Investment Loan',
            self::EFLoans => 'EF Loan',
            self::PersonalLoan => 'Personal Loan',
            self::NovatedLease => 'Novated Lease',
            self::CreditCards => 'Credit Card',
            self::Overdraft => 'Overdraft',
            self::BusinessLoan => 'Business Loan',
            self::TaxDebt => 'Tax Debt',
            self::Other => 'Other',
            default => $this->value
        };
    }
}
