<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Actions\Applications\ConvertToFile;
use App\Data\FileDownloadData;
use App\Models\Application\Application;

class PrintApplicationController
{
    public function __invoke(
        Application $application,
        ConvertToFile $convertToFile,
    ) {
        return FileDownloadData::fromUri($convertToFile(
            application: $application,
            returnUrl: true,
        ));
    }
}
