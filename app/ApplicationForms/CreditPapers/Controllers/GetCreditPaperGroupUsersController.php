<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Controllers;

use App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperContent\BrokerContactDetailsUserData;
use App\Models\Application\Application;
use App\Models\Application\CreditPaper;

class GetCreditPaperGroupUsersController
{
    public function __invoke(
        Application $application,
        CreditPaper $creditPaper,
    ) {
        return BrokerContactDetailsUserData::collection($creditPaper->application->group?->users->sortBy('name'))->values();
    }
}
