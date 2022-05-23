<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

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
    public function expenseKind(): ?string
    {
        return [
            'amortisingHomeLoan' => '11-6',
            'bridgingFinance' => '11-25',
            'carLoan' => '11-18',
            'commercialBill' => '11-33',
            'contingentLiability' => '11-33',
            'creditCard' => '11-11',
            'HECSHELP' => '11-32',
            'hirePurchase' => '11-21',
            'invoiceFinancingLoan' => '11-25',
            'lease' => '11-21',
            'lineOfCredit' => '11-13',
            'lineOfCreditHomeLoan' => '11-29',
            'loanAsGuarantor' => '11-24',
            'marginLoan' => '11-25',
            'mortgageLoan' => '11-6',
            'other' => '11-25',
            'otherLoan' => '11-25',
            'outstandingTaxation' => '11-34',
            'overdraft' => '11-14',
            'personalLoan' => '11-27',
            'storeCard' => '11-15',
            'termLoan' => '11-25',
            'tradeFinanceLoan' => '11-25',
        ][$this->label] ?? null;
    }

    public function liabilityKind(): ?string
    {
        return [
            'amortisingHomeLoan' => '13-21',
            'bridgingFinance' => '13-15',
            'carLoan' => '13-9',
            'commercialBill' => '13-24',
            'contingentLiability' => '13-24',
            'creditCard' => '13-3',
            'HECSHELP' => '13-23',
            'hirePurchase' => '13-11',
            'invoiceFinancingLoan' => '13-15',
            'lease' => '13-11',
            'lineOfCredit' => '13-5',
            'lineOfCreditHomeLoan' => '13-19',
            'loanAsGuarantor' => '13-14',
            'marginLoan' => '13-15',
            'mortgageLoan' => '13-21',
            'other' => '13-24',
            'otherLoan' => '13-15',
            'outstandingTaxation' => '13-25',
            'overdraft' => '13-6',
            'personalLoan' => '13-17',
            'storeCard' => '13-7',
            'termLoan' => '13-15',
            'tradeFinanceLoan' => '13-15',
        ][$this->label] ?? null;
    }

    protected static function values(): array
    {
        return [
            'amortisingHomeLoan' => 'Amortising Home Loan',
            'bridgingFinance' => 'Bridging Finance',
            'carLoan' => 'Car Loan',
            'commercialBill' => 'Commercial Bill',
            'contingentLiability' => 'Contingent Liability',
            'creditCard' => 'Credit Card',
            'HECSHELP' => 'HECS-HELP',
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
