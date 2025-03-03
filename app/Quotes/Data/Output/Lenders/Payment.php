<?php

declare(strict_types=1);

namespace App\Quotes\Data\Output\Lenders;

use App\Data\Data;
use App\Data\Mappers\KebabCaseMapper;
use App\Http\Helpers\Nodifi\Api\ProxyHelpers;
use Spatie\LaravelData\Attributes\MapOutputName;

#[MapOutputName(KebabCaseMapper::class)]
final class Payment extends Data
{
    public function __construct(
        public float $baseRate,
        public float $customerRate,
        public int $termInMonths,
        public float $monthlyPayment,
        public float $commissionIncGst,
        public float $bankFees,
        public float $brokerFee,
        public float $naf,
        public float $balloon,
        public float $accountFee,
        public float $riskFee,
        public float $ppsrFee,
        public float $comparisonRate,
    ) {}

    public static function fromArray(array $input): static
    {
        return new self(
            baseRate: (float) ($input['Base Rate'] ?? 0),
            customerRate: (float) ($input['Customer Rate'] ?? 0),
            termInMonths: $termInMonths = (int) ($input['Term in Months'] ?? 0),
            monthlyPayment: $monthlyPayment = (float) ($input['Monthly Payment'] ?? 0),
            commissionIncGst: (float) ($input['Commission Inc GST'] ?? 0),
            bankFees: (float) ($input['Bank Fees'] ?? 0),
            brokerFee: (float) ($input['Broker Fee'] ?? 0),
            naf: $naf = (float) ($input['NAF'] ?? 0),
            balloon: $balloon = (float) ($input['Balloon'] ?? 0),
            accountFee: (float) ($input['Account Fee'] ?? 0),
            riskFee: (float) ($input['Risk Fee'] ?? 0),
            ppsrFee: (float) ($input['PPSR Fee'] ?? 0),
            comparisonRate: round(ProxyHelpers::RATE($termInMonths, $monthlyPayment, $naf, $balloon) * 12 * 100, 2),
        );
    }
}
