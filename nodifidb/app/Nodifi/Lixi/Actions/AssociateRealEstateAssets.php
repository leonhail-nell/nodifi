<?php

namespace App\Nodifi\Lixi\Actions;

use App\Models\Application\Expense;
use App\Models\Application\Liability;
use App\Nodifi\Lixi\Concerns\AssociatesPeople;
use App\Nodifi\Lixi\Concerns\CreatesAssets;
use App\Nodifi\Lixi\Resources\Contracts\UniquelyIdentifiable;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;

class AssociateRealEstateAssets extends LixiAction
{
    use AssociatesPeople;
    use CreatesAssets;

    public function execute(): void
    {
        collect($this->getPackage()->application()->realEstateAsset)
            ->reject(fn (UniquelyIdentifiable $r) => blank($r->identifier()))
            ->reject(fn (UniquelyIdentifiable $r) => $this->hasFamResource($r->identifier()))
            ->each(function (RealEstateAsset $realEstateAsset) {
                $asset = $this->createAssetResource($realEstateAsset);

                foreach (($realEstateAsset->encumbrance ?? []) as $encumbrance) {
                    $liability = $this->createLiabilityResource($realEstateAsset, $encumbrance);
                    $expense = $this->createExpenseResource($realEstateAsset);

                    $asset->liabilities()->attach($liability);
                    $asset->expenses()->attach($expense);

                    $expense->liabilities()->attach($liability);

                    $this->associatePeople($realEstateAsset, $asset);
                    $this->associatePeople($realEstateAsset, $expense);
                    $this->associatePeople($realEstateAsset, $liability);
                }
            });
    }

    private function createLiabilityResource(RealEstateAsset $realEstateAsset, $encumbrance): Liability
    {
        return $this->getApplication()->liabilities()->create([
            'kind_id' => optional($realEstateAsset->primaryPurpose)->liabilityKind(),
            'liability_description' => collect([
                optional($realEstateAsset->primaryPurpose)->toNodifi(),
                optional($realEstateAsset->primaryUsage)->toNodifi(),
                optional($encumbrance->encumbranceType)->toNodifi(),
            ])->filter()->implode(' - '),
        ]);
    }

    private function createExpenseResource(RealEstateAsset $realEstateAsset): Expense
    {
        return $this->getApplication()->expenses()->create([
            'kind_id' => optional($realEstateAsset->primaryPurpose)->expenseKind(),
        ]);
    }
}
