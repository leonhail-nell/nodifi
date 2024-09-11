<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Data\Responses;

use App\ApplicationForms\Data\Responses\AddressData;
use App\Data\Data;
use App\Enums\Kind;
use App\Models\Application\Asset;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class InvestmentPropertyFormData extends Data
{
    public function __construct(
        public $id,
        public Money $value,
        public ?AddressData $address,
        /** @var array<\App\ApplicationForms\AssetsAndLiabilities\Data\Responses\PropertyLiabilityData> */
        public array $liabilities,
        /** @var array<string> $assignedTo */
        public array $assignedTo,
        public Kind $assignedToKind,
        public ?InvestmentPropertyIncomeData $income,
    ) {}

    public static function fromAsset(Asset $asset): self
    {
        $financialObject = FinancialObject::from($asset);

        return new self(
            id: $asset->id,
            value: Money::make($asset->asset_value),
            address: AddressData::tryFrom($financialObject->address()),
            liabilities: $financialObject->liabilities
                ->map(PropertyLiabilityData::fromLiability(...))
                ->all(),
            assignedTo: $financialObject->isForPeople()
                ? $financialObject->people()->pluck('id')->all()
                : $financialObject->businesses()->pluck('id')->all(),
            assignedToKind: $financialObject->isForPeople()
                ? Kind::Person
                : Kind::Business,
            income: InvestmentPropertyIncomeData::tryFrom($financialObject->income),
        );
    }
}
