<?php

declare(strict_types=1);

namespace App\Calculators\StatementOfPosition;

use App\Calculators\StatementOfPosition\Data\Asset;
use App\Calculators\StatementOfPosition\Data\AssetCategory;
use App\Calculators\StatementOfPosition\Data\AssetTotal;
use App\Calculators\StatementOfPosition\Data\Input;
use App\Calculators\StatementOfPosition\Data\Liability;
use App\Calculators\StatementOfPosition\Data\LiabilityCategory;
use App\Calculators\StatementOfPosition\Data\LiabilityTotal;
use App\Calculators\StatementOfPosition\Data\Output;
use App\Nodifi\Money\Money;
use Illuminate\Support\Collection;

class StatementOfPosition
{
    public Input $input;

    public function __invoke(Input $input): Output
    {
        $this->input = $input;

        return new Output(
            applicants: $this->input->applicants,
            assets: $this->input->assets,
            liabilities: $this->input->liabilities,
            assetTotals: AssetTotal::collection($this->assetTotals()),
            liabilityTotals: LiabilityTotal::collection($this->liabilityTotals()),
            netPosition: $this->netPosition(),
            assetsAmount: $this->assetsAmount(),
            liabilitiesAmount: $this->liabilitiesAmount()
        );
    }

    private function assetTotals(): Collection
    {
        return $this->input->assets
            ->toCollection()
            ->groupBy(fn (Asset $asset) => $asset->category->value)
            ->map(fn (Collection $assets) => Money::make(0)->add(...$assets->map->amount))
            ->map(fn (Money $value, string $category) => new AssetTotal(
                category: AssetCategory::from($category),
                amount: $value,
            ))
            ->values();
    }

    private function assetsAmount(): Money
    {
        return Money::make(0)->add(...$this->assetTotals()->map->amount);
    }

    private function liabilitiesAmount(): Money
    {
        return Money::make(0)->add(...$this->liabilityTotals()->map->amount);
    }

    private function liabilityTotals()
    {
        return $this->input->liabilities
            ->toCollection()
            ->groupBy(fn (Liability $liability) => $liability->category->value)
            ->map(fn (Collection $liabilities) => Money::make(0)->add(...$liabilities->map->amount))
            ->map(fn (Money $value, string $category) => new LiabilityTotal(
                category: LiabilityCategory::from($category),
                amount: $value,
            ))
            ->values();
    }

    public function netPosition(): Money
    {
        return $this->liabilitiesAmount()->multipliedBy(-1)->add($this->assetsAmount());
    }
}
