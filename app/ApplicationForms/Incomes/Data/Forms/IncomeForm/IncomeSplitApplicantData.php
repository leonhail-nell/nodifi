<?php

declare(strict_types=1);

namespace App\ApplicationForms\Incomes\Data\Forms\IncomeForm;

use App\Data\Data;
use App\Nodifi\Money\Money;

class IncomeSplitApplicantData extends Data
{
    public function __construct(
        public ?Money $amount,
        public ?int $percentage,
    ) {
    }

    public static function rules()
    {
        return [
            'amount' => [
                'numeric',
                'nullable',
            ],
            'percentage' => [
                'numeric',
                'nullable',
            ],
        ];
    }
}
