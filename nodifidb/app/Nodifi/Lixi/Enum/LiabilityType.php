<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self amortisingHomeLoan()
 * @method static self bridgingFinance()
 * @method static self carLoan()
 * @method static self commercialBill()
 * @method static self contingentLiability()
 * @method static self creditCard()
 * @method static self HECSHELP()
 * @method static self hirePurchase()
 * @method static self invoiceFinancingLoan()
 * @method static self lease()
 * @method static self lineOfCredit()
 * @method static self lineOfCreditHomeLoan()
 * @method static self loanAsGuarantor()
 * @method static self marginLoan()
 * @method static self mortgageLoan()
 * @method static self other()
 * @method static self otherLoan()
 * @method static self outstandingTaxation()
 * @method static self overdraft()
 * @method static self personalLoan()
 * @method static self storeCard()
 * @method static self termLoan()
 * @method static self tradeFinanceLoan()
 *
 * @method static bool isAmortisingHomeLoan(int|string $value = null)
 * @method static bool isBridgingFinance(int|string $value = null)
 * @method static bool isCarLoan(int|string $value = null)
 * @method static bool isCommercialBill(int|string $value = null)
 * @method static bool isContingentLiability(int|string $value = null)
 * @method static bool isCreditCard(int|string $value = null)
 * @method static bool isHECSHELP(int|string $value = null)
 * @method static bool isHirePurchase(int|string $value = null)
 * @method static bool isInvoiceFinancingLoan(int|string $value = null)
 * @method static bool isLease(int|string $value = null)
 * @method static bool isLineOfCredit(int|string $value = null)
 * @method static bool isLineOfCreditHomeLoan(int|string $value = null)
 * @method static bool isLoanAsGuarantor(int|string $value = null)
 * @method static bool isMarginLoan(int|string $value = null)
 * @method static bool isMortgageLoan(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isOtherLoan(int|string $value = null)
 * @method static bool isOutstandingTaxation(int|string $value = null)
 * @method static bool isOverdraft(int|string $value = null)
 * @method static bool isPersonalLoan(int|string $value = null)
 * @method static bool isStoreCard(int|string $value = null)
 * @method static bool isTermLoan(int|string $value = null)
 * @method static bool isTradeFinanceLoan(int|string $value = null)
 */
class LiabilityType extends Enum
{
    protected static function values(): array
    {
        return [
            'amortisingHomeLoan' => 'Amortising Home Loan',
            'bridgingFinance' => 'Bridging Finance',
            'carLoan' => 'Car Loan',
            'commercialBill' => 'Commercial Bill',
            'contingentLiability' => 'Contingent Liability',
            'creditCard' => 'Credit Card',
            'hirePurchase' => 'Hire Purchase',
            'invoiceFinancingLoan' => 'Invoice Financing Loan',
            'lease' => 'Lease',
            'lineOfCredit' => 'Line of Credit',
            'lineOfCreditHomeLoan' => 'Line of Credit Home Loan',
            'loanAsGuarantor' => 'Loan as Guarantor',
            'marginLoan' => 'Margin Loan',
            'mortgageLoan' => 'Mortgage Loan',
            'other' => 'Other',
            'otherLoan' => 'Other Loan',
            'outstandingTaxation' => 'Outstanding Taxation',
            'overdraft' => 'Overdraft',
            'personalLoan' => 'Personal Loan',
            'storeCard' => 'Store Card',
            'termLoan' => 'Term Loan',
            'tradeFinanceLoan' => 'Trade Finance Loan',
        ];
    }
}
