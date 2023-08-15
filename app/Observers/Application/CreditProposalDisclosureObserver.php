<?php

declare(strict_types=1);

namespace App\Observers\Application;

use App\Enums\CreditProposalDisclosureStatus;
use App\Models\Application\CreditProposalDisclosure;

class CreditProposalDisclosureObserver
{
    public function created(CreditProposalDisclosure $disclosure): void
    {
        $disclosure->status ??= CreditProposalDisclosureStatus::Current;
    }
}
