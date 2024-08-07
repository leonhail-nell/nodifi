<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self cash()
 * @method static self investment()
 * @method static self managedFunds()
 * @method static self other()
 * @method static self pensionAccount()
 * @method static self receivables()
 * @method static self savingsAccount()
 * @method static self sharesAndDebentures()
 * @method static self superannuation()
 * @method static self termDeposit()
 * @method static self transactionAccount()
 * @method static self trustBeneficialInterest()
 * @method static bool isCash(int|string $value = null)
 * @method static bool isInvestment(int|string $value = null)
 * @method static bool isManagedFunds(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isPensionAccount(int|string $value = null)
 * @method static bool isReceivables(int|string $value = null)
 * @method static bool isSavingsAccount(int|string $value = null)
 * @method static bool isSharesAndDebentures(int|string $value = null)
 * @method static bool isSuperannuation(int|string $value = null)
 * @method static bool isTermDeposit(int|string $value = null)
 * @method static bool isTransactionAccount(int|string $value = null)
 * @method static bool isTrustBeneficialInterest(int|string $value = null)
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
            'sharesAndDebentures' => 'Shares and Debentures',
            'superannuation' => 'Superannuation',
            'termDeposit' => 'Term Deposit',
            'transactionAccount' => 'Transaction Account',
            'trustBeneficialInterest' => 'Trust Beneficial Interest',
        ];
    }

    public function assetKind(): ?string
    {
        return [
            'cash' => '10-4',
            'investment' => '10-14',
            'managedFunds' => '10-10',
            'other' => '10-5',
            'pensionAccount' => '10-4',
            'receivables' => '10-8',
            'savingsAccount' => '10-4',
            'sharesAndDebentures' => '10-11',
            'superannuation' => '10-12',
            'termDeposit' => '10-5',
            'transactionAccount' => '10-4',
            'trustBeneficialInterest' => '10-8',
        ][$this->label] ?? null;
    }
}
