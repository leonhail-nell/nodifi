<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Actions;

use App\Data\CreditPapers\CreditPaperReportData;
use App\Models\Application\Application;
use App\Models\Application\CreditPaper;
use App\User;

class CreateEmptyCreditPaper
{
    public function __invoke(
        Application $application,
        User $user,
    ) {
        $creditPaper = CreditPaper::make([
            // Sets defaults for report data.
            'report_data' => CreditPaperReportData::from(),
        ]);

        $creditPaper
            ->application()->associate($application)
            ->user()->associate($user)
            ->save();

        return $creditPaper->refresh();
    }
}
