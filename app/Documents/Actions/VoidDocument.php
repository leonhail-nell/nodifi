<?php

declare(strict_types=1);

namespace App\Documents\Actions;

use App\Documents\Voiders\BestInterestDutyDocumentVoider;
use App\Models\Application\Application;
use Log;

final readonly class VoidDocument
{
    public function __invoke(Application $application): void
    {
        $voider = match (true) {
            $application->requiresBid() => BestInterestDutyDocumentVoider::forApplication($application),
            default => null,
        };

        // If we can't resolve the Application to a Voider, we just return early.
        if ($voider === null) {
            return;
        }

        if ($voider->reasons()->isNotEmpty()) {
            Log::info(sprintf('Voiding compliance documents on application `%s` for the following reasons', $application->id), [
                'reasons' => $voider->reasons()->toArray(),
            ]);

            $voider->void();

            Log::info(sprintf('Void complete on application `%s`', $application->id));
        }
    }
}
