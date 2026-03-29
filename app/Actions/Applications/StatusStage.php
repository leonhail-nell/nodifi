<?php

declare(strict_types=1);

namespace App\Actions\Applications;

use App\Enums\Applications\ClosedReason;
use App\Models\Application\Application;
use App\Nodifi\Concerns\Makeable;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Carbon\CarbonInterface;

class StatusStage
{
    use Makeable;

    public function __invoke(
        Application $application,
        ApplicationStatus $status,
        ApplicationStage $stage,
        ?CarbonInterface $settlementDate,
        ?CarbonInterface $submittedDate,
        ?CarbonInterface $approvedDate,
        ?CarbonInterface $closedDate,
        ?ClosedReason $closedReason,
    ) {
        $application->update([
            'status' => $status,
            'stage' => $stage,
            'settlement_date' => $settlementDate,
            'submitted_to_lender_date' => $submittedDate,
            'approval_date' => $approvedDate,
            'closed_date' => $closedDate,
            'closed_reason' => $closedReason,
        ]);
    }
}
