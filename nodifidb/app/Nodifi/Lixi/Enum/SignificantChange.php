<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self anticipatedLargeExpenditure()
 * @method static self endOfContractOrLossOfEmployment()
 * @method static self extendedUnpaidLeave()
 * @method static self increasedDebtRepaymentsForAnExistingLoan()
 * @method static self leavingEmployment()
 * @method static self medicalTreatmentOrIllness()
 * @method static self other()
 * @method static self parentalLeave()
 * @method static self permanentDecreaseInExpense()
 * @method static self permanentDecreaseInIncome()
 * @method static self permanentIncreaseInExpense()
 * @method static self retirement()
 * @method static self temporaryDecreaseInExpense()
 * @method static self temporaryDecreaseInIncome()
 * @method static self temporaryIncreaseInExpense()
 *
 * @method static bool isAnticipatedLargeExpenditure(int|string $value = null)
 * @method static bool isEndOfContractOrLossOfEmployment(int|string $value = null)
 * @method static bool isExtendedUnpaidLeave(int|string $value = null)
 * @method static bool isIncreasedDebtRepaymentsForAnExistingLoan(int|string $value = null)
 * @method static bool isLeavingEmployment(int|string $value = null)
 * @method static bool isMedicalTreatmentOrIllness(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isParentalLeave(int|string $value = null)
 * @method static bool isPermanentDecreaseInExpense(int|string $value = null)
 * @method static bool isPermanentDecreaseInIncome(int|string $value = null)
 * @method static bool isPermanentIncreaseInExpense(int|string $value = null)
 * @method static bool isRetirement(int|string $value = null)
 * @method static bool isTemporaryDecreaseInExpense(int|string $value = null)
 * @method static bool isTemporaryDecreaseInIncome(int|string $value = null)
 * @method static bool isTemporaryIncreaseInExpense(int|string $value = null)
 */
class SignificantChange extends Enum
{
    protected static function values(): array
    {
        return [
            'anticipatedLargeExpenditure' => 'Anticipated Large Expenditure',
            'endOfContractOrLossOfEmployment' => 'End of Contract or Loss of Employment',
            'extendedUnpaidLeave' => 'Extended Unpaid Leave',
            'increasedDebtRepaymentsForAnExistingLoan' => 'Increased Debt Repayments for an Existing Loan',
            'leavingEmployment' => 'Leaving Employment',
            'medicalTreatmentOrIllness' => 'Medical Treatment or Illness',
            'other' => 'Other',
            'parentalLeave' => 'Parental Leave',
            'permanentDecreaseInExpense' => 'Permanent Decrease in Expense',
            'permanentDecreaseInIncome' => 'Permanent Decrease in Income',
            'permanentIncreaseInExpense' => 'Permanent Increase in Expense',
            'retirement' => 'Retirement',
            'temporaryDecreaseInExpense' => 'Temporary Decrease in Expense',
            'temporaryDecreaseInIncome' => 'Temporary Decrease in Income',
            'temporaryIncreaseInExpense' => 'Temporary Increase in Expense',
        ];
    }
}
