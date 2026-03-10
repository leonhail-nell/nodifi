<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Controllers;

use App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperContent\BrokerContactDetailsUserData;
use App\Models\Application\Application;
use App\Models\Application\CreditPaper;
use Spatie\LaravelData\DataCollection;

class GetCreditPaperGroupUsersController
{
    public function __invoke(
        Application $application,
        CreditPaper $creditPaper,
    ) {
        return collect(BrokerContactDetailsUserData::collect(
            $creditPaper->application->group?->users->filter->active ?? collect(),
            DataCollection::class
        )->toCollection())
            ->sortBy('name')
            ->values()
            ->all();
    }
}
