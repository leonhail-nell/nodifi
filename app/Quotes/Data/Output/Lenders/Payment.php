<?php

declare(strict_types=1);

namespace App\Quotes\Data\Output\Lenders;

use App\Data\Data;
use App\Data\Mappers\KebabCaseMapper;
use App\Data\Transformers\RoundingTransformer;
use App\Http\Helpers\Nodifi\Api\ProxyHelpers;
use Spatie\LaravelData\Attributes\MapOutputName;
use Spatie\LaravelData\Attributes\WithTransformer;

#[MapOutputName(KebabCaseMapper::class)]
final class Payment extends Data
{
    public function __construct(
        #[WithTransformer(RoundingTransformer::class)]
        public float $baseRate,
        #[WithTransformer(RoundingTransformer::class)]
        public float $customerRate,
        public int $termInMonths,
        #[WithTransformer(RoundingTransformer::class)]
        public float $monthlyPayment,
        #[WithTransformer(RoundingTransformer::class)]
        public float $commissionIncGst,
        #[WithTransformer(RoundingTransformer::class)]
        public float $bankFees,
        #[WithTransformer(RoundingTransformer::class)]
        public float $brokerFee,
        #[WithTransformer(RoundingTransformer::class)]
        public float $naf,
        #[WithTransformer(RoundingTransformer::class)]
        public float $balloon,
        #[WithTransformer(RoundingTransformer::class)]
        public float $accountFee,
        #[WithTransformer(RoundingTransformer::class)]
        public float $riskFee,
        #[WithTransformer(RoundingTransformer::class)]
        public float $ppsrFee,
        #[WithTransformer(RoundingTransformer::class)]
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
