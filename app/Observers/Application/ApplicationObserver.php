<?php

declare(strict_types=1);

namespace App\Observers\Application;

use App\Box\Jobs\CreateFoldersForApplication;
use App\Jobs\PopulateActualFromQuotedFields;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationTarget;
use App\NodifiCRM\Jobs\SyncApplicationToNodifiCrm;
use App\NodifiCRM\Jobs\SyncTRODataToNodifiCrm;
use Date;

class ApplicationObserver
{
    public function created(Application $application): void
    {
        if (is_null($application->box)) {
            CreateFoldersForApplication::dispatch($application);
        }
    }

    public function updated(Application $application): void
    {
        if ($application->isDirty(['status', 'stage'])) {
            $application->flowStatuses()->completed()->notb2c()->update([
                'completed' => 0,
            ]);
        }

        if ($application->isDirty() && $application->shouldUpdateNodifiCrm()) {
            SyncApplicationToNodifiCrm::dispatch($application);
            SyncTRODataToNodifiCrm::dispatch($application);
        }

        if ($application->isDirty('status') &&
            $application->target?->isLender() &&
            $application->status?->isSubmitted() &&
            $application->loan?->exists()
        ) {
            PopulateActualFromQuotedFields::dispatch($application->loan);
        }
    }

    public function updating(Application $application): void
    {
        $application->name = $application->applicationName();

        if ($application->isDirty('status') &&
            $application->status?->isSubmitted() &&
            is_null($application->target)
        ) {
            $application->target = ApplicationTarget::lender();
        }

        if ($application->isDirty('status')
            && $application->status?->isClosedWon()
            && ! filled($application->settlement_date)
        ) {
            $application->settlement_date = Date::now()->toImmutable();
        }
    }
}
