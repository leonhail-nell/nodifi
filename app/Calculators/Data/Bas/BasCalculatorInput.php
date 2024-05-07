<?php

declare(strict_types=1);

namespace App\Calculators\Data\Bas;

use App\Calculators\Data\CalculatorInput;
use App\Calculators\Requests\BasCalculatorRequest;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class BasCalculatorInput extends CalculatorInput
{
    public function __construct(
        #[DataCollectionOf(FiscalQuarter::class)]
        public DataCollection $fiscalQuarters,
        public ?string $name = '',
        public ?string $description = '',
    ) {
    }

    public static function fromRequest(BasCalculatorRequest $request): self
    {
        return new static(
            name: $request->input('name') ?: '',
            description: $request->input('description') ?: '',
            fiscalQuarters: FiscalQuarter::collection($request->input('fiscalQuarters'))
        );
    }
}
