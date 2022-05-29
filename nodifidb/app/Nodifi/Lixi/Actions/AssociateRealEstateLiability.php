<?php

namespace App\Nodifi\Lixi\Actions;

use App\Http\Helpers\JsonApi\Resources;
use App\Nodifi\Lixi\LixiTraveler;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;

class AssociateRealEstateLiability
{
    public function __invoke(LixiTraveler $traveler, callable $next)
    {
        collect($traveler->getPackage()->application()->realEstateAsset)
            ->whereKeyExists('encumbrance')
            ->map(function (RealEstateAsset $asset) use ($traveler) {
                foreach ($asset->encumbrance as $encumbrance) {
                    /** @var \App\Model\Application\Liability $liability */
                    $liability = $traveler->getApplication()->liabilities()->create([
                        'kind_id' => optional($asset->primaryPurpose)->liabilityKind(),
                        'liability_description' => collect([
                            optional($asset->primaryPurpose)->toNodifi(),
                            optional($asset->primaryUsage)->toNodifi(),
                            optional($encumbrance->encumbranceType)->toNodifi(),
                        ])->filter()->implode(' - '),
                    ]);

                    if ($person = $traveler->getFamResource($asset->ownership()->keys()->first())) {
                        Resources::getModel('people')->forceFill([
                            'id' => $person,
                        ])->liabilities()->attach($liability);
                    }
                }
            });

        return $next($traveler);
    }
}
