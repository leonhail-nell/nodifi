<?php

declare(strict_types=1);

namespace App\Documents\Actions;

use App\Documents\Voiders\BestInterestDutyDocumentVoider;
use App\Documents\Voiders\BrokerAcknowledgementDocumentVoider;
use App\Models\Application\Application;
use Log;

final readonly class VoidDocument
{
    public function __invoke(Application $application): void
    {
        $voiders = collect();

        if ($application->requiresBid()) {
            $voiders->push(BestInterestDutyDocumentVoider::forApplication($application));
        }

        if ($application->brokerAcknowledgements->isNotEmpty()) {
            $voiders->push(BrokerAcknowledgementDocumentVoider::forApplication($application));
        }

        // If we can't resolve the Application to a Voider, we just return early.
        if ($voiders->isEmpty()) {
            return;
        }

        $voiderReasons = $voiders->flatMap(fn ($voider) => $voider->reasons());

        if ($voiderReasons->isNotEmpty()) {
            Log::info(sprintf('Voiding compliance documents on application `%s` for the following reasons', $application->id), [
                'reasons' => $voiderReasons->toArray(),
            ]);

            $voiders->each(function ($voider) {
                if ($voider->reasons()->isNotEmpty()) {
                    $voider->void();
                }
            });

            Log::info(sprintf('Void complete on application `%s`', $application->id));
        }
    }
}
