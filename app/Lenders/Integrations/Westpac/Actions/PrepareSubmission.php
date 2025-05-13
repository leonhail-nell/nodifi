<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Actions;

use App\Lenders\Integrations\Westpac\DataTransferObjects\ApplicationType;
use App\Models\Application\Application;
use Illuminate\Support\Facades\Log;
use Throwable;

final class PrepareSubmission
{
    public function __invoke(Application $application): void
    {
        try {
            ApplicationType::fromApplication($application);
        } catch (Throwable $e) {
            Log::error('Capital/Westpac unable to prepare submission.', [
                'errors' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}
