<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages\Applications;

use App\Actions\Applications\ConvertToFile;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use Illuminate\Support\Facades\Storage;

class PrintApplicationController extends Controller
{
    public function __invoke(
        Application $application,
        ConvertToFile $convertToFile,
    ) {
        $this->authorize('view', $application);

        return Storage::download(
            $convertToFile($application),
            sprintf('%s.pdf', $application->applicationName())
        );
    }
}
