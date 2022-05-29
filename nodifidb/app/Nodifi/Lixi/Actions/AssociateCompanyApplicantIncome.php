<?php

namespace App\Nodifi\Lixi\Actions;

use App\Nodifi\Lixi\Concerns\AssociatesIncome;
use App\Nodifi\Lixi\LixiTraveler;

class AssociateCompanyApplicantIncome
{
    use AssociatesIncome;

    protected LixiTraveler $traveler;

    public function __invoke(LixiTraveler $traveler, callable $next)
    {
        $this->traveler = $traveler;

        collect($this->traveler->getPackage()->application()->companyApplicant)
            ->map->income()
            ->flatten(1)
            ->each(fn ($income) => $this->associateIncome($income));

        return $next($traveler);
    }
}
