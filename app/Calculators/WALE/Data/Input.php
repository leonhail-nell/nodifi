<?php

declare(strict_types=1);

namespace App\Calculators\WALE\Data;

use App\Calculators\Data\CalculatorInput;
use App\Calculators\WALE\Requests\WaleCalculatorRequest;
use App\Nodifi\Money\Money;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class Input extends CalculatorInput
{
    public function __construct(
        #[DataCollectionOf(Lease::class)]
        public DataCollection $leases,
        public ?string $name = '',
        public ?string $description = '',
    ) {}

    public static function fromWaleCalculatorRequest(WaleCalculatorRequest $request): self
    {
        return new self(
            name: $request->input('name') ?: '',
            description: $request->input('description') ?: '',
            leases: Lease::collect(
                $request->collect('leases')->map(
                    fn (array $lease) => new Lease(
                        address: $lease['address'] ?? '',
                        lettableArea: (string) ($lease['lettableArea'] ?? 0),
                        annualRent: Money::make($lease['annualRent'] ?? 0),
                        remainingTerm: (string) ($lease['remainingTerm'] ?? 0),
                    ),
                ),
                DataCollection::class,
            ),
        );
    }
}
