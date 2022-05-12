<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self cash()
 * @method static self investment()
 * @method static self managedFunds()
 * @method static self other()
 * @method static self pensionAccount()
 * @method static self receivables()
 * @method static self savingsAccount()
 * @method static self sharesandDebentures()
 * @method static self superannuation()
 * @method static self termDeposit()
 * @method static self transactionAccount()
 *
 * @method static self isCash(int|string $value = null)
 * @method static self isInvestment(int|string $value = null)
 * @method static self isManagedFunds(int|string $value = null)
 * @method static self isOther(int|string $value = null)
 * @method static self isPensionAccount(int|string $value = null)
 * @method static self isReceivables(int|string $value = null)
 * @method static self isSavingsAccount(int|string $value = null)
 * @method static self isSharesandDebentures(int|string $value = null)
 * @method static self isSuperannuation(int|string $value = null)
 * @method static self isTermDeposit(int|string $value = null)
 * @method static self isTransactionAccount(int|string $value = null)
 */
class FinancialAssetType extends Enum
{
    protected static function values(): array
    {
        return [
            'cash' => 'Cash',
            'investment' => 'Investment',
            'managedFunds' => 'Managed Funds',
            'other' => 'Other',
            'pensionAccount' => 'Pension Account',
            'receivables' => 'Receivables',
            'savingsAccount' => 'Savings Account',
            'sharesandDebentures' => 'Shares and Debentures',
            'superannuation' => 'Superannuation',
            'termDeposit' => 'Term Deposit',
            'transactionAccount' => 'Transaction Account',
        ];
    }
}
