<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Actions;

use App\Nodifi\Lixi\Resources\Contracts\UniquelyIdentifiable;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;

class AssociateSecurities extends LixiAction
{
    public function execute(): void
    {
        $securities = $this->getPackage()->securities()->pluck('x_Security');

        collect($this->getPackage()->application()->nonRealEstateAsset)
            ->merge(collect($this->getPackage()->application()->realEstateAsset))
            ->filter(fn (UniquelyIdentifiable $asset) => $securities->contains($asset->identifier()))
            ->each(function (RealEstateAsset|NonRealEstateAsset $asset) {
                /** @var \App\Models\Application\Purchase */
                $security = $this->getApplication()->purchases()->create($asset->toSecurity());

                if (isset($asset->x_Address) && filled($asset->x_Address)) {
                    $security->address()->associate($this->getFamResource($asset->x_Address))->save();
                }
            });
    }
}
