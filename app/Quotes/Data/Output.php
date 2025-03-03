<?php

declare(strict_types=1);

namespace App\Quotes\Data;

use App\Data\Data;
use App\Data\Mappers\KebabCaseMapper;
use App\Http\Helpers\DataHelpers;
use Spatie\LaravelData\Attributes\MapOutputName;

#[MapOutputName(KebabCaseMapper::class)]
final class Output extends Data
{
    /**
     * @param  \App\Quotes\Data\Output\Lenders\Lender[]  $lenders
     */
    public function __construct(
        public array $lenders,
        public string $requiredAmount,
        public string $termYears,
        public float $interestRate,
        public float $brokerFee,
        public float $discountRate,
        public Output\Inputs $inputs,
    ) {}

    public static function fromArray(array $input): static
    {
        return new self(
            lenders: array_map(Output\Lenders\Lender::fromArray(...), $input['lenders'] ?? []),
            requiredAmount: (string) ($input['required_amount'] ?? 0),
            termYears: (string) ($input['term_years'] ?? 0),
            interestRate: (float) ($input['interest_rate'] ?? 0),
            brokerFee: (float) ($input['broker_fee'] ?? 0),
            discountRate: (float) ($input['discount_rate'] ?? 0),
            inputs: Output\Inputs::fromArray($input['inputs'] ?? []),
        );
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'lenders' => collect($this->lenders)->mapWithKeys(fn ($value, string $key) => [
                DataHelpers::toKebabCase($key) => $value->toArray(),
            ])->toArray(),
        ]);
    }
}
