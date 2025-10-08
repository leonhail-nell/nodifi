<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum\ApplicantNccp;

use App\Enums\Concerns\TriesFromNull;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\Enum\Enum;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

/**
 * @method static self pension()
 * @method static self superannuation()
 * @method static self incomeFromOtherInvestments()
 * @method static self coApplicantsIncome()
 * @method static self other()
 * @method static bool isPension(int|string $value = null)
 * @method static bool isSuperannuation(int|string $value = null)
 * @method static bool isIncomeFromOtherInvestments(int|string $value = null)
 * @method static bool isCoApplicantsIncome(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 */
#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
class LoanRepaymentMethod extends Enum
{
    use TriesFromNull;

    protected static function values(): array
    {
        return [
            'pension' => 'Pension',
            'superannuation' => 'Superannuation',
            'incomeFromOtherInvestments' => 'Income from other investments',
            'coApplicantsIncome' => "Co-applicant's income",
            'other' => 'Other',
        ];
    }
}
