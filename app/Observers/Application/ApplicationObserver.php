<?php

declare(strict_types=1);

namespace App\Observers\Application;

use App\Models\Application\Application;

class ApplicationObserver
{
    public function updated(Application $application): void
    {
        if ($application->isDirty('stage') &&
            $application->target?->isLender() &&
            $application->status?->isSubmitted()
        ) {

            $application->flowStatuses()->completed()->notb2c()->update([
                'completed' => 0,
            ]);
        }
    }
}
