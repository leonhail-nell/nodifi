<?php

declare(strict_types=1);

namespace App\Quotes\Data\Output\Lenders;

use App\Data\Data;
use App\Data\Mappers\KebabCaseMapper;
use Spatie\LaravelData\Attributes\MapOutputName;

#[MapOutputName(KebabCaseMapper::class)]
final class Variables extends Data
{
    public function __construct(
        public float $ppsr,
        public float $monthlyAccountFee,
        public float $setupRiskFee,
    ) {}

    public static function fromArray(array $input): static
    {
        return new self(
            ppsr: (float) ($input['ppsr'] ?? 0),
            monthlyAccountFee: (float) ($input['monthly_account_fee'] ?? 0),
            setupRiskFee: (float) ($input['setup_risk_fee'] ?? 0),
        );
    }
}
