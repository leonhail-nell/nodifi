<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Data\Responses\DebtServicingRatios;

use App\Data\Data;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ServicingRatioData extends Data
{
    const EBITDAO_DEBT = 'Debt to EBITDAO';

    const SERVICE_DEBT = 'Debt Service Cover ("DSC")';

    const INTEREST_DEBT = 'Interest Cover ("ICR")';

    public function __construct(
        public string $label,
        #[DataCollectionOf(ServicingRatioValue::class)]
        public DataCollection $values,
    ) {
    }

    /**
     * @param \Illuminate\Support\Collection<array-key, string>
     * @param string[]
     */
    public static function fromServicingRatios(Collection $values, array $years, string $type): self
    {
        return new static(
            label: $type,
            values: ServicingRatioValue::collection(
                $values->map(fn (string $value, int $index) => new ServicingRatioValue(year: $years[$index], data: $value)),
            ),
        );
    }
}
