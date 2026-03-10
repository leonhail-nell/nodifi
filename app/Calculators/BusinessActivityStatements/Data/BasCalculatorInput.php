<?php

declare(strict_types=1);

namespace App\Calculators\BusinessActivityStatements\Data;

use App\Calculators\BusinessActivityStatements\Requests\BasCalculatorRequest;
use App\Calculators\Data\CalculatorInput;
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
    ) {}

    public static function fromRequest(BasCalculatorRequest $request): self
    {
        return new static(
            name: $request->input('name') ?: '',
            description: $request->input('description') ?: '',
            fiscalQuarters: FiscalQuarter::collect($request->input('fiscalQuarters'), DataCollection::class)
        );
    }
}
