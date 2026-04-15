<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Enablement\Data\Responses\LenderSubmissionNotesData;
use App\Models\Application\Application;
use App\Models\Application\Loan;
use Illuminate\Http\Request;

class UpdateLenderSubmissionNotesController
{
    public function __invoke(
        Request $request,
        Application $application,
    ): LenderSubmissionNotesData {
        /** @var Loan $loan */
        $loan = $application->loan()->firstOrFail();
        $loan->update([
            'submission_comments' => $request->input('lenderNotes'),
        ]);

        return LenderSubmissionNotesData::fromLoan($loan);
    }
}
