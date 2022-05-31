<?php

namespace App\Nodifi\Lixi\Actions;

use App\Http\Helpers\JsonApi\Resources;
use App\Nodifi\Lixi\Resources\Contracts\UniquelyIdentifiable;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;
use Illuminate\Support\Arr;

class AssociateRealEstateAsset extends LixiAction
{
    public function execute(): void
    {
        collect($this->getPackage()->application()->realEstateAsset)
            ->reject(fn (UniquelyIdentifiable $r) => blank($r->identifier()))
            ->reject(fn (UniquelyIdentifiable $r) => $this->hasFamResource($r->identifier()))
            ->each(function (RealEstateAsset $realEstateAsset) {
                $data = $realEstateAsset->toNodifi();

                if ($addressId = Arr::pull($data, 'address_id')) {
                    Arr::set($data, 'address_id', $this->getFamResource($addressId));
                }

                $this->setFamResource(
                    $realEstateAsset->identifier(),
                    /** @var \App\Models\Application\Asset $asset */
                    ($asset = $this->getApplication()->assets()->create(
                        Resources::getModel('assets')->forceFill($data)->toArray()
                    ))->getKey()
                );

                foreach (($realEstateAsset->encumbrance ?? []) as $encumbrance) {
                    /** @var \App\Models\Application\Liability $liability */
                    $liability = $this->getApplication()->liabilities()->create([
                        'kind_id' => optional($realEstateAsset->primaryPurpose)->liabilityKind(),
                        'liability_description' => collect([
                            optional($realEstateAsset->primaryPurpose)->toNodifi(),
                            optional($realEstateAsset->primaryUsage)->toNodifi(),
                            optional($encumbrance->encumbranceType)->toNodifi(),
                        ])->filter()->implode(' - '),
                    ]);

                    /** @var \App\Models\Application\Expense $expense */
                    $expense = $liability->expenses()->forceCreate([
                        'application_id' => $this->getApplication()->getKey(),
                        'kind_id' => optional($realEstateAsset->primaryPurpose)->expenseKind(),
                    ]);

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
}
