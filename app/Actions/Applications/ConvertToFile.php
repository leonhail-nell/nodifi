<?php

declare(strict_types=1);

namespace App\Actions\Applications;

use App\Models\Application\Application;
use App\Nodifi\Concerns\Makeable;

class ConvertToFile
{
    use Makeable;

    public function __invoke(Application $application, bool $returnUrl = false): string
    {
        $result = app(GenerateApplicationPdf::class)->__invoke($application);

        return $returnUrl ? ($result->fileUrl ?? '') : $result->filePath;
    }
}
