<?php

declare(strict_types=1);

namespace App\Actions\Applications;

use App\Models\Application\Application;

final readonly class RecordStatusChange
{
    public function __invoke(Application $application): void
    {
        $application->statusChanges()->create([
            'out_of' => $application->getRawOriginal('status'),
            'into' => $application->status,
        ]);
    }
}
