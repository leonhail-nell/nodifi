<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Actions;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\SubmitApplication as SubmitPepperCommercial;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\SubmitApplication as SubmitPepperConsumer;
use App\Models\Application\Application;
use Illuminate\Support\Facades\Log;
use Throwable;

final class PrepareSubmission
{
    public function __invoke(Application $application): void
    {
        try {
            $application->loan?->isConsumer()
            ? SubmitPepperConsumer::fromModel($application)
            : SubmitPepperCommercial::fromApplication($application);
        } catch (Throwable $e) {
            Log::error('Pepper unable to prepare submission.', [
                'errors' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}
