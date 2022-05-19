<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self addBorrower()
 * @method static self addGuarantee()
 * @method static self addGuaranteeSecurity()
 * @method static self addGuarantor()
 * @method static self addSecurity()
 * @method static self balanceIncrease()
 * @method static self changeAuthorityToOperate()
 * @method static self changeLoanTerm()
 * @method static self changeRepaymentAccount()
 * @method static self changeRepaymentAmount()
 * @method static self changeRepaymentDate()
 * @method static self changeRepaymentFrequency()
 * @method static self changeRepaymentType()
 * @method static self closeAccount()
 * @method static self interestRateDiscount()
 * @method static self lendingGuaranteeLimitDecrease()
 * @method static self lendingGuaranteeLimitIncrease()
 * @method static self limitIncrease()
 * @method static self reduceBalance()
 * @method static self reduceLimit()
 * @method static self releaseGuarantee()
 * @method static self releaseGuaranteeSecurity()
 * @method static self releaseGuarantor()
 * @method static self releaseSecurity()
 * @method static self removeBorrower()
 * @method static self splitAccount()
 * @method static self substituteGuaranteeSecurity()
 * @method static self substituteSecurity()
 * @method static self switchProduct()
 * @method static self updatePartyDetails()
 *
 * @method static bool isAddBorrower(int|string $value = null)
 * @method static bool isAddGuarantee(int|string $value = null)
 * @method static bool isAddGuaranteeSecurity(int|string $value = null)
 * @method static bool isAddGuarantor(int|string $value = null)
 * @method static bool isAddSecurity(int|string $value = null)
 * @method static bool isBalanceIncrease(int|string $value = null)
 * @method static bool isChangeAuthorityToOperate(int|string $value = null)
 * @method static bool isChangeLoanTerm(int|string $value = null)
 * @method static bool isChangeRepaymentAccount(int|string $value = null)
 * @method static bool isChangeRepaymentAmount(int|string $value = null)
 * @method static bool isChangeRepaymentDate(int|string $value = null)
 * @method static bool isChangeRepaymentFrequency(int|string $value = null)
 * @method static bool isChangeRepaymentType(int|string $value = null)
 * @method static bool isCloseAccount(int|string $value = null)
 * @method static bool isInterestRateDiscount(int|string $value = null)
 * @method static bool isLendingGuaranteeLimitDecrease(int|string $value = null)
 * @method static bool isLendingGuaranteeLimitIncrease(int|string $value = null)
 * @method static bool isLimitIncrease(int|string $value = null)
 * @method static bool isReduceBalance(int|string $value = null)
 * @method static bool isReduceLimit(int|string $value = null)
 * @method static bool isReleaseGuarantee(int|string $value = null)
 * @method static bool isReleaseGuaranteeSecurity(int|string $value = null)
 * @method static bool isReleaseGuarantor(int|string $value = null)
 * @method static bool isReleaseSecurity(int|string $value = null)
 * @method static bool isRemoveBorrower(int|string $value = null)
 * @method static bool isSplitAccount(int|string $value = null)
 * @method static bool isSubstituteGuaranteeSecurity(int|string $value = null)
 * @method static bool isSubstituteSecurity(int|string $value = null)
 * @method static bool isSwitchProduct(int|string $value = null)
 * @method static bool isUpdatePartyDetails(int|string $value = null)
 */
class VariationType extends Enum
{
    protected static function values(): array
    {
        return [
            'addBorrower' => 'Add Borrower',
            'addGuarantee' => 'Add Guarantee',
            'addGuaranteeSecurity' => 'Add Guarantee Security',
            'addGuarantor' => 'Add Guarantor',
            'addSecurity' => 'Add Security',
            'balanceIncrease' => 'Balance Increase',
            'changeAuthorityToOperate' => 'Change Authority to Operate',
            'changeLoanTerm' => 'Change Loan Term',
            'changeRepaymentAccount' => 'Change Repayment Account',
            'changeRepaymentAmount' => 'Change Repayment Amount',
            'changeRepaymentDate' => 'Change Repayment Date',
            'changeRepaymentFrequency' => 'Change Repayment Frequency',
            'changeRepaymentType' => 'Change Repayment Type',
            'closeAccount' => 'Close Account',
            'interestRateDiscount' => 'Interest Rate Discount',
            'lendingGuaranteeLimitDecrease' => 'Lending Guarantee Limit Decrease',
            'lendingGuaranteeLimitIncrease' => 'Lending Guarantee Limit Increase',
            'limitIncrease' => 'Limit Increase',
            'reduceBalance' => 'Reduce Balance',
            'reduceLimit' => 'Reduce Limit',
            'releaseGuarantee' => 'Release Guarantee',
            'releaseGuaranteeSecurity' => 'Release Guarantee Security',
            'releaseGuarantor' => 'Release Guarantor',
            'releaseSecurity' => 'Release Security',
            'removeBorrower' => 'Remove Borrower',
            'splitAccount' => 'Split Account',
            'substituteGuaranteeSecurity' => 'Substitute Guarantee Security',
            'substituteSecurity' => 'Substitute Security',
            'switchProduct' => 'Switch Product',
            'updatePartyDetails' => 'Update Party Details',
        ];
    }
}
