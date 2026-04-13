<?php

declare(strict_types=1);

namespace App\Actions\Applications;

use App\Actions\Action;
use App\Models\Application\Application;

final class ConvertToFile extends Action
{
    public function __invoke(Application $application, bool $returnUrl = false): string
    {
        $result = app(GenerateApplicationPdf::class)->__invoke($application);

        return $returnUrl ? ($result->fileUrl ?? '') : $result->filePath;
    }
}
