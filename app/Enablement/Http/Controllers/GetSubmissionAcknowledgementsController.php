<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Actions\Applications\GetSubmissionAcknowledgements;
use App\Enablement\Actions\CheckSubmissionErrors;
use App\Enablement\Data\Responses\SubmissionAcknowledgementsData;
use App\Models\Application\Application;

final readonly class GetSubmissionAcknowledgementsController
{
    public function __invoke(
        Application $application,
        GetSubmissionAcknowledgements $getSubmissionAcknowledgements,
        CheckSubmissionErrors $checkSubmissionErrors,
    ) {
        $checkSubmissionErrors->__invoke($application);

        return SubmissionAcknowledgementsData::fromTerms($getSubmissionAcknowledgements($application));
    }
}
