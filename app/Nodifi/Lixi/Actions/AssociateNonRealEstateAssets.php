<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Actions;

use App\Nodifi\Lixi\Concerns\AssociatesOwnership;
use App\Nodifi\Lixi\Concerns\CreatesAssets;
use App\Nodifi\Lixi\Resources\Contracts\UniquelyIdentifiable;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

class AssociateNonRealEstateAssets extends LixiAction
{
    use AssociatesOwnership;
    use CreatesAssets;

    public function execute(): void
    {
        $securities = $this->getPackage()->securities()->pluck('x_Security');

        collect($this->getPackage()->application()->nonRealEstateAsset)
            ->reject(fn (UniquelyIdentifiable $r) => blank($r->identifier()))
            ->reject(fn (UniquelyIdentifiable $r) => $this->hasFamResource($r->identifier()))
            ->reject(fn (NonRealEstateAsset $r) => blank($r->resolveKind()))
            ->reject(fn (NonRealEstateAsset $r) => $securities->contains($r->identifier()))
            ->each(function (NonRealEstateAsset $nonRealEstateAsset) {
                $this->associateOwnership(
                    $nonRealEstateAsset->ownership(),
                    $this->createAssetResource($nonRealEstateAsset)
                );
            });
    }
}
