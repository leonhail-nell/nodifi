<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\Actions;

use App\Lenders\Integrations\Money3\DataTransferObjects\SubmitApplication;
use App\Models\Application\Application;
use Illuminate\Support\Facades\Log;
use Throwable;

final class PrepareSubmission
{
    public function __invoke(Application $application): void
    {
        try {
            SubmitApplication::fromModel($application);
        } catch (Throwable $e) {
            Log::error('Money3 unable to prepare submission.', [
                'errors' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}
