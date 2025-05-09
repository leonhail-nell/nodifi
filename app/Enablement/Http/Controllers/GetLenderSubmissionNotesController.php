<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Enablement\Data\Responses\LenderSubmissionNotesData;
use App\Models\Application\Application;

class GetLenderSubmissionNotesController
{
    public function __invoke(
        Application $application,
    ): LenderSubmissionNotesData {
        /** @var \App\Models\Application\Loan $loan */
        $loan = $application->loan()->firstOrFail();

        return LenderSubmissionNotesData::fromLoan($loan);
    }
}
