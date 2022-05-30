<?php

namespace App\Nodifi\Lixi\Actions;

use App\Nodifi\Lixi\Concerns\AssociatesIncome;

class AssociateCompanyApplicantIncome extends LixiAction
{
    use AssociatesIncome;

    public function execute(): void
    {
        collect($this->getPackage()->application()->companyApplicant)
            ->map->income()
            ->flatten(1)
            ->each(fn ($income) => $this->associateIncome($income));
    }
}
