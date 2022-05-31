<?php

namespace App\Nodifi\Lixi\Actions;

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Asset;
use App\Models\Application\Expense;
use App\Models\Application\Liability;
use App\Nodifi\Lixi\Resources\Contracts\UniquelyIdentifiable;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;
use Illuminate\Support\Arr;

class AssociateRealEstateAssets extends LixiAction
{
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

                    if ($person = $this->getFamResource($realEstateAsset->ownership()->keys()->first())) {
                        $liability->people()->attach($person);
                        $expense->people()->attach($person);
                        $asset->people()->attach($person);
                    }
                }
            });
    }

    private function createAssetResource(RealEstateAsset $realEstateAsset): Asset
    {
        return tap($this->getApplication()->assets()->create(
            Resources::getModel('assets')->forceFill($this->prepareRealEstateAsset($realEstateAsset))->toArray()
        ), fn (Asset $asset) => $this->setFamResource($realEstateAsset->identifier(), $asset->getKey()));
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

    private function prepareRealEstateAsset(RealEstateAsset $realEstateAsset): array
    {
        return tap($realEstateAsset->toNodifi(), function (&$data) {
            if (! blank($addressId = Arr::pull($data, 'address_id'))) {
                Arr::set($data, 'address_id', $this->getFamResource($addressId));
            }
        });
    }
}
