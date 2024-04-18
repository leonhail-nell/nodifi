<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Actions;

use App\Data\CreditPapers\CreditPaperReportData;
use App\Models\Application\Application;
use App\Models\Application\CreditPaper;
use App\User;

class CreateEmptyCreditPaper
{
    public function __construct(
        private SyncReportData $syncReportData,
    ) {
    }

    public function __invoke(
        Application $application,
        User $user,
    ) {
        $creditPaper = tap(
            CreditPaper::make([
                'name' => '',
                'report_data' => CreditPaperReportData::from(),
            ])
                ->application()->associate($application)
                ->user()->associate($user)
        )->save();

        return $this->syncReportData->__invoke($creditPaper);
    }
}
