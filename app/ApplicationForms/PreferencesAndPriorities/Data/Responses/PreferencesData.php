<?php

declare(strict_types=1);

namespace App\ApplicationForms\PreferencesAndPriorities\Data\Responses;

use App\Data\Data;
use App\Enums\LoanTerm;
use App\Enums\Settlement;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\PersonalLoanReason;
use App\Nodifi\Money\Money;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class PreferencesData extends Data
{
    public function __construct(
        public ?Money $preferredLoanAmount,
        public ?Money $preferredBalloon,
        public ?PersonalLoanReason $personalLoanReason,
        public ?LoanTerm $preferredTerm,
        public ?Settlement $preferredSettlement,
        public ?Money $preferredPayment,
        public ?Frequency $preferredFrequency,
        public ?bool $additionalPayments,
        public string $preferredLender,
        public string $lenderReason,
    ) {
    }
}
