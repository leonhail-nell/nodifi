<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Actions;

use App\Models\Application\Business;
use App\Nodifi\Lixi\Concerns\AssociatesIncome;

class AssociateCompanyApplicantIncome extends LixiAction
{
    use AssociatesIncome;

    public function execute(): void
    {
        collect($this->getPackage()->application()->companyApplicant)
            ->map->income()
            ->flatten(1)
            ->each(fn ($income) => $this->associateIncome($income, Business::class));
    }
}
