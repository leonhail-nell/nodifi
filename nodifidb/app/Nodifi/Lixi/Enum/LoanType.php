<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self amortisingHomeLoan()
 * @method static self bridgingFinance()
 * @method static self chattelMortgage()
 * @method static self commercialBill()
 * @method static self commercialHirePurchase()
 * @method static self creditCard()
 * @method static self financeLease()
 * @method static self invoiceFinancingLoan()
 * @method static self lease()
 * @method static self lineofCredit()
 * @method static self lineofCreditHomeLoan()
 * @method static self marginLoan()
 * @method static self mortgageLoan()
 * @method static self novatedLease()
 * @method static self operatingLease()
 * @method static self otherLoan()
 * @method static self overdraft()
 * @method static self personalLoan()
 * @method static self reverseMortgage()
 * @method static self termLoan()
 * @method static self tradeFinanceLoan()
 *
 * @method static self isAmortisingHomeLoan(int|string $value = null)
 * @method static self isBridgingFinance(int|string $value = null)
 * @method static self isChattelMortgage(int|string $value = null)
 * @method static self isCommercialBill(int|string $value = null)
 * @method static self isCommercialHirePurchase(int|string $value = null)
 * @method static self isCreditCard(int|string $value = null)
 * @method static self isFinanceLease(int|string $value = null)
 * @method static self isInvoiceFinancingLoan(int|string $value = null)
 * @method static self isLease(int|string $value = null)
 * @method static self isLineofCredit(int|string $value = null)
 * @method static self isLineofCreditHomeLoan(int|string $value = null)
 * @method static self isMarginLoan(int|string $value = null)
 * @method static self isMortgageLoan(int|string $value = null)
 * @method static self isNovatedLease(int|string $value = null)
 * @method static self isOperatingLease(int|string $value = null)
 * @method static self isOtherLoan(int|string $value = null)
 * @method static self isOverdraft(int|string $value = null)
 * @method static self isPersonalLoan(int|string $value = null)
 * @method static self isReverseMortgage(int|string $value = null)
 * @method static self isTermLoan(int|string $value = null)
 * @method static self isTradeFinanceLoan(int|string $value = null)
 */
class LoanType extends Enum
{
    protected static function values(): array
    {
        return [
            'amortisingHomeLoan' => 'Amortising Home Loan',
            'bridgingFinance' => 'Bridging Finance',
            'chattelMortgage' => 'Chattel Mortgage',
            'commercialBill' => 'Commercial Bill',
            'commercialHirePurchase' => 'Commercial Hire Purchase',
            'creditCard' => 'Credit Card',
            'financeLease' => 'Finance Lease',
            'invoiceFinancingLoan' => 'Invoice Financing Loan',
            'lease' => 'Lease',
            'lineofCredit' => 'Line of Credit',
            'lineofCreditHomeLoan' => 'Line of Credit Home Loan',
            'marginLoan' => 'Margin Loan',
            'mortgageLoan' => 'Mortgage Loan',
            'novatedLease' => 'Novated Lease',
            'operatingLease' => 'Operating Lease',
            'otherLoan' => 'Other Loan',
            'overdraft' => 'Overdraft',
            'personalLoan' => 'Personal Loan',
            'reverseMortgage' => 'Reverse Mortgage',
            'termLoan' => 'Term Loan',
            'tradeFinanceLoan' => 'Trade Finance Loan',
        ];
    }
}
