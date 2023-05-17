<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\FinancialAssetFinancedGood;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum SubFinancedGoodType: string implements HasLabel
{
    use Labellable;

    case Cash = 'Cash';

    case Investment = 'Investment';

    case ManagedFunds = 'ManagedFunds';

    case PensionAccount = 'PensionAccount';

    case Receiveables = 'Receiveables';

    case SharesAndDebentures = 'SharesAndDebentures';

    case Superannuation = 'Superannuation';

    case TermDeposit = 'TermDeposit';

    case TransactionAccount = 'TransactionAccount';

    case OtherFinancialAsset = 'OtherFinancialAsset';

    public function label(): string
    {
        return match ($this) {
            static::Cash => 'Cash',
            static::Investment => 'Investment',
            static::ManagedFunds => 'Managed Funds',
            static::PensionAccount => 'Pension Account',
            static::Receiveables => 'Receiveables',
            static::SharesAndDebentures => 'Shares and Debentures',
            static::Superannuation => 'Superannuation',
            static::TermDeposit => 'Term Deposit',
            static::TransactionAccount => 'Transaction Account',
            static::OtherFinancialAsset => 'Other',
            default => $this->value
        };
    }
}
