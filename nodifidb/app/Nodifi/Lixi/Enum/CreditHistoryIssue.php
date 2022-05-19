<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self applicationForHardshipWithExistingLender()
 * @method static self arrears()
 * @method static self bankruptcy()
 * @method static self default()
 * @method static self financialStressFromCurrentCommitments()
 * @method static self insolvency()
 * @method static self judgement()
 * @method static self legalProceeding()
 * @method static self other()
 * @method static self schemeOfArrangement()
 * @method static self writ()
 *
 * @method static bool isApplicationForHardshipWithExistingLender(int|string $value = null)
 * @method static bool isArrears(int|string $value = null)
 * @method static bool isBankruptcy(int|string $value = null)
 * @method static bool isDefault(int|string $value = null)
 * @method static bool isFinancialStressFromCurrentCommitments(int|string $value = null)
 * @method static bool isInsolvency(int|string $value = null)
 * @method static bool isJudgement(int|string $value = null)
 * @method static bool isLegalProceeding(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isSchemeOfArrangement(int|string $value = null)
 * @method static bool isWrit(int|string $value = null)
 */
class CreditHistoryIssue extends Enum
{
    protected static function values(): array
    {
        return [
            'applicationForHardshipWithExistingLender' => 'Application for Hardship with Existing Lender',
            'arrears' => 'Arrears',
            'bankruptcy' => 'Bankruptcy',
            'default' => 'Default',
            'financialStressFromCurrentCommitments' => 'Financial Stress from Current Commitments',
            'insolvency' => 'Insolvency',
            'judgement' => 'Judgement',
            'legalProceeding' => 'Legal Proceeding',
            'other' => 'Other',
            'schemeOfArrangement' => 'Scheme of Arrangement',
            'writ' => 'Writ',
        ];
    }
}
