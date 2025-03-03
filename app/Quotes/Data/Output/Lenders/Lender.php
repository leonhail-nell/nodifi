<?php

declare(strict_types=1);

namespace App\Quotes\Data\Output\Lenders;

use App\Data\Data;
use App\Data\Mappers\KebabCaseMapper;
use App\Enums\YesNo;
use Spatie\LaravelData\Attributes\MapOutputName;

#[MapOutputName(KebabCaseMapper::class)]
final class Lender extends Data
{
    /**
     * @param  string[]  $supportingDocs
     */
    public function __construct(
        public string $name,
        public string $logoClass,
        public array $supportingDocs,
        public YesNo $quotable,
        public Payment $actualPayment,
        public Payment $baseRatePayment,
        public Payment $maxRatePayment,
        public ComparisonRate $comparisonRate,
        public Variables $variables,
        public string $model,
    ) {}

    public static function fromArray(array $input): self
    {
        return new self(
            name: (string) $input['name'],
            logoClass: (string) $input['logoClass'],
            supportingDocs: array_filter(array_map('trim', $input['supportingDocs'] ?? [])),
            quotable: YesNo::fromBooleanValue($input['quotable']) ?: YesNo::No,
            actualPayment: Payment::fromArray($input['actual_payment']),
            baseRatePayment: Payment::fromArray($input['base_rate_payment']),
            maxRatePayment: Payment::fromArray($input['max_rate_payment']),
            comparisonRate: ComparisonRate::fromArray($input['comparison_rate'] ?? []),
            variables: Variables::fromArray($input['variables']),
            model: $input['model'] ?? ''
        );
    }
}
