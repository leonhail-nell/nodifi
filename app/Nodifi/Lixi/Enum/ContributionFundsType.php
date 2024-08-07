<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self cash()
 * @method static self depositPaid()
 * @method static self existingEquity()
 * @method static self firstHomeOwnerGrant()
 * @method static self genuineSavings()
 * @method static self gift()
 * @method static self inheritance()
 * @method static self netProceedsFromSaleOfProperty()
 * @method static self other()
 * @method static self redraw()
 * @method static self saleOfNonRealEstateAsset()
 * @method static self securedVISA()
 * @method static self shortfallAccount()
 * @method static self superannuation()
 * @method static self termDeposit()
 * @method static self unsecuredBorrowing()
 * @method static bool isCash(int|string $value = null)
 * @method static bool isDepositPaid(int|string $value = null)
 * @method static bool isExistingEquity(int|string $value = null)
 * @method static bool isFirstHomeOwnerGrant(int|string $value = null)
 * @method static bool isGenuineSavings(int|string $value = null)
 * @method static bool isGift(int|string $value = null)
 * @method static bool isInheritance(int|string $value = null)
 * @method static bool isNetProceedsFromSaleOfProperty(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isRedraw(int|string $value = null)
 * @method static bool isSaleOfNonRealEstateAsset(int|string $value = null)
 * @method static bool isSecuredVISA(int|string $value = null)
 * @method static bool isShortfallAccount(int|string $value = null)
 * @method static bool isSuperannuation(int|string $value = null)
 * @method static bool isTermDeposit(int|string $value = null)
 * @method static bool isUnsecuredBorrowing(int|string $value = null)
 */
class ContributionFundsType extends Enum
{
    protected static function values(): array
    {
        return [
            'cash' => 'Cash',
            'depositPaid' => 'Deposit Paid',
            'existingEquity' => 'Existing Equity',
            'firstHomeOwnerGrant' => 'First Home Owner Grant',
            'genuineSavings' => 'Genuine Savings',
            'gift' => 'Gift',
            'inheritance' => 'Inheritance',
            'netProceedsFromSaleOfProperty' => 'Net Proceeds from Sale of Property',
            'other' => 'Other',
            'redraw' => 'Redraw',
            'saleOfNonRealEstateAsset' => 'Sale of Non Real Estate Asset',
            'securedVISA' => 'Secured VISA',
            'shortfallAccount' => 'Shortfall Account',
            'superannuation' => 'Superannuation',
            'termDeposit' => 'Term Deposit',
            'unsecuredBorrowing' => 'Unsecured Borrowing',
        ];
    }
}
