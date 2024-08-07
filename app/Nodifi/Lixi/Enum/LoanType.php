<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self amortisingHomeLoan()
 * @method static self bankGuarantee()
 * @method static self bridgingFinance()
 * @method static self chattelMortgage()
 * @method static self commercialBill()
 * @method static self commercialHirePurchase()
 * @method static self creditCard()
 * @method static self financeLease()
 * @method static self invoiceFinancingLoan()
 * @method static self lease()
 * @method static self lineOfCredit()
 * @method static self lineOfCreditHomeLoan()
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
 * @method static bool isAmortisingHomeLoan(int|string $value = null)
 * @method static bool isBankGuarantee(int|string $value = null)
 * @method static bool isBridgingFinance(int|string $value = null)
 * @method static bool isChattelMortgage(int|string $value = null)
 * @method static bool isCommercialBill(int|string $value = null)
 * @method static bool isCommercialHirePurchase(int|string $value = null)
 * @method static bool isCreditCard(int|string $value = null)
 * @method static bool isFinanceLease(int|string $value = null)
 * @method static bool isInvoiceFinancingLoan(int|string $value = null)
 * @method static bool isLease(int|string $value = null)
 * @method static bool isLineOfCredit(int|string $value = null)
 * @method static bool isLineOfCreditHomeLoan(int|string $value = null)
 * @method static bool isMarginLoan(int|string $value = null)
 * @method static bool isMortgageLoan(int|string $value = null)
 * @method static bool isNovatedLease(int|string $value = null)
 * @method static bool isOperatingLease(int|string $value = null)
 * @method static bool isOtherLoan(int|string $value = null)
 * @method static bool isOverdraft(int|string $value = null)
 * @method static bool isPersonalLoan(int|string $value = null)
 * @method static bool isReverseMortgage(int|string $value = null)
 * @method static bool isTermLoan(int|string $value = null)
 * @method static bool isTradeFinanceLoan(int|string $value = null)
 */
class LoanType extends Enum
{
    protected static function values(): array
    {
        return [
            'amortisingHomeLoan' => 'Amortising Home Loan',
            'bankGuarantee' => 'Bank Guarantee',
            'bridgingFinance' => 'Bridging Finance',
            'chattelMortgage' => 'Chattel Mortgage',
            'commercialBill' => 'Commercial Bill',
            'commercialHirePurchase' => 'Commercial Hire Purchase',
            'creditCard' => 'Credit Card',
            'financeLease' => 'Finance Lease',
            'invoiceFinancingLoan' => 'Invoice Financing Loan',
            'lease' => 'Lease',
            'lineOfCredit' => 'Line of Credit',
            'lineOfCreditHomeLoan' => 'Line of Credit Home Loan',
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
