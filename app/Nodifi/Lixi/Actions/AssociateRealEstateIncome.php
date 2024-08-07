<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Actions;

use App\Nodifi\Lixi\Concerns\AssociatesIncome;

class AssociateRealEstateIncome extends LixiAction
{
    use AssociatesIncome;

    public function execute(): void
    {
        collect($this->getPackage()->application()->realEstateAsset)
            ->whereKeyExists('rentalIncome')
            ->map->income()
            ->values()
            ->each(fn ($income) => $this->associateIncome($income));
    }
}
