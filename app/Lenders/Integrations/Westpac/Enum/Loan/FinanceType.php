<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\Loan;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;
use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\LoanType;

enum FinanceType: string implements HasLabel, Nodifiable
{
    use Labellable;
    use MapsToLender;

    case CommercialLoan = 'CommercialLoan';

    case CommercialHirePurchase = 'CommercialHirePurchase';

    case FinanceLease = 'FinanceLease';

    case NovatedLease = 'NovatedLease';

    case Rental = 'Rental';

    public static function map(): array
    {
        return [
            LoanType::assetFinance()->value => self::CommercialLoan->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return LoanType::class;
    }

    public function label(): string
    {
        return match ($this) {
            self::CommercialLoan => 'Commercial Loan / Goods Loan',
            self::CommercialHirePurchase => 'Commercial Hire Purchase',
            self::FinanceLease => 'Finance Lease',
            self::NovatedLease => 'Novated Lease',
            self::Rental => 'Rental',
            default => $this->value
        };
    }
}
