<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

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
 * @method static self isApplicationForHardshipWithExistingLender(int|string $value = null)
 * @method static self isArrears(int|string $value = null)
 * @method static self isBankruptcy(int|string $value = null)
 * @method static self isDefault(int|string $value = null)
 * @method static self isFinancialStressFromCurrentCommitments(int|string $value = null)
 * @method static self isInsolvency(int|string $value = null)
 * @method static self isJudgement(int|string $value = null)
 * @method static self isLegalProceeding(int|string $value = null)
 * @method static self isOther(int|string $value = null)
 * @method static self isSchemeOfArrangement(int|string $value = null)
 * @method static self isWrit(int|string $value = null)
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
