<?php

namespace App\Nodifi\Lixi\Actions;

use App\Nodifi\Lixi\Concerns\AssociatesIncome;
use App\Nodifi\Lixi\LixiTraveler;

class AssociateRealEstateIncome
{
    use AssociatesIncome;

    protected LixiTraveler $traveler;

    public function __invoke(LixiTraveler $traveler, callable $next)
    {
        $this->traveler = $traveler;

        collect($this->traveler->getPackage()->application()->realEstateAsset)
            ->whereKeyExists('rentalIncome')
            ->map->income()
            ->values()
            ->each(fn ($income) => $this->associateIncome($income));

        return $next($traveler);
    }
}
