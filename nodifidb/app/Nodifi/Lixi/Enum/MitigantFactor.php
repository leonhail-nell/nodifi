<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self applicationReflectsChanges()
 * @method static self coApplicantsIncome()
 * @method static self downsizeOfPrincipalResidence()
 * @method static self other()
 * @method static self reducingExpenditure()
 * @method static self saleOfAssets()
 * @method static self savingsOrSuperannuation()
 * @method static self securingAdditionalIncome()
 * @method static self usingSavings()
 *
 * @method static bool isApplicationReflectsChanges(int|string $value = null)
 * @method static bool isCoApplicantsIncome(int|string $value = null)
 * @method static bool isDownsizeOfPrincipalResidence(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isReducingExpenditure(int|string $value = null)
 * @method static bool isSaleOfAssets(int|string $value = null)
 * @method static bool isSavingsOrSuperannuation(int|string $value = null)
 * @method static bool isSecuringAdditionalIncome(int|string $value = null)
 * @method static bool isUsingSavings(int|string $value = null)
 */
class MitigantFactor extends Enum
{
    protected static function values(): array
    {
        return [
            'applicationReflectsChanges' => 'Application Reflects Changes',
            'coApplicantsIncome' => "Co-Applicant's Income",
            'downsizeOfPrincipalResidence' => 'Downsize of Principal Residence',
            'other' => 'Other',
            'reducingExpenditure' => 'Reducing Expenditure',
            'saleOfAssets' => 'Sale of Assets',
            'savingsOrSuperannuation' => 'Savings or Superannuation',
            'securingAdditionalIncome' => 'Securing Additional Income',
            'usingSavings' => 'Using Savings',
        ];
    }
}
