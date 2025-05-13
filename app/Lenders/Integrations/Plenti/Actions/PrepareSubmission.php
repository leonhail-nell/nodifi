<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Plenti\Actions;

use App\Lenders\Integrations\Plenti\DataTransferObjects\PlentiSecured;
use App\Lenders\Integrations\Plenti\DataTransferObjects\PlentiUnsecured;
use App\Models\Application\Application;
use Illuminate\Support\Facades\Log;
use Throwable;

final class PrepareSubmission
{
    public function __invoke(Application $application): void
    {
        try {
            $application->loan?->isUnsecured()
                ? PlentiUnsecured::fromModel($application)
                : PlentiSecured::fromModel($application);
        } catch (Throwable $e) {
            Log::error('Plenti unable to prepare submission.', [
                'errors' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}
