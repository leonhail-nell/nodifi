<?php

declare(strict_types=1);

namespace App\Calculators\StatementsOfPosition\Data;

use App\Calculators\Data\CalculatorInput;
use App\Calculators\StatementsOfPosition\Requests\StatementOfPositionRequest;
use App\Calculators\StatementsOfPosition\StatementOfPositionKindMap;
use App\Models\Application\Business;
use App\Models\Application\Liability;
use App\Models\Application\Person;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class Input extends CalculatorInput
{
    public function __construct(
        public ?string $description,
        #[DataCollectionOf(AssetLiability::class)]
        public DataCollection $cash,
        #[DataCollectionOf(AssetLiability::class)]
        public DataCollection $property,
        #[DataCollectionOf(AssetLiability::class)]
        public DataCollection $business,
        #[DataCollectionOf(AssetLiability::class)]
        public DataCollection $investment,
        #[DataCollectionOf(AssetLiability::class)]
        public DataCollection $vehicle,
        #[DataCollectionOf(AssetLiability::class)]
        public DataCollection $other,
    ) {}

    public static function fromRequest(StatementOfPositionRequest $request): self
    {
        return new static(
            description: $request->input('description'),
            cash: AssetLiability::collection($request->input('cash')),
            property: AssetLiability::collection($request->input('property')),
            business: AssetLiability::collection($request->input('business')),
            investment: AssetLiability::collection($request->input('investment')),
            vehicle: AssetLiability::collection($request->input('vehicle')),
            other: AssetLiability::collection($request->input('other')),
        );
    }

    public static function fromBusiness(Business $business): self
    {
        /**
         * @var \Illuminate\Support\Collection<array-key, \App\Models\Application\Asset|\App\Models\Application\Liability> $assetsLiabilities
         */
        $assetsLiabilities = $business->assets
            ->concat($business->liabilities);

        return new self(
            description: null,
            cash: AssetLiability::collection(
                self::groupAssetLiabilities(
                    FinancialObject::collection(
                        ...$assetsLiabilities->filter->hasKind(...StatementOfPositionKindMap::cash())
                    )
                ),
            ),
            property: AssetLiability::collection(
                self::groupAssetLiabilities(
                    FinancialObject::collection(
                        ...$assetsLiabilities->filter->hasKind(...StatementOfPositionKindMap::property())
                    )
                ),
            ),
            business: AssetLiability::collection(
                self::groupAssetLiabilities(
                    FinancialObject::collection(
                        ...$assetsLiabilities->filter->hasKind(...StatementOfPositionKindMap::business())
                    )
                ),
            ),
            investment: AssetLiability::collection(
                self::groupAssetLiabilities(
                    FinancialObject::collection(
                        ...$assetsLiabilities->filter->hasKind(...StatementOfPositionKindMap::investment())
                    )
                ),
            ),
            vehicle: AssetLiability::collection(
                self::groupAssetLiabilities(
                    FinancialObject::collection(
                        ...$assetsLiabilities->filter->hasKind(...StatementOfPositionKindMap::vehicle())
                    )
                ),
            ),
            other: AssetLiability::collection(
                self::groupAssetLiabilities(
                    FinancialObject::collection(
                        ...$assetsLiabilities->filter->hasKind(...StatementOfPositionKindMap::other())
                    )
                ),
            ),
        );
    }

    public static function fromPerson(Person $person): self
    {
        $assetsLiabilities = $person->assets
            ->concat($person->liabilities);

        return new self(
            description: null,
            cash: AssetLiability::collection(
                self::groupAssetLiabilities(
                    FinancialObject::collection(
                        ...$assetsLiabilities->filter->hasKind(...StatementOfPositionKindMap::cash())
                    )
                ),
            ),
            property: AssetLiability::collection(
                self::groupAssetLiabilities(
                    FinancialObject::collection(
                        ...$assetsLiabilities->filter->hasKind(...StatementOfPositionKindMap::property())
                    )
                ),
            ),
            business: AssetLiability::collection(
                self::groupAssetLiabilities(
                    FinancialObject::collection(
                        ...$assetsLiabilities->filter->hasKind(...StatementOfPositionKindMap::business())
                    )
                ),
            ),
            investment: AssetLiability::collection(
                self::groupAssetLiabilities(
                    FinancialObject::collection(
                        ...$assetsLiabilities->filter->hasKind(...StatementOfPositionKindMap::investment())
                    )
                ),
            ),
            vehicle: AssetLiability::collection(
                self::groupAssetLiabilities(
                    FinancialObject::collection(
                        ...$assetsLiabilities->filter->hasKind(...StatementOfPositionKindMap::vehicle())
                    )
                ),
            ),
            other: AssetLiability::collection(
                self::groupAssetLiabilities(
                    FinancialObject::collection(
                        ...$assetsLiabilities->filter->hasKind(...StatementOfPositionKindMap::other())
                    )
                ),
            ),
        );
    }

    public static function fromHouseHold(Person $primaryPerson, Person $secondaryPerson): self
    {
        $assetsLiabilities = $primaryPerson->assets
            ->concat($primaryPerson->liabilities)
            ->concat($secondaryPerson->assets)
            ->concat($secondaryPerson->liabilities);

        return new self(
            description: null,
            cash: AssetLiability::collection(
                self::groupAssetLiabilities(
                    FinancialObject::collection(
                        ...($assetsLiabilities->filter->hasKind(...StatementOfPositionKindMap::cash()))
                    )
                ),
            ),
            property: AssetLiability::collection(
                self::groupAssetLiabilities(
                    FinancialObject::collection(
                        ...$assetsLiabilities->filter->hasKind(...StatementOfPositionKindMap::property())
                    )
                ),
            ),
            business: AssetLiability::collection(
                self::groupAssetLiabilities(
                    FinancialObject::collection(
                        ...$assetsLiabilities->filter->hasKind(...StatementOfPositionKindMap::business())
                    )
                ),
            ),
            investment: AssetLiability::collection(
                self::groupAssetLiabilities(
                    FinancialObject::collection(
                        ...$assetsLiabilities->filter->hasKind(...StatementOfPositionKindMap::investment())
                    )
                ),
            ),
            vehicle: AssetLiability::collection(
                self::groupAssetLiabilities(
                    FinancialObject::collection(
                        ...$assetsLiabilities->filter->hasKind(...StatementOfPositionKindMap::vehicle())
                    )
                ),
            ),
            other: AssetLiability::collection(
                self::groupAssetLiabilities(
                    FinancialObject::collection(
                        ...$assetsLiabilities->filter->hasKind(...StatementOfPositionKindMap::other())
                    )
                ),
            ),
        );
    }

    /**
     * @param  Collection<array-key, FinancialObject>  $financialObjects
     * @return array<AssetLiability>
     */
    private static function groupAssetLiabilities(Collection $financialObjects): array
    {
        return $financialObjects
            ->flatMap(fn (FinancialObject $financialObject): Collection => $financialObject->liabilities->count() > 0
                ? $financialObject->liabilities->map(
                    fn (Liability $liability, int $index): AssetLiability => new AssetLiability(
                        asset: $index === 0 ? AssetLiabilityValue::fromAsset($financialObject->asset) : new AssetLiabilityValue(null),
                        liability: AssetLiabilityValue::fromLiability($liability),
                    ))
                : collect([new AssetLiability(
                    asset: AssetLiabilityValue::fromAsset($financialObject->asset),
                    liability: new AssetLiabilityValue(null),
                )])
            )->all();
    }

    public function merge(Input $input): self
    {
        return new self(
            description: $input->description,
            cash: $this->filterEmptyRows($this->cash->merge($input->cash)),
            property: $this->filterEmptyRows($this->property->merge($input->property)),
            business: $this->filterEmptyRows($this->business->merge($input->business)),
            investment: $this->filterEmptyRows($this->investment->merge($input->investment)),
            vehicle: $this->filterEmptyRows($this->vehicle->merge($input->vehicle)),
            other: $this->filterEmptyRows($this->other->merge($input->other)),
        );
    }

    private function filterEmptyRows(DataCollection $collection): DataCollection
    {
        if (count($collection) < 2) {
            return $collection;
        }

        return $collection
            ->filter(fn (AssetLiability $assetLiability): bool => ! $assetLiability->isEmptyRow())
            ->values();
    }
}
