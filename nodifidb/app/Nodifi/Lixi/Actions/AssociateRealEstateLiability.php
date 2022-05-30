<?php

namespace App\Nodifi\Lixi\Actions;

use App\Http\Helpers\JsonApi\Resources;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;

class AssociateRealEstateLiability extends LixiAction
{
    public function execute(): void
    {
        collect($this->getPackage()->application()->realEstateAsset)
            ->whereKeyExists('encumbrance')
            ->map(function (RealEstateAsset $asset) {
                foreach ($asset->encumbrance as $encumbrance) {
                    /** @var \App\Model\Application\Liability $liability */
                    $liability = $this->getApplication()->liabilities()->create([
                        'kind_id' => optional($asset->primaryPurpose)->liabilityKind(),
                        'liability_description' => collect([
                            optional($asset->primaryPurpose)->toNodifi(),
                            optional($asset->primaryUsage)->toNodifi(),
                            optional($encumbrance->encumbranceType)->toNodifi(),
                        ])->filter()->implode(' - '),
                    ]);

                    if ($person = $this->getFamResource($asset->ownership()->keys()->first())) {
                        Resources::getModel('people')->forceFill([
                            'id' => $person,
                        ])->liabilities()->attach($liability);
                    }
                }
            });
    }
}
