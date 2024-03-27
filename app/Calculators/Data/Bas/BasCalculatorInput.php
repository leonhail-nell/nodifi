<?php

declare(strict_types=1);

namespace App\Calculators\Data\Bas;

use App\Calculators\Requests\BasCalculatorRequest;
use App\Data\Data;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;

class BasCalculatorInput extends Data
{
    public function __construct(
        #[DataCollectionOf(FiscalQuarter::class)]
        public DataCollection $fiscalQuarters,
    ) {
    }

    public static function fromRequest(BasCalculatorRequest $request): self
    {
        return new static(
            fiscalQuarters: FiscalQuarter::collection($request->input('fiscalQuarters'))
        );
    }
}
