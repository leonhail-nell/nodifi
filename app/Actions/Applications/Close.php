<?php

declare(strict_types=1);

namespace App\Actions\Applications;

use App\Models\Application\Application;
use App\Nodifi\Concerns\Makeable;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;

class Close
{
    use Makeable;

    public function __invoke(Application $application, bool $isWon): void
    {
        $application->update([
            'status' => $isWon ? ApplicationStatus::closedWon() : ApplicationStatus::closedLost(),
            'stage' => $isWon ? ApplicationStage::won() : ApplicationStage::closedLost(),
        ]);
    }
}
